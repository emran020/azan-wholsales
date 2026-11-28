<?php

namespace Tests\Unit;

use App\Data\Ai\AiResult;
use App\Data\Ai\AiUsage;
use App\Data\Ai\FactVerification;
use App\Data\Ai\SourceVerification;
use App\Services\Ai\AiClient;
use App\Services\Ai\IngredientSourceVerifier;
use App\Services\Ai\IngredientTranslator;
use App\Services\Ai\ProductResearch;
use App\Services\Ai\ProductSourceVerifier;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ProductResearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Container::getInstance()->instance('config', new Repository());
    }

    protected function tearDown(): void
    {
        \Mockery::close();
        Container::setInstance(null);
        parent::tearDown();
    }

    private function noSourceFacts(): FactVerification
    {
        return new FactVerification([], [], SourceVerification::failed(
            SourceVerification::NO_URLS,
            'The research response did not include a source page to check the facts against.',
        ));
    }

    private function productVerifier(?FactVerification $result = null): ProductSourceVerifier
    {
        $verifier = \Mockery::mock(ProductSourceVerifier::class);
        if ($result !== null) {
            $verifier->allows('verifyFacts')->andReturn($result);
        }

        return $verifier;
    }

    private function translator(): IngredientTranslator
    {
        return \Mockery::mock(IngredientTranslator::class);
    }

    public static function researchCases(): array
    {
        return [
            'exact product with real search' => [true, true, true, 'Test Shampoo', true],
            'no source links' => [false, true, true, 'Test Shampoo', false],
            'citations without optional query list' => [true, false, true, 'Test Shampoo', true],
            'no exact match falls back with warning' => [true, true, false, 'Test Shampoo', 'fallback'],
            'different product' => [true, true, true, 'Other Shampoo', false],
            'echo casing and whitespace' => [true, true, true, '  TEST  Shampoo  ', true],
            'different pack' => [true, true, true, 'Test Shampoo 500ml', false],
        ];
    }

    #[DataProvider('researchCases')]
    public function test_only_exact_products_with_search_evidence_are_accepted(bool $sources, bool $queries, bool $exact, string $name, bool|string $expected): void
    {
        $client = \Mockery::mock(AiClient::class);
        $usage = new AiUsage(inputTokens: 20, outputTokens: 40);
        $client->shouldReceive('send')->times($sources ? 1 : 2)->withArgs(function (...$args) {
            $identity = json_decode($args[1][0]['content'], true);
            return $args[6] === 'gemini' && $args[7] === true
                && $identity['Brand'] === 'Test Brand' && $identity['Country of manufacture'] === 'Germany'
                && $identity['Meta title'] === 'Test Brand Shampoo 375ml'
                && $identity['Meta description'] === 'Alternate variant name for research.'
                && !isset($identity['SKU'], $identity['Recorded specifications']);
        })->andReturn(AiResult::success(json_encode([
            'exact_match' => $exact, 'requested_name' => $name, 'matched_product' => 'Test Shampoo 375ml',
            'facts' => ['Contains verified ingredient.'],
        ]), ['grounding' => [
            'groundingChunks' => $sources ? [['web' => ['uri' => 'https://example.com/shampoo', 'title' => 'Product label']]] : [],
            'webSearchQueries' => $queries ? ['Test Brand Test Shampoo Germany 375ml'] : [],
            'groundingSupports' => [['segment' => ['text' => 'Contains verified ingredient.'], 'groundingChunkIndices' => [0]]],
            'searchEntryPoint' => ['renderedContent' => '<div>Search suggestions</div>'],
        ]], $usage, 'gemini-test', 'STOP', 25));
        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier($this->noSourceFacts()),
            $this->translator(),
        ))->search([
            'Name' => 'Test Shampoo', 'Brand' => 'Test Brand', 'Country of manufacture' => 'Germany',
            'SKU' => 'INTERNAL', 'Recorded specifications' => 'Not for search',
            'Meta title' => 'Test Brand Shampoo 375ml', 'Meta description' => 'Alternate variant name for research.',
        ]);
        if ($expected === 'fallback') {
            $this->assertTrue($result->isSuccess());
            $this->assertSame('', $result->text);
            $this->assertSame([], $result->structured['sources']);
            $this->assertTrue($result->structured['no_exact_match']);
            $this->assertStringContainsString('review carefully', strtolower($result->structured['warning']));
            return;
        }

        $this->assertSame($expected, $result->isSuccess());
        if ($sources) {
            $this->assertSame($usage, $result->usage);
        } else {
            $this->assertSame(40, $result->usage->inputTokens);
            $this->assertSame(80, $result->usage->outputTokens);
        }
        if ($expected === true) {
            $this->assertSame('Contains verified ingredient.', $result->text);
            $this->assertSame('https://example.com/shampoo', $result->structured['sources'][0]['url']);
        } else {
            $this->assertSame($sources ? 'research_unverified' : 'research_no_sources', $result->errorCode);
            $this->assertSame('', $result->text);
            $expectedReason = match (true) {
                !$sources => 'no source pages',
                default => 'different requested product name',
            };
            $this->assertStringContainsString($expectedReason, $result->errorMessage);
        }
    }

    public function test_partial_citation_support_keeps_a_fact_the_segment_mostly_covers(): void
    {
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->once()->andReturn(AiResult::success(json_encode([
            'exact_match' => true, 'requested_name' => 'Test Lotion', 'matched_product' => 'Test Lotion',
            'facts' => [
                'Dermatologically tested and suitable for sensitive skin.',
                'Free from parabens.',
            ],
        ]), ['grounding' => [
            'groundingChunks' => [['web' => ['uri' => 'https://brand.example/lotion']]],
            'groundingSupports' => [[
                'segment' => ['text' => 'Dermatologically tested for sensitive skin. Free from parabens.'],
                'groundingChunkIndices' => [0],
            ]],
        ]], AiUsage::empty(), 'test', 'STOP', 10));

        // Every fact is covered by the cited passage, so no page fetch is needed.
        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);

        $this->assertTrue($result->isSuccess());
        $this->assertSame(
            "Dermatologically tested and suitable for sensitive skin.\nFree from parabens.",
            $result->text,
        );
    }

    public function test_citation_metadata_without_grounding_supports_counts_as_cited_evidence(): void
    {
        $fact = 'Enriched with aloe vera and vitamin E.';
        $answer = json_encode([
            'exact_match' => true, 'requested_name' => 'Test Lotion', 'matched_product' => 'Test Lotion',
            'facts' => [$fact],
        ], JSON_UNESCAPED_SLASHES);
        $start = strpos($answer, $fact);
        $this->assertIsInt($start);

        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->once()->andReturn(AiResult::success($answer, [
            'grounding' => ['groundingChunks' => [['web' => ['uri' => 'https://brand.example/lotion']]]],
            'citations' => ['citationSources' => [[
                'uri' => 'https://brand.example/lotion',
                'startIndex' => $start,
                'endIndex' => $start + strlen($fact),
            ]]],
        ], AiUsage::empty(), 'test', 'STOP', 10));

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);

        // Citation metadata alone is enough to keep the fact.
        $this->assertTrue($result->isSuccess());
        $this->assertSame($fact, $result->text);
        $this->assertContains('https://brand.example/lotion', array_column($result->structured['sources'], 'url'));
    }

    public function test_uncited_fact_is_verified_from_the_retrieved_source_page(): void
    {
        $fact = 'Paraben free and dermatologically tested.';
        $url = 'https://brand.example/lotion';
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->once()->andReturn(AiResult::success(json_encode([
            'exact_match' => true, 'requested_name' => 'Test Lotion', 'matched_product' => 'Test Lotion',
            'facts' => [$fact],
        ]), ['grounding' => [
            'groundingChunks' => [['web' => ['uri' => $url]]],
            'groundingSupports' => [],
        ]], AiUsage::empty(), 'test', 'STOP', 10));

        $verifier = \Mockery::mock(ProductSourceVerifier::class);
        $verifier->shouldReceive('verifyFacts')->once()->with([$fact], [$url])->andReturn(
            new FactVerification([$fact], [$fact => $url], null),
        );

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $verifier,
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);

        $this->assertTrue($result->isSuccess());
        $this->assertSame($fact, $result->text);
        $this->assertContains($url, array_column($result->structured['sources'], 'url'));
    }

    public function test_unreachable_source_page_reports_the_actual_reason(): void
    {
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->twice()->andReturn($this->uncitedResult());
        $failure = new FactVerification([], [], SourceVerification::failed(
            SourceVerification::BLOCKED,
            'The research source refused access (HTTP 403).',
            'https://brand.example/lotion',
        ));

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier($failure),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);

        $this->assertFalse($result->isSuccess());
        $this->assertSame('research_sources_unreachable', $result->errorCode);
        $this->assertStringContainsString('HTTP 403', $result->errorMessage);
        $this->assertStringContainsString('could not be opened', $result->errorMessage);
    }

    public function test_source_page_mismatch_reports_unsupported_facts(): void
    {
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->twice()->andReturn($this->uncitedResult());
        $failure = new FactVerification([], [], SourceVerification::failed(
            SourceVerification::MISMATCH,
            'The research source pages were opened but do not support the returned product facts.',
        ));

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier($failure),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);

        $this->assertFalse($result->isSuccess());
        $this->assertSame('research_evidence_mismatch', $result->errorCode);
        $this->assertStringContainsString('did not support the returned facts', $result->errorMessage);
    }

    public function test_no_source_never_becomes_an_inferred_fact(): void
    {
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->twice()->andReturn($this->uncitedResult());

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier($this->noSourceFacts()),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);

        $this->assertFalse($result->isSuccess());
        $this->assertSame('research_no_sources', $result->errorCode);
        $this->assertSame('', $result->text);
        $this->assertStringContainsString('no source pages', $result->errorMessage);
    }

    private function uncitedResult(): AiResult
    {
        return AiResult::success(json_encode([
            'exact_match' => true, 'requested_name' => 'Test Lotion', 'matched_product' => 'Test Lotion',
            'facts' => ['Contains an unverified claim.'],
        ]), ['grounding' => [
            'groundingChunks' => [['web' => ['uri' => 'https://brand.example/lotion']]],
            'groundingSupports' => [],
        ]], AiUsage::empty(), 'test', 'STOP', 10);
    }

    public static function ingredientCases(): array
    {
        return [
            'complete official list' => [[], true],
            'no full list available' => [null, true],
            'partial list' => [['complete' => false], false],
            'retailer list' => [['source_kind' => 'retailer'], false],
            'missing citation' => [['uncited' => true], false],
            'truncated list' => [['text' => 'Aqua, Glycerin, ...'], false],
            'uncited tail' => [['text' => 'Aqua, Glycerin, Niacinamide, Invented'], false],
        ];
    }

    #[DataProvider('ingredientCases')]
    public function test_full_ingredients_need_complete_official_citation(?array $changes, bool $accepted): void
    {
        $list = $changes === null ? null : array_replace([
            'text' => 'Aqua, Glycerin, Niacinamide', 'text_english' => 'Aqua, Glycerin, Niacinamide',
            'complete' => true, 'source_kind' => 'official_manufacturer',
        ], $changes);
        $client = \Mockery::mock(AiClient::class);
        $usage = AiUsage::empty();
        $client->shouldReceive('send')->times($accepted ? 1 : 2)->andReturn(AiResult::success(json_encode([
            'exact_match' => true, 'requested_name' => 'Test Lotion', 'matched_product' => 'Test Lotion',
            'facts' => ['Official lotion.'], 'full_ingredients' => $list,
        ]), ['grounding' => [
            'groundingChunks' => [['web' => ['uri' => 'https://brand.example/lotion']]],
            'webSearchQueries' => ['Test Lotion official full ingredients'],
            'groundingSupports' => [
                ['segment' => ['text' => 'Official lotion.'], 'groundingChunkIndices' => [0]],
                ['segment' => ['text' => 'Aqua, Glycerin, Niacinamide'], 'groundingChunkIndices' => empty($changes['uncited']) ? [0] : []],
            ],
        ]], $usage, 'test', 'STOP', 10));
        $verifier = \Mockery::mock(IngredientSourceVerifier::class);
        $verifier->allows('verifyDetailed')->andReturn(SourceVerification::failed(
            SourceVerification::MISMATCH,
            'The source page was opened but does not contain the complete ingredient list verbatim.',
        ));
        $result = (new ProductResearch(
            $client,
            $verifier,
            $this->productVerifier(),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);
        $this->assertSame($accepted, $result->isSuccess());
        $this->assertEquals($usage, $result->usage);
        if ($accepted) {
            $expectedText = $list === null ? null : ($list['text_english'] ?? $list['text']);
            $this->assertSame($expectedText, $result->structured['full_ingredients']['text'] ?? null);
            if ($list !== null) {
                $this->assertSame($list['text'], $result->structured['full_ingredients']['text_original']);
                $this->assertSame('https://brand.example/lotion', $result->structured['full_ingredients']['source_url']);
            }
        } else {
            $this->assertSame('research_ingredients_unverified', $result->errorCode);
        }
    }

    public static function pageVerificationCases(): array
    {
        return [
            'official page contains entire list' => [true, true],
            'source cannot confirm whole list' => [false, true],
            'no search metadata but page verifies full list' => [true, false],
        ];
    }

    #[DataProvider('pageVerificationCases')]
    public function test_verbatim_list_attribution_is_verified_against_actual_source_page(bool $verified, bool $grounded): void
    {
        // Real Gemini responses can cite facts in groundingSupports, while only
        // attributing part of a verbatim ingredient list in citationMetadata.
        $text = 'Aqua / Water, Glycerin, Niacinamide, Ceramide NP';
        $url = 'https://brand.example/lotion';
        $answer = json_encode([
            'exact_match' => true, 'requested_name' => 'Baby Lotion 473ml', 'matched_product' => 'Baby Lotion',
            'facts' => ['Official baby lotion.'],
            'full_ingredients' => ['text' => $text, 'text_english' => $text, 'complete' => true, 'source_kind' => 'official_manufacturer'],
        ], JSON_UNESCAPED_SLASHES);
        $start = strpos($answer, $text);
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->times($verified ? 1 : 2)->andReturn(AiResult::success($answer, [
            'grounding' => $grounded ? [
                'webSearchQueries' => ['Baby Lotion official ingredients'],
                'groundingChunks' => [['web' => ['uri' => $url]]],
                'groundingSupports' => [['segment' => ['text' => 'Official baby lotion.'], 'groundingChunkIndices' => [0]]],
            ] : [],
            'citations' => ['citationSources' => [['uri' => $url, 'startIndex' => $start, 'endIndex' => $start + strlen('Aqua / Water, Glycerin, Niacinamide')]]],
        ], AiUsage::empty(), 'test', 'STOP', 10));
        $verifier = \Mockery::mock(IngredientSourceVerifier::class);
        $verifier->shouldReceive('verifyDetailed')->times($verified ? 1 : 2)->with($text, [$url])->andReturn(
            $verified
                ? SourceVerification::verified($url)
                : SourceVerification::failed(SourceVerification::MISMATCH, 'The source page does not contain the list verbatim.', $url),
        );
        $result = (new ProductResearch(
            $client,
            $verifier,
            $this->productVerifier($this->noSourceFacts()),
            $this->translator(),
        ))->search(['Name' => 'Baby Lotion 473ml']);
        $this->assertSame($verified, $result->isSuccess());
        if ($verified) {
            $this->assertSame([
                'text' => $text, 'text_original' => $text, 'source_url' => $url,
            ], $result->structured['full_ingredients']);
        } else {
            $this->assertSame('research_ingredients_unverified', $result->errorCode);
        }
    }

    private function japaneseList(): array
    {
        return [
            'text' => '水, ベース成分. ミリスチン酸, 洗浄成分（石けん成分）. グリセリン, 保湿成分. 水酸化Ｋ, ベース成分. （アクリレーツ／アクリル酸アルキル（Ｃ１０－３０））クロスポリマー, ベース成分.',
            'text_english' => 'Water, Base ingredient. Myristic Acid, Cleansing agent (soap base). Glycerin, Humectant. Potassium Hydroxide, Base ingredient. (Acrylates/Alkyl Acrylate (C10-30)) Crosspolymer, Base ingredient.',
            'complete' => true,
            'source_kind' => 'official_manufacturer',
        ];
    }

    private function japaneseResult(array $list): AiResult
    {
        return AiResult::success(json_encode([
            'exact_match' => true, 'requested_name' => 'Test Soap', 'matched_product' => 'Test Soap',
            'facts' => ['Gentle cleansing formula.'], 'full_ingredients' => $list,
        ], JSON_UNESCAPED_UNICODE), ['grounding' => [
            'groundingChunks' => [['web' => ['uri' => 'https://brand.example/soap']]],
            'groundingSupports' => [
                ['segment' => ['text' => 'Gentle cleansing formula.'], 'groundingChunkIndices' => [0]],
                ['segment' => ['text' => $list['text']], 'groundingChunkIndices' => [0]],
            ],
        ]], new AiUsage(20, 40), 'test', 'STOP', 10);
    }

    public function test_japanese_list_is_verified_verbatim_but_written_in_english(): void
    {
        $list = $this->japaneseList();
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->once()->andReturn($this->japaneseResult($list));

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $this->translator(),
        ))->search(['Name' => 'Test Soap']);

        $this->assertTrue($result->isSuccess());
        $this->assertSame($list['text_english'], $result->structured['full_ingredients']['text']);
        $this->assertSame($list['text'], $result->structured['full_ingredients']['text_original']);
        $this->assertStringNotContainsString('ミリスチン酸', $result->structured['full_ingredients']['text']);
        $this->assertStringNotContainsString('Ｃ１０－３０', $result->structured['full_ingredients']['text']);
        $this->assertStringContainsString('C10-30', $result->structured['full_ingredients']['text']);
    }

    public function test_latin_script_foreign_list_without_english_copy_is_translated(): void
    {
        $list = [
            'text' => 'Eau, Glycérine, Acide myristique',
            'complete' => true,
            'source_kind' => 'official_manufacturer',
        ];
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->once()->andReturn($this->japaneseResult($list));
        $translator = \Mockery::mock(IngredientTranslator::class);
        $translator->shouldReceive('toEnglish')->once()->with($list['text'])->andReturn([
            'Water, Glycerin, Myristic Acid', new AiUsage(3, 6), 5,
        ]);

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $translator,
        ))->search(['Name' => 'Test Soap']);

        $this->assertTrue($result->isSuccess());
        $this->assertSame('Water, Glycerin, Myristic Acid', $result->structured['full_ingredients']['text']);
        $this->assertSame($list['text'], $result->structured['full_ingredients']['text_original']);
        $this->assertEquals(new AiUsage(23, 46), $result->usage);
        $this->assertSame(15, $result->latencyMs);
    }

    public function test_full_width_english_copy_is_normalized_for_the_writer(): void
    {
        $list = $this->japaneseList();
        $list['text_english'] = 'Water, Ｂａｓｅ ingredient. Myristic Acid, Cleansing agent （soap base）. Glycerin, Humectant. Potassium Hydroxide, Base ingredient. （Acrylates／Alkyl Acrylate （C10－30）） Crosspolymer, Base ingredient.';
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->once()->andReturn($this->japaneseResult($list));

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $this->translator(),
        ))->search(['Name' => 'Test Soap']);

        $this->assertTrue($result->isSuccess());
        $this->assertSame($this->japaneseList()['text_english'], $result->structured['full_ingredients']['text']);
    }

    public function test_missing_english_copy_is_translated_and_its_usage_is_recorded(): void
    {
        $list = $this->japaneseList();
        unset($list['text_english']);
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->once()->andReturn($this->japaneseResult($list));
        $translator = \Mockery::mock(IngredientTranslator::class);
        $translator->shouldReceive('toEnglish')->once()->with($list['text'])->andReturn([
            'Water, Base ingredient. Myristic Acid, Cleansing agent (soap base). Glycerin, Humectant. Potassium Hydroxide, Base ingredient. (Acrylates/Alkyl Acrylate (C10-30)) Crosspolymer, Base ingredient.',
            new AiUsage(5, 10),
            7,
        ]);

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $translator,
        ))->search(['Name' => 'Test Soap']);

        $this->assertTrue($result->isSuccess());
        $this->assertStringStartsWith('Water, Base ingredient.', $result->structured['full_ingredients']['text']);
        $this->assertEquals(new AiUsage(25, 50), $result->usage);
        $this->assertSame(17, $result->latencyMs);
    }

    public function test_non_english_list_that_cannot_be_translated_is_rejected_with_the_reason(): void
    {
        $list = $this->japaneseList();
        unset($list['text_english']);
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->twice()->andReturn(
            $this->japaneseResult($list),
            $this->japaneseResult($list),
        );
        $translator = \Mockery::mock(IngredientTranslator::class);
        $translator->shouldReceive('toEnglish')->twice()->andReturn([null, new AiUsage(), 0]);

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $translator,
        ))->search(['Name' => 'Test Soap']);

        $this->assertFalse($result->isSuccess());
        $this->assertSame('research_ingredients_unverified', $result->errorCode);
        $this->assertStringContainsString('English', $result->errorMessage);
    }

    public function test_translation_that_is_still_foreign_is_rejected(): void
    {
        $list = $this->japaneseList();
        unset($list['text_english']);
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->twice()->andReturn(
            $this->japaneseResult($list),
            $this->japaneseResult($list),
        );
        $translator = \Mockery::mock(IngredientTranslator::class);
        $translator->shouldReceive('toEnglish')->twice()->andReturn([
            'Eau, Glycérine, Acide myristique', new AiUsage(4, 8), 3,
        ]);

        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier(),
            $translator,
        ))->search(['Name' => 'Test Soap']);

        $this->assertFalse($result->isSuccess());
        $this->assertSame('research_ingredients_unverified', $result->errorCode);
        $this->assertStringContainsString('English', $result->errorMessage);
    }

    public function test_missing_evidence_retries_once_with_the_missing_reason_and_records_both_calls(): void
    {
        $answer = json_encode([
            'exact_match' => true, 'requested_name' => 'Test Lotion', 'matched_product' => 'Test Lotion',
            'facts' => ['Verified lotion.'], 'full_ingredients' => null,
        ]);
        $first = AiResult::success($answer, ['grounding' => []], new AiUsage(10, 20, 3, 4), 'test', 'STOP', 10);
        $second = AiResult::success($answer, ['grounding' => [
            'groundingChunks' => [['web' => ['uri' => 'https://brand.example/lotion']]],
            'groundingSupports' => [['segment' => ['text' => 'Verified lotion.'], 'groundingChunkIndices' => [0]]],
        ]], new AiUsage(30, 40, 5, 6), 'test', 'STOP', 20);
        $client = \Mockery::mock(AiClient::class);
        $calls = 0;
        $client->shouldReceive('send')->twice()->withArgs(function (...$args) use (&$calls) {
            $calls++;
            return $args[7] === true && ($calls === 1 || (
                str_contains($args[0], 'previous attempt supplied no verifiable source evidence')
                && str_contains($args[0], 'What was missing:')
                && str_contains($args[0], 'no source pages')
            ));
        })->andReturn($first, $second);
        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier($this->noSourceFacts()),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);
        $this->assertTrue($result->isSuccess());
        $this->assertSame('Verified lotion.', $result->text);
        $this->assertEquals(new AiUsage(40, 60, 8, 10), $result->usage);
        $this->assertSame(30, $result->latencyMs);
    }

    public function test_retry_provider_failure_keeps_previous_billable_usage(): void
    {
        $client = \Mockery::mock(AiClient::class);
        $client->shouldReceive('send')->twice()->andReturn(
            AiResult::success(json_encode(['exact_match' => true, 'requested_name' => 'Test Lotion', 'matched_product' => 'Test Lotion', 'facts' => ['Uncited lotion.']]), [], new AiUsage(10, 20), 'test', 'STOP', 10),
            AiResult::failed('test', 20, 'http_503', 'Provider temporarily unavailable.'),
        );
        $result = (new ProductResearch(
            $client,
            \Mockery::mock(IngredientSourceVerifier::class),
            $this->productVerifier($this->noSourceFacts()),
            $this->translator(),
        ))->search(['Name' => 'Test Lotion']);
        $this->assertFalse($result->isSuccess());
        $this->assertSame('http_503', $result->errorCode);
        $this->assertSame(10, $result->usage->inputTokens);
        $this->assertSame(20, $result->usage->outputTokens);
        $this->assertSame(30, $result->latencyMs);
    }
}
