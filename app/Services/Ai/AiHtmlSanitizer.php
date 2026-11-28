<?php

declare(strict_types=1);

namespace App\Services\Ai;

use DOMDocument;
use DOMElement;
use DOMNode;

/** Removes model-supplied attributes before trusted application styles are applied. */
class AiHtmlSanitizer
{
    public function sanitize(string $text): string
    {
        // Some models fence their HTML even when told not to.
        $text = preg_replace('/^```(?:html)?\s*|\s*```$/i', '', $text) ?? $text;
        $text = trim($text);

        if (! preg_match('/<[a-z][a-z0-9]*\b[^>]*>/i', $text)) {
            return $text;
        }

        $allowed = [
            'p', 'br', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u',
            'ul', 'ol', 'li', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
        ];

        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);

        // Fragment, not a document: without this wrapper DOMDocument invents
        // <html><body> and the saved markup carries them.
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="ai-root">'.$text.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('ai-root');

        if ($root === null) {
            return strip_tags($text);
        }

        $this->strip($root, $allowed);

        $html = '';
        foreach ($root->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return trim($html);
    }

    /**
     * Unwrap any tag outside the allowlist, keeping its text, and remove every
     * attribute from the tags that stay.
     *
     * @param  list<string>  $allowed
     */
    private function strip(DOMNode $node, array $allowed): void
    {
        // Snapshot first: unwrapping rewrites the live child list underneath.
        foreach (iterator_to_array($node->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $this->strip($child, $allowed);

            if (in_array(strtolower($child->tagName), $allowed, true)) {
                foreach (iterator_to_array($child->attributes ?? []) as $attribute) {
                    $child->removeAttribute($attribute->nodeName);
                }

                continue;
            }

            while ($child->firstChild !== null) {
                $node->insertBefore($child->firstChild, $child);
            }

            $node->removeChild($child);
        }
    }
}
