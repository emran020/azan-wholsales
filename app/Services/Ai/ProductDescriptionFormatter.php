<?php

declare(strict_types=1);

namespace App\Services\Ai;

use DOMDocument;
use DOMElement;
use DOMNode;

/** The storefront description design is owned by the application, not the writing model. */
class ProductDescriptionFormatter
{
    public function __construct(private readonly AiHtmlSanitizer $sanitizer) {}

    public function format(string $html): string
    {
        $html = $this->sanitizer->sanitize(trim($html));
        if ($html === '' || $html === 'NEEDS_HUMAN') {
            return $html;
        }
        if (!preg_match('/<[a-z][a-z0-9]*\b[^>]*>/i', $html)) {
            $html = '<p>'.nl2br(htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')).'</p>';
        }
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="description-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $root = $document->getElementById('description-root');
        if ($root === null) {
            return $html;
        }

        $output = $document->createElement('div');
        $output->setAttribute('style', 'font-family:inherit;font-size:inherit;line-height:1.65;color:#64748b;overflow-wrap:anywhere;');
        $section = null;
        foreach (iterator_to_array($root->childNodes) as $node) {
            if ($node instanceof DOMElement && in_array(strtolower($node->tagName), ['h2', 'h3', 'h4'], true)) {
                $title = trim($node->textContent);
                $kind = $this->sectionKind($title);
                $section = $document->createElement('div');
                $style = 'margin:0 0 20px;';
                if (!in_array($kind, ['overview', 'ingredients'], true)) {
                    $style .= 'padding:20px;border:1px solid #e2e8f0;border-radius:8px;box-sizing:border-box;';
                    $style .= $kind === 'faq' ? 'background-color:#f8fafc;' : 'background-color:#ffffff;';
                    if ($kind === 'benefits') {
                        $style .= 'border-left:4px solid #0099e5;';
                    }
                }
                $section->setAttribute('style', $style);
                $heading = $document->createElement('h3');
                $heading->appendChild($document->createTextNode($kind === 'ingredients' ? 'Ingredients' : $title));
                $headingStyle = 'margin:0 0 14px;font-size:18px;font-weight:700;line-height:1.4;color:#1e293b;';
                if (in_array($kind, ['overview', 'ingredients', 'directions'], true)) {
                    $headingStyle .= 'padding-bottom:10px;border-bottom:2px solid #e0f2fe;';
                }
                $heading->setAttribute('style', $headingStyle);
                $section->appendChild($heading);
                $output->appendChild($section);
                continue;
            }
            $this->styleBody($node);
            if ($section !== null && $kind === 'faq' && $node instanceof DOMElement
                && strtolower($node->tagName) === 'p' && preg_match('/^Q\s*:/iu', trim($node->textContent))) {
                $node->setAttribute('style', 'margin:0 0 4px;font-size:inherit;line-height:inherit;font-weight:700;color:#1e293b;');
            }
            ($section ?? $output)->appendChild($node);
        }
        return $document->saveHTML($output);
    }

    private function sectionKind(string $title): string
    {
        $title = mb_strtolower($title);
        return match (true) {
            str_contains($title, 'ingredient') => 'ingredients',
            str_contains($title, 'overview') => 'overview',
            str_contains($title, 'benefit'), str_contains($title, 'key uses') => 'benefits',
            str_contains($title, 'how to'), str_contains($title, 'directions') => 'directions',
            str_contains($title, 'faq'), str_contains($title, 'frequently asked') => 'faq',
            default => 'other',
        };
    }

    private function styleBody(DOMNode $node): void
    {
        if ($node instanceof DOMElement) {
            $style = match (strtolower($node->tagName)) {
                'p' => 'margin:0 0 12px;font-size:inherit;line-height:inherit;color:inherit;',
                'ul' => 'margin:0;padding-left:20px;list-style:none;',
                'ol' => 'margin:0;padding-left:20px;',
                'li' => 'margin:0 0 8px;line-height:inherit;color:inherit;',
                'strong', 'b' => 'font-weight:700;color:#1e293b;',
                default => null,
            };
            if ($style !== null) {
                $node->setAttribute('style', $style);
            }
        }
        foreach ($node->childNodes as $child) {
            $this->styleBody($child);
        }
    }
}
