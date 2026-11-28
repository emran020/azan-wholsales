<?php

namespace Tests\Unit;

use App\Data\Ai\SourceVerification;
use App\Services\Ai\IngredientSourceVerifier;
use Illuminate\Container\Container;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\TestCase;

class IngredientSourceVerifierTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $container = Container::getInstance();
        $container->instance(Factory::class, new Factory());
        Facade::setFacadeApplication($container);
        Http::preventStrayRequests();
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);
        Container::setInstance(null);
        parent::tearDown();
    }

    private function verifier(): IngredientSourceVerifier
    {
        return new class extends IngredientSourceVerifier {
            protected function addresses(string $host): array
            {
                return $host === 'brand.example' ? ['93.184.216.34'] : ['127.0.0.1'];
            }
        };
    }

    public function test_full_page_confirms_all_ingredients_including_inline_links(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response(
            '<h1>Baby Lotion</h1><p>Ingredients: AQUA / WATER, <a href="/glycerin">GLYCERIN</a>, Niacinamide &amp; Tocopherol.</p>',
            200, ['Content-Type' => 'text/html'],
        )]);
        $this->assertSame('https://brand.example/lotion', $this->verifier()->verify(
            'Aqua / Water, Glycerin, Niacinamide & Tocopherol', ['https://brand.example/lotion'],
        ));
    }

    public function test_full_width_characters_match_the_same_ingredient_on_the_page(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response(
            '<p>Aqua, C10-30 Crosspolymer</p>', 200, ['Content-Type' => 'text/html'],
        )]);
        $this->assertSame('https://brand.example/lotion', $this->verifier()->verify(
            'Aqua, C１０－３０ Crosspolymer', ['https://brand.example/lotion'],
        ));
    }

    public function test_list_split_across_page_headings_is_still_verified(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response(
            '<h3>Ingredient</h3><p>Aqua</p><h3>Function</h3><p>Humectant</p><h3>Ingredient</h3><p>Glycerin</p>',
            200, ['Content-Type' => 'text/html'],
        )]);
        $this->assertSame('https://brand.example/lotion', $this->verifier()->verify(
            'Aqua, Humectant, Glycerin', ['https://brand.example/lotion'],
        ));
    }

    public function test_invented_ingredient_is_not_verified_between_real_ones(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response(
            '<h3>Ingredient</h3><p>Aqua</p><h3>Ingredient</h3><p>Glycerin</p>',
            200, ['Content-Type' => 'text/html'],
        )]);
        $result = $this->verifier()->verifyDetailed('Aqua, Invented, Glycerin', ['https://brand.example/lotion']);
        $this->assertFalse($result->isVerified());
        $this->assertSame(SourceVerification::MISMATCH, $result->status);
    }

    public function test_missing_ingredient_cannot_be_verified_from_scripts_or_a_partial_page(): void
    {
        Http::fake(['*' => Http::response('<p>Aqua, Glycerin</p><script>Aqua, Glycerin, Niacinamide</script>', 200, ['Content-Type' => 'text/html'])]);
        $this->assertNull($this->verifier()->verify('Aqua, Glycerin, Niacinamide', ['https://brand.example/lotion']));
    }

    public function test_untrusted_urls_and_private_hosts_are_not_requested(): void
    {
        Http::fake();
        foreach (['file:///etc/passwd', 'http://localhost/ingredients', 'https://user:pass@brand.example/lotion', 'http://brand.example:9000/ingredients'] as $url) {
            $this->assertNull($this->verifier()->verify('Aqua, Glycerin', [$url]));
        }
        Http::assertNothingSent();
    }

    public function test_redirect_to_private_network_is_blocked(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response('', 302, ['Location' => 'http://localhost/private'])]);
        $this->assertNull($this->verifier()->verify('Aqua, Glycerin', ['https://brand.example/lotion']));
        Http::assertSentCount(1);
    }

    public function test_relative_redirect_is_resolved_and_source_url_is_preserved(): void
    {
        Http::fake([
            'https://brand.example/old' => Http::response('', 301, ['Location' => '/lotion']),
            'https://brand.example/lotion' => Http::response('Aqua, Glycerin', 200, ['Content-Type' => 'text/plain']),
        ]);
        $this->assertSame('https://brand.example/lotion', $this->verifier()->verify('Aqua, Glycerin', ['https://brand.example/old']));
    }

    public function test_http_errors_and_unsupported_content_are_not_evidence(): void
    {
        Http::fake([
            'https://brand.example/missing' => Http::response('Aqua, Glycerin', 404, ['Content-Type' => 'text/html']),
            'https://brand.example/image' => Http::response('Aqua, Glycerin', 200, ['Content-Type' => 'image/png']),
        ]);
        $this->assertNull($this->verifier()->verify('Aqua, Glycerin', ['https://brand.example/missing', 'https://brand.example/image']));
    }

    public function test_blocked_page_reports_the_http_status(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response('Forbidden', 403, ['Content-Type' => 'text/html'])]);
        $result = $this->verifier()->verifyDetailed('Aqua, Glycerin', ['https://brand.example/lotion']);
        $this->assertFalse($result->isVerified());
        $this->assertSame(SourceVerification::BLOCKED, $result->status);
        $this->assertStringContainsString('HTTP 403', $result->message);
    }

    public function test_timeout_is_reported_as_a_timeout(): void
    {
        Http::fake(['https://brand.example/lotion' => fn () => throw new ConnectionException(
            'cURL error 28: Operation timed out after 15001 milliseconds',
        )]);
        $result = $this->verifier()->verifyDetailed('Aqua, Glycerin', ['https://brand.example/lotion']);
        $this->assertFalse($result->isVerified());
        $this->assertSame(SourceVerification::TIMEOUT, $result->status);
        $this->assertStringContainsString('timed out', $result->message);
    }

    public function test_readable_page_with_different_text_reports_a_mismatch(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response('<p>Aqua only</p>', 200, ['Content-Type' => 'text/html'])]);
        $result = $this->verifier()->verifyDetailed('Aqua, Glycerin', ['https://brand.example/lotion']);
        $this->assertFalse($result->isVerified());
        $this->assertSame(SourceVerification::MISMATCH, $result->status);
        $this->assertStringContainsString('does not contain the complete ingredient list', $result->message);
        $this->assertStringContainsString('Glycerin', $result->message);
    }

    public function test_missing_source_url_is_reported_separately(): void
    {
        Http::fake();
        $result = $this->verifier()->verifyDetailed('Aqua, Glycerin', []);
        $this->assertFalse($result->isVerified());
        $this->assertSame(SourceVerification::NO_URLS, $result->status);
        Http::assertNothingSent();
    }
}
