<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DownloadCdnFilesCommand extends Command
{
    protected $signature = 'storage:download-cdn
        {--base-url=https://cdn.eurasiasupplies.com.bd : Base CDN URL}
        {--prefix=live/public/ : s3_key prefix to download}
        {--dest= : Destination root directory (defaults to storage/app/public)}
        {--concurrency=32 : Parallel HTTP download connections}
        {--retries=3 : Retry count per failed file}
        {--limit=0 : Optional max unique files to download (0 = all)}
        {--update-disk : Update files.disk to public for downloaded keys}';

    protected $description = 'Download CDN/S3 files from the files table into local storage with concurrent resume support';

    public function handle(): int
    {
        $baseUrl = rtrim((string) $this->option('base-url'), '/');
        $prefix = ltrim((string) $this->option('prefix'), '/');
        $destRoot = rtrim((string) ($this->option('dest') ?: storage_path('app/public')), "\\/");
        $concurrency = max(1, min(64, (int) $this->option('concurrency')));
        $maxRetries = max(1, (int) $this->option('retries'));
        $limit = max(0, (int) $this->option('limit'));
        $updateDisk = (bool) $this->option('update-disk');

        $this->info("Loading unique s3_key list for prefix [{$prefix}]...");

        $query = DB::table('files')
            ->where('s3_key', 'like', $prefix.'%')
            ->select('s3_key')
            ->distinct()
            ->orderBy('s3_key');

        if ($limit > 0) {
            $query->limit($limit);
        }

        $keys = $query->pluck('s3_key')->all();
        $total = count($keys);

        if ($total === 0) {
            $this->warn('No matching files found.');

            return self::SUCCESS;
        }

        $this->info("Found {$total} unique files. Destination: {$destRoot} | Concurrency: {$concurrency}");

        // Filter out already downloaded non-empty files (resume support)
        $pending = [];
        $skipped = 0;
        foreach ($keys as $key) {
            $rel = ltrim(str_replace('\\', '/', (string) $key), '/');
            if ($rel === '' || str_contains($rel, '..')) {
                continue;
            }
            $targetPath = $destRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $rel);
            if (is_file($targetPath) && filesize($targetPath) > 0) {
                $skipped++;
                continue;
            }
            $pending[] = ['key' => $rel, 'path' => $targetPath, 'attempt' => 1];
        }

        $toDownload = count($pending);
        $this->info("Already on disk (skipped): {$skipped} | Remaining to download: {$toDownload}");

        if ($toDownload === 0) {
            $this->info('All files are already downloaded!');
            if ($updateDisk) {
                $this->markDiskPublic($prefix);
            }

            return self::SUCCESS;
        }

        $failedLogPath = $destRoot.DIRECTORY_SEPARATOR.'cdn_download_failed.log';
        $failedLog = fopen($failedLogPath, 'ab');

        $mh = curl_multi_init();
        if (defined('CURLMOPT_MAXCONNECTS')) {
            curl_multi_setopt($mh, CURLMOPT_MAXCONNECTS, $concurrency);
        }

        $active = [];
        $queueIndex = 0;
        $downloaded = 0;
        $failed = 0;
        $bytesDownloaded = 0;
        $startTime = microtime(true);
        $lastReport = $startTime;
        $createdDirs = [];

        $enqueueNext = function () use (
            &$pending,
            &$queueIndex,
            &$active,
            &$createdDirs,
            $mh,
            $baseUrl,
            $concurrency
        ): void {
            while (count($active) < $concurrency && $queueIndex < count($pending)) {
                $item = $pending[$queueIndex++];
                $dir = dirname($item['path']);

                if (! isset($createdDirs[$dir])) {
                    if (! is_dir($dir)) {
                        @mkdir($dir, 0775, true);
                    }
                    $createdDirs[$dir] = true;
                }

                $tmpPath = $item['path'].'.part';
                $fp = @fopen($tmpPath, 'wb');
                if ($fp === false) {
                    continue;
                }

                $encodedKey = implode('/', array_map('rawurlencode', explode('/', $item['key'])));
                $url = $baseUrl.'/'.$encodedKey;

                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_FILE => $fp,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_MAXREDIRS => 5,
                    CURLOPT_CONNECTTIMEOUT => 15,
                    CURLOPT_TIMEOUT => 90,
                    CURLOPT_SSL_VERIFYPEER => true,
                    CURLOPT_USERAGENT => 'AzanWholesale-Downloader/1.0',
                    CURLOPT_NOSIGNAL => 1,
                ]);

                if (defined('CURL_HTTP_VERSION_2_0')) {
                    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_2_0);
                }

                curl_multi_add_handle($mh, $ch);
                $active[(int) $ch] = [
                    'ch' => $ch,
                    'fp' => $fp,
                    'item' => $item,
                    'tmp' => $tmpPath,
                    'url' => $url,
                ];
            }
        };

        $enqueueNext();

        do {
            do {
                $status = curl_multi_exec($mh, $stillRunning);
            } while ($status === CURLM_CALL_MULTI_PERFORM);

            while ($info = curl_multi_info_read($mh)) {
                $ch = $info['handle'];
                $id = (int) $ch;
                if (! isset($active[$id])) {
                    continue;
                }

                $meta = $active[$id];
                unset($active[$id]);

                $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr = curl_error($ch);
                $dlSize = (int) curl_getinfo($ch, CURLINFO_SIZE_DOWNLOAD);

                curl_multi_remove_handle($mh, $ch);
                curl_close($ch);
                fclose($meta['fp']);

                if ($httpCode === 200 && $curlErr === '' && is_file($meta['tmp']) && filesize($meta['tmp']) > 0) {
                    @rename($meta['tmp'], $meta['item']['path']);
                    $downloaded++;
                    $bytesDownloaded += $dlSize;
                } else {
                    @unlink($meta['tmp']);
                    $retryable = ($httpCode === 0 || $httpCode === 429 || $httpCode >= 500);
                    if ($retryable && $meta['item']['attempt'] < $maxRetries) {
                        $meta['item']['attempt']++;
                        $pending[] = $meta['item'];
                    } else {
                        $failed++;
                        if ($failedLog) {
                            fwrite($failedLog, date('c')."\tHTTP:{$httpCode}\t{$curlErr}\t{$meta['item']['key']}\n");
                        }
                    }
                }

                $enqueueNext();

                $done = $downloaded + $failed;
                $now = microtime(true);
                if ($done % 500 === 0 || ($now - $lastReport) >= 15.0) {
                    $elapsed = max(0.1, $now - $startTime);
                    $rate = $downloaded / $elapsed;
                    $mb = $bytesDownloaded / 1048576;
                    $mbps = $mb / $elapsed;
                    $remaining = max(0, $toDownload - $done);
                    $etaMin = $rate > 0 ? round(($remaining / $rate) / 60, 1) : 0;
                    $pct = round((($skipped + $done) / $total) * 100, 2);

                    $this->line(sprintf(
                        '[%6.2f%%] OK: %d | Skip: %d | Fail: %d | %.1f MB (%.2f MB/s, %.1f files/s) | ETA: %.1f min',
                        $pct,
                        $downloaded,
                        $skipped,
                        $failed,
                        $mb,
                        $mbps,
                        $rate,
                        $etaMin
                    ));
                    $lastReport = $now;
                }
            }

            if ($stillRunning) {
                $rc = curl_multi_select($mh, 0.5);
                if ($rc === -1) {
                    usleep(10000);
                }
            }
        } while ($stillRunning > 0 || count($active) > 0 || $queueIndex < count($pending));

        curl_multi_close($mh);
        if ($failedLog) {
            fclose($failedLog);
        }

        $elapsed = max(0.1, microtime(true) - $startTime);
        $this->info(sprintf(
            'Completed in %.1fs — Downloaded: %d (%.2f MB) | Skipped: %d | Failed: %d',
            $elapsed,
            $downloaded,
            $bytesDownloaded / 1048576,
            $skipped,
            $failed
        ));

        if ($failed > 0) {
            $this->warn("Failed keys logged to: {$failedLogPath}");
        }

        if ($updateDisk && $downloaded > 0) {
            $this->markDiskPublic($prefix);
        }

        return self::SUCCESS;
    }

    private function markDiskPublic(string $prefix): void
    {
        $updated = DB::table('files')
            ->where('s3_key', 'like', $prefix.'%')
            ->where('disk', '!=', 'public')
            ->update(['disk' => 'public']);

        $this->info("Updated {$updated} rows in files table to disk = 'public'.");
    }
}
