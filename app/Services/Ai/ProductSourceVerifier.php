<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Data\Ai\FactVerification;
use App\Data\Ai\SourceVerification;

/**
 * Checks ordinary product facts (benefits, directions, composition claims)
 * against the pages the research provider returned.
 *
 * The ingredient verifier deliberately requires the entire list verbatim.
 * A general fact only needs the page to state it, so punctuation and sentence
 * shape may differ; numbers must still match exactly, because "500 ml" and
 * "250 ml" are different products, not paraphrases.
 */
class ProductSourceVerifier extends SourcePageVerifier
{
    public function verifyFacts(array $facts, array $urls): FactVerification
    {
        $facts = array_values(array_filter($facts, fn ($fact): bool => is_string($fact)
            && $this->normalizePage($fact) !== ''));

        if ($facts === []) {
            return new FactVerification([], [], null);
        }

        $urls = array_slice(array_values(array_unique(array_filter($urls, 'is_string'))), 0, 2);

        if ($urls === []) {
            return new FactVerification([], [], SourceVerification::failed(
                SourceVerification::NO_URLS,
                'The research response did not include a source page to check the facts against.',
            ));
        }

        $pages = [];
        $failures = [];

        foreach ($urls as $url) {
            $page = $this->fetchPage($url);

            if (! $page->isOk()) {
                if ($page->failure !== null) {
                    $failures[] = $page->failure;
                }
                continue;
            }

            $pages[] = ['url' => (string) $page->url, 'text' => $this->normalizePage((string) $page->body)];
        }

        if ($pages === []) {
            return new FactVerification([], [], $this->mostUsefulFailure($failures));
        }

        $verified = [];
        $sources = [];

        foreach ($facts as $fact) {
            foreach ($pages as $page) {
                if (FactEvidence::supports($fact, $page['text'])) {
                    $verified[] = $fact;
                    $sources[$fact] = $page['url'];
                    break;
                }
            }
        }

        if ($verified === []) {
            return new FactVerification([], [], SourceVerification::failed(
                SourceVerification::MISMATCH,
                'The research source pages were opened but do not support the returned product facts.',
            ));
        }

        return new FactVerification($verified, $sources, null);
    }
}
