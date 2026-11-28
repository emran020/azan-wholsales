<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\File;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Throwable;

/**
 * Generic legacy-column -> S3 migration for any model using HasS3Upload
 * (Brand::logo, Category::cover_photo, Slider::photo, ...). Reuses the
 * model's own replaceFiles()/HasS3Upload pipeline instead of duplicating the
 * upload logic, so resize/variants happen exactly like a live upload does.
 */
class MigrateModelColumnToS3 extends Command
{
    protected $signature = 'files:migrate-column-to-s3
        {--model= : Fully-qualified model class, e.g. "App\\Models\\Brand"}
        {--column= : Legacy column on that model holding a local path (e.g. logo)}
        {--field= : files.entity_field to save as (defaults to --column)}
        {--id=* : Only migrate specific record IDs}
        {--limit= : Maximum records to scan}
        {--dry-run : Preview work without writing anything}
        {--force : Required to actually upload/import}
        {--delete-local : Delete the local file after a successful upload}';

    protected $description = "Migrate a legacy local-disk column to the S3 file manager via the model's own upload pipeline.";

    /** @var array<string, int> */
    private array $stats = [
        'scanned' => 0,
        'uploaded' => 0,
        'skipped_existing' => 0,
        'missing' => 0,
        'failed' => 0,
        'dry_run_ready' => 0,
    ];

    public function handle(): int
    {
        $modelClass = (string) $this->option('model');
        $column = (string) $this->option('column');
        $field = (string) ($this->option('field') ?: $column);

        if ($modelClass === '' || $column === '') {
            $this->error('Both --model and --column are required.');

            return self::FAILURE;
        }

        if (! class_exists($modelClass) || ! method_exists($modelClass, 'getUploadFields')) {
            $this->error("{$modelClass} does not exist or does not use the HasS3Upload trait.");

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run') || ! (bool) $this->option('force');

        if ($dryRun) {
            $this->warn('Dry-run mode: no files will be uploaded. Use --force to execute.');
        }

        $ids = array_filter((array) $this->option('id'));
        $deleteLocal = (bool) $this->option('delete-local');

        $this->info("Scanning {$modelClass}.{$column} -> entity_field={$field}");

        $query = $modelClass::query()
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->orderBy('id');

        if ($ids !== []) {
            $query->whereIn('id', $ids);
        }

        if ($this->option('limit') !== null) {
            $query->limit((int) $this->option('limit'));
        }

        $query->chunkById(50, function ($records) use ($column, $field, $dryRun, $deleteLocal): void {
            foreach ($records as $record) {
                $this->stats['scanned']++;
                $legacyValue = trim((string) $record->getRawOriginal($column));

                if ($legacyValue === '') {
                    continue;
                }

                if ($this->hasExistingFileRecord($record, $field)) {
                    $this->stats['skipped_existing']++;
                    $this->line("SKIP  #{$record->id}: files record already exists for '{$field}'.");

                    continue;
                }

                $localPath = $this->resolveLocalPath($legacyValue);

                if ($localPath === null) {
                    $this->stats['missing']++;
                    $this->warn("MISSING  #{$record->id}: {$legacyValue}");

                    continue;
                }

                if ($dryRun) {
                    $this->stats['dry_run_ready']++;
                    $this->line("READY  #{$record->id}: {$localPath}");

                    continue;
                }

                try {
                    $uploadedFile = new UploadedFile(
                        $localPath,
                        basename($localPath),
                        mime_content_type($localPath) ?: null,
                        null,
                        true
                    );

                    $uploader = app(\App\Contracts\S3UploadServiceInterface::class);
                    $folder = $this->resolveFolder($record, $field);
                    $disk = (string) config('file-manager.default_disk', 's3');
                    $visibility = (string) config('file-manager.default_visibility', 'private');

                    $metadata = $uploader->upload($uploadedFile, $folder, $disk, $visibility);

                    File::query()->create([
                        'entity_type'  => $record->getMorphClass(),
                        'entity_id'    => $record->getKey(),
                        'entity_field' => $field,
                        'file_format'  => $this->defaultFileFormat($record, $field),
                        'sort_order'   => 0,
                        ...$metadata,
                    ]);

                    if ($deleteLocal) {
                        @unlink($localPath);
                    }

                    $this->stats['uploaded']++;
                    $this->info("UPLOADED  #{$record->id}: {$legacyValue}");
                } catch (Throwable $e) {
                    $this->stats['failed']++;
                    $this->error("FAILED  #{$record->id}: {$legacyValue}  ({$e->getMessage()})");
                }
            }
        });

        $this->newLine();
        $this->table(
            ['Metric', 'Count'],
            collect($this->stats)->map(fn ($v, $k) => [$k, $v])->all()
        );

        return $this->stats['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function resolveFolder($record, string $field): string
    {
        $fields = method_exists($record, 'getUploadFields') ? $record->getUploadFields() : [];
        $folder = (string) ($fields[$field]['folder'] ?? "private/{table}/{id}/{$field}");

        $folder = strtr($folder, [
            '{id}'    => (string) $record->getKey(),
            '{model}' => \Illuminate\Support\Str::kebab(class_basename($record)),
            '{table}' => $record->getTable(),
        ]);

        $basePath = trim(str_replace('\\', '/', (string) config('file-manager.base_path', '')), '/');
        $folder   = trim(str_replace('\\', '/', $folder), '/');

        return $basePath === '' ? $folder : $basePath . '/' . $folder;
    }

    private function defaultFileFormat($record, string $field): ?string
    {
        $fields = method_exists($record, 'getUploadFields') ? $record->getUploadFields() : [];
        $variants = $fields[$field]['variants'] ?? null;

        return is_array($variants) && $variants !== [] ? 'image' : null;
    }

    private function hasExistingFileRecord($record, string $field): bool
    {
        return File::query()
            ->where('entity_type', $record->getMorphClass())
            ->where('entity_id', $record->getKey())
            ->where('entity_field', $field)
            ->exists();
    }

    /**
     * Legacy columns store paths like "/storage/images//brand/b-xxx.png" or
     * a bare filename; try the known local-disk locations these old uploads
     * (App\Helper\File trait) land in.
     */
    private function resolveLocalPath(string $legacyValue): ?string
    {
        $path = parse_url($legacyValue, PHP_URL_PATH) ?: $legacyValue;
        $path = ltrim(rawurldecode((string) $path), '/');
        $fileName = basename($path);
        $withoutStoragePrefix = (string) preg_replace('#^storage/#', '', $path);

        $candidates = array_values(array_unique(array_filter([
            base_path($path),
            public_path($path),
            public_path('storage/'.$withoutStoragePrefix),
            storage_path('app/public/'.$withoutStoragePrefix),
            storage_path('app/public/images/'.$fileName),
            public_path('storage/images/'.$fileName),
        ])));

        foreach ($candidates as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
