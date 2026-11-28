<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Data\Ai\SourcePage;
use App\Data\Ai\SourceVerification;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Fetches a public source page without letting a model-supplied URL reach an
 * internal address, and reports why a page could not be read.
 *
 * Both evidence checks share this transport: ingredients need the entire list
 * verbatim, product facts need only the sentence they claim. The fetch rules
 * (public DNS only, no credentials, port 80/443, bounded redirects and bytes)
 * must not drift between them.
 */
abstract class SourcePageVerifier
{
    protected const MAX_BYTES = 2_000_000;

    private const MAX_REDIRECTS = 4;

    /** Reason priority: the most actionable explanation of a failed check wins. */
    private const FAILURE_PRIORITY = [
        SourceVerification::MISMATCH,
        SourceVerification::BLOCKED,
        SourceVerification::TIMEOUT,
        SourceVerification::UNSUPPORTED,
        SourceVerification::TOO_LARGE,
        SourceVerification::UNREACHABLE,
        SourceVerification::NO_URLS,
        SourceVerification::EMPTY_TEXT,
    ];

    final protected function fetchPage(string $url): SourcePage
    {
        $current = $url;

        try {
            for ($redirect = 0; $redirect < self::MAX_REDIRECTS; $redirect++) {
                $parts = parse_url($current);
                if (! is_array($parts) || ! in_array($parts['scheme'] ?? '', ['https', 'http'], true)
                    || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
                    return SourcePage::failed(SourceVerification::failed(
                        SourceVerification::BLOCKED,
                        'The research source URL is not a public web page.',
                        $current,
                    ));
                }

                $host = $parts['host'];
                $port = $parts['port'] ?? ($parts['scheme'] === 'https' ? 443 : 80);
                if (! in_array($port, [80, 443], true)) {
                    return SourcePage::failed(SourceVerification::failed(
                        SourceVerification::BLOCKED,
                        'The research source uses an unsupported port.',
                        $current,
                    ));
                }

                $addresses = $this->addresses($host);
                if ($addresses === [] || count(array_filter($addresses, fn ($ip) => filter_var(
                    $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
                ))) !== count($addresses)) {
                    return SourcePage::failed(SourceVerification::failed(
                        SourceVerification::BLOCKED,
                        'The research source host does not resolve to a public address.',
                        $current,
                    ));
                }

                // Validate every redirect and pin DNS so a public hostname cannot rebind to a local IP.
                $response = Http::connectTimeout(5)->timeout(15)->withOptions([
                    'allow_redirects' => false,
                    'curl' => [CURLOPT_RESOLVE => ["{$host}:{$port}:{$addresses[0]}"]],
                    'progress' => static function ($total, $downloaded): void {
                        if ($total > self::MAX_BYTES || $downloaded > self::MAX_BYTES) {
                            throw new \RuntimeException('Source page exceeds the page size limit.');
                        }
                    },
                ])->get($current);

                if ($response->redirect()) {
                    $location = (string) $response->header('Location');
                    if ($location === '') {
                        return SourcePage::failed(SourceVerification::failed(
                            SourceVerification::BLOCKED,
                            'The research source redirected without a destination.',
                            $current,
                        ));
                    }

                    $current = (string) \GuzzleHttp\Psr7\UriResolver::resolve(
                        new \GuzzleHttp\Psr7\Uri($current),
                        new \GuzzleHttp\Psr7\Uri($location),
                    );
                    continue;
                }

                if (! $response->successful()) {
                    $status = $response->status();
                    $blocked = in_array($status, [401, 403, 429], true);

                    return SourcePage::failed(SourceVerification::failed(
                        $blocked ? SourceVerification::BLOCKED : SourceVerification::UNREACHABLE,
                        $blocked
                            ? "The research source refused access (HTTP {$status})."
                            : "The research source could not be read (HTTP {$status}).",
                        $current,
                    ));
                }

                $body = $response->body();
                if (strlen($body) > self::MAX_BYTES) {
                    return SourcePage::failed(SourceVerification::failed(
                        SourceVerification::TOO_LARGE,
                        'The research source page is too large to check.',
                        $current,
                    ));
                }

                $type = strtolower($response->header('Content-Type'));
                if (! str_contains($type, 'text/html') && ! str_contains($type, 'text/plain')) {
                    return SourcePage::failed(SourceVerification::failed(
                        SourceVerification::UNSUPPORTED,
                        'The research source is not readable text.',
                        $current,
                    ));
                }

                return SourcePage::ok($current, $body);
            }
        } catch (Throwable $e) {
            return SourcePage::failed($this->exceptionFailure($e, $current));
        }

        return SourcePage::failed(SourceVerification::failed(
            SourceVerification::UNREACHABLE,
            'The research source redirected too many times.',
            $current,
        ));
    }

    /** @param  list<SourceVerification>  $failures */
    final protected function mostUsefulFailure(array $failures): SourceVerification
    {
        foreach (self::FAILURE_PRIORITY as $status) {
            foreach ($failures as $failure) {
                if ($failure->status === $status) {
                    return $failure;
                }
            }
        }

        return $failures[0] ?? SourceVerification::failed(
            SourceVerification::UNREACHABLE,
            'The research source could not be checked.',
        );
    }

    final protected function normalizePage(string $text): string
    {
        return FactEvidence::normalize($text);
    }

    private function exceptionFailure(Throwable $e, string $url): SourceVerification
    {
        $message = strtolower($e->getMessage());

        if (str_contains($message, 'size limit')) {
            return SourceVerification::failed(
                SourceVerification::TOO_LARGE,
                'The research source page is too large to check.',
                $url,
            );
        }

        if (str_contains($message, 'timed out') || str_contains($message, 'timeout')) {
            return SourceVerification::failed(
                SourceVerification::TIMEOUT,
                'The research source page timed out.',
                $url,
            );
        }

        if (str_contains($message, 'resolve') || str_contains($message, 'could not connect')) {
            return SourceVerification::failed(
                SourceVerification::UNREACHABLE,
                'The research source host could not be reached.',
                $url,
            );
        }

        // Exception prose can contain URLs and tokens; it is not editor-facing.
        return SourceVerification::failed(
            SourceVerification::UNREACHABLE,
            'The research source page could not be opened.',
            $url,
        );
    }

    protected function addresses(string $host): array
    {
        return gethostbynamel($host) ?: [];
    }
}
