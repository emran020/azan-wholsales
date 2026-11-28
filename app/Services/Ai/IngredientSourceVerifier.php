<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Data\Ai\SourceVerification;

/**
 * Confirms the complete ingredient list against a public source page.
 *
 * Attribution alone is not proof: the list is only accepted when the whole
 * normalized list appears on a page that was actually opened. The detailed
 * result says whether that failed because no page could be read, a page
 * refused access, or the page simply contained a different list.
 */
class IngredientSourceVerifier extends SourcePageVerifier
{
    public function verify(string $text, array $urls): ?string
    {
        $result = $this->verifyDetailed($text, $urls);

        return $result->isVerified() ? $result->url : null;
    }

    public function verifyDetailed(string $text, array $urls): SourceVerification
    {
        $expected = $this->normalizePage($text);
        if ($expected === '') {
            return SourceVerification::failed(
                SourceVerification::EMPTY_TEXT,
                'No ingredient text was supplied to verify.',
            );
        }

        $urls = array_slice(array_values(array_unique($urls)), 0, 3);
        if ($urls === []) {
            return SourceVerification::failed(
                SourceVerification::NO_URLS,
                'No source page was attributed to the ingredient list.',
            );
        }

        $failures = [];

        foreach ($urls as $url) {
            $page = $this->fetchPage($url);

            if (! $page->isOk()) {
                if ($page->failure !== null) {
                    $failures[] = $page->failure;
                }
                continue;
            }

            $pageText = $this->normalizePage((string) $page->body);
            $missing = str_contains($pageText, $expected) ? null : $this->missingSegment($text, $pageText);
            if ($missing === null) {
                return SourceVerification::verified((string) $page->url);
            }

            $failures[] = SourceVerification::failed(
                SourceVerification::MISMATCH,
                'The source page was opened but does not contain the complete ingredient list verbatim.'
                    .' Missing from the page: '.mb_substr($missing, 0, 80).'.',
                $page->url,
            );
        }

        return $this->mostUsefulFailure(array_values($failures));
    }

    /**
     * Official pages often split the list across table rows, headings or
     * accordions. Every segment must still appear on the page, in order; a
     * missing or invented ingredient therefore cannot be verified. Returns the
     * first segment that cannot be found, or null when the whole list is there.
     */
    private function missingSegment(string $original, string $page): ?string
    {
        $segments = preg_split('/(?:[,;，；。\n\r]+|(?<!\d)\.(?!\d))/u', $original, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $cursor = 0;
        $matched = 0;

        foreach ($segments as $segment) {
            $needle = $this->normalizePage($segment);
            if ($needle === '') {
                continue;
            }
            $pos = strpos($page, $needle, $cursor);
            if ($pos === false) {
                return trim($segment);
            }
            $cursor = $pos + strlen($needle);
            $matched++;
        }

        return $matched >= 2 ? null : trim($original);
    }
}
