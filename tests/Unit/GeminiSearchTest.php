<?php

namespace Tests\Unit;

use App\Models\Ai\AiProvider;
use App\Services\Ai\Providers\GeminiDriver;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\TestCase;

class GeminiSearchTest extends TestCase
{
    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);
        Container::setInstance(null);
        parent::tearDown();
    }

    public function test_search_tool_is_sent_and_grounding_is_preserved_without_thought_text(): void
    {
        $container = Container::getInstance();
        $container->instance('config', new Repository());
        $container->instance(Factory::class, new Factory());
        Facade::setFacadeApplication($container);
        Http::fake(['*' => Http::response([
            'candidates' => [[
                'content' => ['parts' => [['thought' => true, 'text' => 'private reasoning'], ['text' => '{"exact_match":true}']]],
                'finishReason' => 'STOP',
                'groundingMetadata' => ['webSearchQueries' => ['exact shampoo']],
                'urlContextMetadata' => ['urlMetadata' => [[
                    'retrievedUrl' => 'https://brand.example/shampoo',
                    'urlRetrievalStatus' => 'URL_RETRIEVAL_STATUS_SUCCESS',
                ]]],
                'citationMetadata' => ['citationSources' => [['uri' => 'https://brand.example/shampoo', 'startIndex' => 0, 'endIndex' => 10]]],
            ]],
            'usageMetadata' => ['promptTokenCount' => 12, 'candidatesTokenCount' => 34],
        ])]);
        $provider = new class extends AiProvider {
            public function resolvedApiKey(): ?string { return 'test-key'; }
        };
        $result = (new GeminiDriver())->send($provider, 'Research.', [['role' => 'user', 'content' => 'Shampoo']], 'test-model', 4096, webSearch: true);
        Http::assertSent(fn ($request) => isset($request['tools'][0]['google_search'], $request['tools'][1]['url_context']) && !isset($request['generationConfig']['responseSchema']));
        $this->assertSame('{"exact_match":true}', $result->text);
        $this->assertSame(['exact shampoo'], $result->structured['grounding']['webSearchQueries']);
        $this->assertSame('https://brand.example/shampoo', $result->structured['url_context']['urlMetadata'][0]['retrievedUrl']);
        $this->assertSame('https://brand.example/shampoo', $result->structured['citations']['citationSources'][0]['uri']);
        $this->assertSame(12, $result->usage->inputTokens);
    }
}
