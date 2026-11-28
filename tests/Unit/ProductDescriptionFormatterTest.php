<?php

namespace Tests\Unit;

use App\Services\Ai\AiHtmlSanitizer;
use App\Services\Ai\ProductDescriptionFormatter;
use DOMDocument;
use DOMXPath;
use PHPUnit\Framework\TestCase;

class ProductDescriptionFormatterTest extends TestCase
{
    private function formatter(): ProductDescriptionFormatter
    {
        return new ProductDescriptionFormatter(new AiHtmlSanitizer());
    }

    public function test_layout_preserves_complete_ingredients_and_only_present_sections(): void
    {
        $ingredients = 'AQUA / WATER / EAU, GLYCERIN, NIACINAMIDE, CERAMIDE NP';
        $result = $this->formatter()->format('<h3>Product Overview</h3><p>Verified baby lotion.</p>'
            .'<h3>Ingredients</h3><p>'.$ingredients.'</p>'
            .'<h3>Uses &amp; Benefits</h3><ul><li>Helps maintain moisture.</li></ul>'
            .'<h3>How to Use</h3><ul><li>Apply as directed.</li></ul>'
            .'<h3>Frequently Asked Questions (FAQ)</h3><p><strong>Q:</strong> Is it fragrance-free?</p><p><strong>A:</strong> Yes.</p>');
        $document = new DOMDocument();
        $document->loadHTML($result);
        $xpath = new DOMXPath($document);
        $this->assertSame(5, $xpath->query('//h3')->length);
        $this->assertSame($ingredients, $xpath->evaluate('string(//h3[text()="Ingredients"]/following-sibling::p)'));
        $this->assertSame(0, $xpath->query('//h3[text()="Ingredients"]/following-sibling::p//strong')->length);
        $this->assertStringContainsString('border-left:4px solid #0099e5', $result);
        $this->assertStringContainsString('background-color:#f8fafc', $result);
        $this->assertStringContainsString('border-bottom:2px solid #e0f2fe', $result);
        $this->assertStringNotContainsString('Full Ingredients', $result);
        $this->assertStringNotContainsString('Frequently Asked', $this->formatter()->format('<h3>Product Overview</h3><p>Lotion.</p>'));
        $this->assertSame($result, $this->formatter()->format($result));
    }

    public function test_model_styles_and_active_attributes_cannot_reach_styled_output(): void
    {
        $result = $this->formatter()->format('<div style="background:url(https://untrusted.example/track)"><h3 onclick="alert(1)">Product Overview</h3>'
            .'<p class="evil" style="position:fixed"><a href="javascript:alert(1)">Lotion</a><img src="x" onerror="alert(1)"></p></div>');
        foreach (['onclick', 'onerror', 'javascript:', 'untrusted.example', 'position:fixed', 'class="evil"', '<img', '<a '] as $unsafe) {
            $this->assertStringNotContainsString($unsafe, $result);
        }
        $this->assertStringContainsString('Lotion', $result);
        $this->assertStringContainsString('border-bottom:2px solid #e0f2fe', $result);
    }

    public function test_plain_text_empty_and_refusal_still_work(): void
    {
        $this->assertSame('', $this->formatter()->format(''));
        $this->assertSame('NEEDS_HUMAN', $this->formatter()->format('NEEDS_HUMAN'));
        $this->assertStringContainsString('Lotion &amp; cream.', $this->formatter()->format('Lotion & cream.'));
    }
}
