<?php

namespace Tests\Unit;

use App\Data\Ai\SourceVerification;
use App\Services\Ai\ProductSourceVerifier;
use Illuminate\Container\Container;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\TestCase;

class ProductSourceVerifierTest extends TestCase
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

    private function verifier(): ProductSourceVerifier
    {
        return new class extends ProductSourceVerifier {
            protected function addresses(string $host): array
            {
                return $host === 'brand.example' ? ['93.184.216.34'] : ['127.0.0.1'];
            }
        };
    }

    public function test_page_may_paraphrase_punctuation_but_still_supports_the_fact(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response(
            '<h1>Baby Lotion</h1><p>Dermatologically tested for <a href="/skin">sensitive skin</a>. Paraben free.</p>',
            200, ['Content-Type' => 'text/html'],
        )]);

        $result = $this->verifier()->verifyFacts([
            'Dermatologically tested and suitable for sensitive skin.',
            'Paraben free.',
        ], ['https://brand.example/lotion']);

        $this->assertTrue($result->isVerified());
        $this->assertCount(2, $result->facts);
        $this->assertSame(['https://brand.example/lotion'], $result->sourceUrls());
    }

    public function test_a_different_percentage_is_not_the_same_fact(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response(
            'Enriched with 70% aloe vera. Dermatologically tested.',
            200, ['Content-Type' => 'text/plain'],
        )]);

        $result = $this->verifier()->verifyFacts([
            'Enriched with 98% aloe vera.',
            'Dermatologically tested.',
        ], ['https://brand.example/lotion']);

        $this->assertSame(['Dermatologically tested.'], $result->facts);
        $this->assertNull($result->failure);
    }

    public function test_an_invented_tail_is_not_carried_by_a_supported_head(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response(
            'Enriched with aloe vera and vitamin E.',
            200, ['Content-Type' => 'text/plain'],
        )]);

        $result = $this->verifier()->verifyFacts([
            'Enriched with aloe vera and vitamin E, retinol, peptides and ceramides.',
        ], ['https://brand.example/lotion']);

        $this->assertFalse($result->isVerified());
        $this->assertSame(SourceVerification::MISMATCH, $result->failure->status);
    }

    public function test_blocked_page_returns_the_reason_instead_of_a_silent_null(): void
    {
        Http::fake(['https://brand.example/lotion' => Http::response('', 403, ['Content-Type' => 'text/html'])]);

        $result = $this->verifier()->verifyFacts(['Paraben free.'], ['https://brand.example/lotion']);

        $this->assertFalse($result->isVerified());
        $this->assertSame(SourceVerification::BLOCKED, $result->failure->status);
        $this->assertStringContainsString('HTTP 403', $result->failure->message);
    }
}
