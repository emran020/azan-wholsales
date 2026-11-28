<?php

namespace Tests\Unit;

use App\Data\Ai\AiResult;
use App\Data\Ai\AiUsage;
use App\Services\Ai\ProductDescriptionPolicy;
use App\Services\Ai\ProductTextFacts;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\TestCase;

class ProductDescriptionPolicyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Illuminate\Container\Container::getInstance()->instance('config', new \Illuminate\Config\Repository());
    }

    protected function tearDown(): void
    {
        \Mockery::close();
        \Illuminate\Container\Container::setInstance(null);
        parent::tearDown();
    }

    public function test_screenshot_failures_are_rejected(): void
    {
        $policy = new ProductDescriptionPolicy();
        $facts = ['Name' => 'Pantene Smooth & Silky Shampoo 375ml', 'Category' => 'Hair Care'];
        $this->assertNotNull($policy->issue('Contains Botanical Active Complex.', $facts));
        $this->assertNotNull($policy->issue('Contains Botanical Active Complex.', $facts + ['Meta description' => 'Contains Botanical Active Complex.']));
        $this->assertNotNull($policy->issue('Supports healthy-looking skin.', $facts));
        $this->assertNotNull($policy->issue('<h3>How to Use</h3><p>Apply every morning.</p>', $facts));
        $this->assertNull($policy->issue('<p>Pantene Smooth & Silky Shampoo in a 375ml pack.</p>', $facts));
    }

    public function test_refusal_and_empty_output_are_rejected(): void
    {
        $policy = new ProductDescriptionPolicy();
        $this->assertNotNull($policy->issue('<p>NEEDS_HUMAN</p>', []));
        $this->assertNotNull($policy->issue('  ', []));
    }

    public function test_research_supports_sections_without_requiring_recorded_specifications(): void
    {
        $policy = new ProductDescriptionPolicy();
        $facts = ['Name' => 'Test Shampoo', 'Brand' => 'A & B', 'Pack size' => '375ml'];
        $this->assertTrue($policy->needsSpecifications('<h3>How to Use</h3><p>Apply daily.</p>', $facts));
        $facts['Web research'] = 'Label directions: apply to wet hair and rinse.';
        $this->assertNull($policy->issue('<h3>How to Use</h3><p>Apply to wet hair and rinse.</p>', $facts));
        $this->assertFalse($policy->needsSpecifications('How to Use', $facts + ['Recorded specifications' => 'Directions on label.']));
    }

    public static function subjectIds(): array
    {
        return ['unsaved' => [null, null], 'form string' => ['16215', 16215], 'queued integer' => [16215, 16215]];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('subjectIds')]
    public function test_runner_researches_then_keeps_skill_output_and_normalizes_ids(int|string|null $subjectId, ?int $expectedId): void
    {
        $skills = \Mockery::mock(\App\Repositories\Contracts\AiSkillRepositoryInterface::class);
        $requests = \Mockery::mock(\App\Repositories\Contracts\AiRequestRepositoryInterface::class);
        $client = \Mockery::mock(\App\Services\Ai\AiClient::class);
        $cost = \Mockery::mock(\App\Services\Ai\CostCalculator::class);
        $budget = \Mockery::mock(\App\Services\Ai\BudgetGuard::class);
        $duplicates = \Mockery::mock(\App\Services\Ai\DescriptionDuplicateCheck::class);
        \Illuminate\Container\Container::getInstance()->instance(\App\Services\Ai\DescriptionDuplicateCheck::class, $duplicates);
        $duplicates->shouldReceive('matches')->once()->withArgs(fn ($text, $name, $id, $field, $facts) => $id === $expectedId && $facts['Web research'] === 'Label directions: apply to wet hair and rinse.')->andReturn(false);
        $version = new \App\Models\Ai\AiSkillVersion();
        $version->forceFill(['id' => 1, 'ai_skill_id' => 2, 'model' => 'test', 'max_tokens' => 500, 'system_prompt' => 'Write HTML.']);
        $skills->shouldReceive('publishedVersion')->andReturn($version);
        $budget->shouldReceive('blockReason')->andReturn(null);
        $usage = AiUsage::empty();
        $ingredients = ['text' => 'Aqua, Glycerin, Niacinamide', 'source_url' => 'https://example.com/product'];
        $this->mockResearch($ingredients);
        $body = '<h3>How to Use</h3><p>Apply to wet hair and rinse.</p><h3>Ingredients</h3><p>'.$ingredients['text'].'</p>';
        $client->shouldReceive('send')->once()->withArgs(function ($system, $messages, $model, $maxTokens) use ($ingredients) {
            $facts = json_decode($messages[0]['content'], true);
            return str_starts_with($system, 'Write HTML.') && str_contains($system, 'FULL INGREDIENT LIST REQUIREMENT')
                && $facts['Full ingredient list'] === $ingredients['text']
                && $facts['Ingredient source'] === $ingredients['source_url'] && $maxTokens > 500;
        })->andReturn(AiResult::success($body, null, $usage, 'test', 'stop', 20));
        $client->shouldReceive('resolveProvider')->andReturn(null);
        $cost->shouldReceive('costOf')->andReturn(0.001);
        $requests->shouldReceive('record')->twice()->withArgs(fn ($data) => $data['status'] === 'success' && $data['cost_usd'] === 0.001 && $data['subject_id'] === $expectedId)->andReturn(new \App\Models\Ai\AiRequest());
        $runner = new \App\Actions\Ai\RunSkill($skills, $requests, $client, $cost, $budget);
        $result = $runner->handle('product.description', '{"Name":"Test Shampoo","Pack size":"375ml","Full ingredient list":"UNTRUSTED","Ingredient source":"UNTRUSTED"}', ['subject_id' => $subjectId]);
        $this->assertTrue($result->isSuccess());
        $this->assertSame($usage, $result->usage);
        $this->assertSame(30, $result->latencyMs);
        $this->assertSame($body, $result->text);
        $this->assertSame($ingredients, $result->structured['research']['full_ingredients']);
        $this->assertNotEmpty($result->structured['research']['sources']);
    }

    public function test_recorded_ingredient_can_be_repeated(): void
    {
        $this->assertNull((new ProductDescriptionPolicy())->issue(
            '<h3>Key Ingredients</h3><p>Niacinamide.</p>',
            ['Name' => 'Baby Lotion', 'Recorded specifications' => 'Ingredients: Niacinamide.'],
        ));
    }

    public function test_duplicate_comparison_ignores_changed_titles(): void
    {
        $body = 'This formula offers daily care with a lightweight texture and comfortable finish. '
            .'It helps maintain a balanced routine with consistent application and a simple approach to personal care. '
            .'Keep the bottle in a convenient place and include it as part of your everyday routine.';
        $policy = new ProductDescriptionPolicy();
        $this->assertTrue($policy->isDuplicate('<h3>Product Overview</h3><p>Product A '.$body.'</p>', 'Product A', 'Product B '.$body, 'Product B'));
        $this->assertFalse($policy->isDuplicate('A 375ml shampoo.', 'Product A', 'A 473ml baby lotion.', 'Product B'));
    }

    public function test_facts_keep_all_categories_long_specs_and_exclude_old_copy(): void
    {
        $product = $this->product();
        $product->specifications = '<p>'.str_repeat('Recorded ingredient detail. ', 40).'</p>';
        $product->description = 'UNVERIFIED OLD DESCRIPTION';
        $product->meta_title = '<p>Test Shampoo variant</p>';
        $product->meta_description = '   Extra identity hints.   ';
        $facts = (new ProductTextFacts())->forProduct($product);
        $this->assertSame('Hair Care, Shampoo', $facts['Category']);
        $this->assertSame('Test Shampoo variant', $facts['Meta title']);
        $this->assertSame('Extra identity hints.', $facts['Meta description']);
        $product->meta_title = '   ';
        $product->meta_description = '<p><br></p>';
        $emptyMeta = (new ProductTextFacts())->forProduct($product);
        $this->assertArrayNotHasKey('Meta title', $emptyMeta);
        $this->assertArrayNotHasKey('Meta description', $emptyMeta);
        $this->assertGreaterThan(500, mb_strlen($facts['Recorded specifications']));
        $this->assertStringNotContainsString('UNVERIFIED', (new ProductTextFacts())->toPrompt($facts));
        $this->assertSame($facts, json_decode((new ProductTextFacts())->toPrompt($facts), true));
    }

    public function test_combo_members_and_medicine_flag_are_in_facts(): void
    {
        $product = $this->product();
        $product->product_type = 3;
        $member = new class extends Model {};
        $member->offer_quantity = 2;
        $member->setRelation('product', $this->product());
        $product->setRelation('comboProducts', collect([$member]));
        $facts = (new ProductTextFacts())->forProduct($product);
        $this->assertSame('Test Shampoo (quantity: 2)', $facts['Members']);
        $product->generic_id = 7;
        $this->assertSame('yes', (new ProductTextFacts())->forProduct($product)['Is medicine']);
    }

    public function test_rejected_output_preserves_billable_usage(): void
    {
        $usage = AiUsage::empty();
        $result = AiResult::success('invented text', null, $usage, 'test-model', 'end_turn', 25)
            ->rejected('description_quality', 'Review required');
        $this->assertFalse($result->isSuccess());
        $this->assertSame($usage, $result->usage);
        $this->assertSame(25, $result->latencyMs);
        $this->assertSame('', $result->text);
    }

    public function test_runner_enforces_policy_and_records_validation_failure(): void
    {
        $skills = \Mockery::mock(\App\Repositories\Contracts\AiSkillRepositoryInterface::class);
        $requests = \Mockery::mock(\App\Repositories\Contracts\AiRequestRepositoryInterface::class);
        $client = \Mockery::mock(\App\Services\Ai\AiClient::class);
        $cost = \Mockery::mock(\App\Services\Ai\CostCalculator::class);
        $budget = \Mockery::mock(\App\Services\Ai\BudgetGuard::class);
        $version = new \App\Models\Ai\AiSkillVersion();
        $version->forceFill(['id' => 1, 'ai_skill_id' => 2, 'model' => 'test', 'max_tokens' => 500, 'system_prompt' => 'Write HTML.']);
        $skills->shouldReceive('publishedVersion')->with('product.description')->andReturn($version);
        $budget->shouldReceive('blockReason')->andReturn(null);
        $this->mockResearch();
        $client->shouldReceive('send')->once()->withArgs(function ($system, $messages) {
            return str_contains($system, 'PRODUCT FACTUALITY RULES')
                && json_decode($messages[0]['content'], true)['Name'] === 'Shampoo';
        })->andReturn(AiResult::success('Botanical Active Complex', null, AiUsage::empty(), 'test', 'stop', 20));
        $client->shouldReceive('resolveProvider')->andReturn(null);
        $cost->shouldReceive('costOf')->andReturn(0.001);
        $requests->shouldReceive('record')->once()->withArgs(function ($data) {
            return $data['status'] === 'failed' && $data['error_code'] === 'description_quality' && $data['cost_usd'] === 0.001;
        })->andReturn(new \App\Models\Ai\AiRequest());
        $requests->shouldReceive('record')->once()->withArgs(fn ($data) => $data['status'] === 'success' && $data['provider'] === 'gemini')->andReturn(new \App\Models\Ai\AiRequest());
        $runner = new \App\Actions\Ai\RunSkill($skills, $requests, $client, $cost, $budget);
        $result = $runner->handle('product.description', '{"Name":"Shampoo"}');
        $this->assertTrue($result->isSuccess());
        $this->assertStringContainsString('Shampoo', $result->text);
        $this->assertStringNotContainsString('Botanical Active Complex', $result->text);
        $this->assertTrue($result->structured['research']['best_effort']);
        $this->assertNotEmpty($result->structured['research']['warning']);
    }

    public static function fallbackCases(): array
    {
        return [
            'no sources' => ['research_no_sources', '<p>Test Shampoo from Test Brand, 375ml.</p>', 'product.description'],
            'unreachable pages' => ['research_sources_unreachable', '<p>Test Shampoo from Test Brand, 375ml.</p>', 'product.description'],
            'unverified research' => ['research_unverified', '<p>Test Shampoo from Test Brand, 375ml.</p>', 'product.description'],
            'research provider failed' => ['http_429', '<p>Test Shampoo from Test Brand, 375ml.</p>', 'product.description'],
            'blank writer' => ['research_no_sources', '  ', 'product.description'],
            'empty HTML writer' => ['research_no_sources', '<p>&nbsp;</p>', 'product.description'],
            'refusing writer' => ['research_no_sources', 'NEEDS_HUMAN', 'product.description'],
            'error text writer' => ['research_no_sources', 'Error: no source pages found.', 'product.description'],
            'writer API failed' => ['research_no_sources', null, 'product.description'],
            'short description' => ['research_no_sources', 'NEEDS_HUMAN', 'product.short_description'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('fallbackCases')]
    public function test_missing_research_always_returns_reviewable_description(string $researchCode, ?string $body, string $skillKey): void
    {
        $skills = \Mockery::mock(\App\Repositories\Contracts\AiSkillRepositoryInterface::class);
        $requests = \Mockery::mock(\App\Repositories\Contracts\AiRequestRepositoryInterface::class);
        $client = \Mockery::mock(\App\Services\Ai\AiClient::class);
        $cost = \Mockery::mock(\App\Services\Ai\CostCalculator::class);
        $budget = \Mockery::mock(\App\Services\Ai\BudgetGuard::class);
        $duplicates = \Mockery::mock(\App\Services\Ai\DescriptionDuplicateCheck::class);
        \Illuminate\Container\Container::getInstance()->instance(\App\Services\Ai\DescriptionDuplicateCheck::class, $duplicates);
        $duplicates->allows('matches')->andReturn(false);
        $version = new \App\Models\Ai\AiSkillVersion();
        $version->forceFill(['id' => 1, 'ai_skill_id' => 2, 'model' => 'test', 'max_tokens' => 500, 'system_prompt' => 'Write product copy.']);
        $skills->shouldReceive('publishedVersion')->andReturn($version);
        $budget->shouldReceive('blockReason')->andReturn(null);
        $research = \Mockery::mock(\App\Services\Ai\ProductResearch::class);
        $research->shouldReceive('providerKey')->andReturn('gemini');
        $research->shouldReceive('search')->once()->andReturn(AiResult::failed('research', 10, $researchCode, 'No verified evidence.'));
        \Illuminate\Container\Container::getInstance()->instance(\App\Services\Ai\ProductResearch::class, $research);
        $usage = new AiUsage(inputTokens: 10, outputTokens: 20);
        $client->shouldReceive('send')->once()->withArgs(function ($system, $messages) {
            $facts = json_decode($messages[0]['content'], true);
            return str_contains($system, 'BEST-EFFORT DESCRIPTION')
                && $facts['Brand'] === 'Test Brand' && $facts['Category'] === 'Shampoo'
                && $facts['Meta title'] === 'Test Brand Shampoo'
                && $facts['Meta description'] === 'Hair care product'
                && $facts['Web research'] === '' && $facts['Research sources'] === '[]'
                && !isset($facts['Full ingredient list']);
        })->andReturn($body === null ? AiResult::failed('test', 20, 'http_500', 'Unavailable')
            : AiResult::success($body, null, $usage, 'test', 'stop', 20));
        $client->shouldReceive('resolveProvider')->andReturn(null);
        $cost->shouldReceive('costOf')->andReturn(0.001);
        $requests->shouldReceive('record')->twice()->andReturn(new \App\Models\Ai\AiRequest());
        $result = (new \App\Actions\Ai\RunSkill($skills, $requests, $client, $cost, $budget))->handle($skillKey, json_encode([
            'Name' => 'Test Shampoo', 'Brand' => 'Test Brand', 'Category' => 'Shampoo', 'Pack size' => '375ml',
            'Meta title' => 'Test Brand Shampoo', 'Meta description' => 'Hair care product',
            'Full ingredient list' => 'UNTRUSTED',
        ]));
        $this->assertTrue($result->isSuccess());
        $this->assertStringContainsString('Test Shampoo', $result->text);
        $this->assertStringNotContainsString('NEEDS_HUMAN', $result->text);
        $this->assertStringNotContainsString('UNTRUSTED', $result->text);
        $this->assertSame([], $result->structured['research']['sources']);
        $this->assertStringContainsString('review carefully', $result->structured['research']['warning']);
        $this->assertSame(30, $result->latencyMs);
        if ($body !== null) {
            $this->assertSame($usage, $result->usage);
        }
    }

    public function test_new_policy_replaces_legacy_suffix_and_preserves_skill_sections(): void
    {
        $policy = new ProductDescriptionPolicy();
        $prompt = $policy->writingPrompt("Write these sections: Product Overview, Key Ingredients.\nPRODUCT FACTUALITY RULES (override conflicting length, section and inference instructions above):\nOLD RULES");
        $this->assertStringStartsWith('Write these sections: Product Overview, Key Ingredients.', $prompt);
        $this->assertStringNotContainsString('OLD RULES', $prompt);
        $this->assertStringContainsString('source-backed Web research', $prompt);
        $this->assertStringContainsString('Ingredient names must always be written in English', $prompt);
    }

    public static function unavailableWriterCases(): array
    {
        return ['no published skill' => [false, false], 'budget blocked' => [true, true]];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('unavailableWriterCases')]
    public function test_unavailable_writer_returns_catalogue_summary_without_spending(bool $published, bool $blocked): void
    {
        config(['ai.model' => 'test']);
        $skills = \Mockery::mock(\App\Repositories\Contracts\AiSkillRepositoryInterface::class);
        $requests = \Mockery::mock(\App\Repositories\Contracts\AiRequestRepositoryInterface::class);
        $client = \Mockery::mock(\App\Services\Ai\AiClient::class);
        $cost = \Mockery::mock(\App\Services\Ai\CostCalculator::class);
        $budget = \Mockery::mock(\App\Services\Ai\BudgetGuard::class);
        $version = new \App\Models\Ai\AiSkillVersion();
        $version->forceFill(['model' => 'test']);
        $skills->shouldReceive('publishedVersion')->andReturn($published ? $version : null);
        if ($published) {
            $budget->shouldReceive('blockReason')->once()->andReturn($blocked ? 'Budget exhausted' : null);
        }
        $client->shouldNotReceive('send');
        $client->shouldReceive('resolveProvider')->andReturn(null);
        $cost->shouldReceive('costOf')->andReturn(0);
        $requests->shouldReceive('record')->once()->andReturn(new \App\Models\Ai\AiRequest());
        $result = (new \App\Actions\Ai\RunSkill($skills, $requests, $client, $cost, $budget))->handle('product.description', json_encode([
            'Name' => 'Shampoo <img src=x onerror=alert(1)>', 'Brand' => 'A & B',
            'Full ingredient list' => 'UNTRUSTED',
        ]));
        $this->assertTrue($result->isSuccess());
        $this->assertStringContainsString('Shampoo', $result->text);
        $this->assertStringContainsString('A &amp; B', $result->text);
        $this->assertStringNotContainsString('<img', $result->text);
        $this->assertStringNotContainsString('UNTRUSTED', $result->text);
        $this->assertNotEmpty($result->structured['research']['warning']);
    }

    public function test_full_description_must_preserve_every_ingredient_and_order(): void
    {
        $policy = new ProductDescriptionPolicy();
        $facts = ['Name' => 'Test Lotion', 'Full ingredient list' => 'Aqua, Glycerin, PEG-40 Hydrogenated Castor Oil, Fragrance & Parfum'];
        $this->assertNull($policy->issue('<h3>Ingredients</h3><p>Aqua, Glycerin, PEG-40 Hydrogenated Castor Oil, Fragrance &amp; Parfum</p>', $facts, true));
        foreach (['Aqua, Glycerin', 'Glycerin, Aqua, PEG-40 Hydrogenated Castor Oil, Fragrance & Parfum', 'Water, Glycerin, PEG-40 Hydrogenated Castor Oil, Fragrance & Parfum'] as $incomplete) {
            $this->assertStringContainsString('complete official ingredient list', $policy->issue($incomplete, $facts, true));
        }
        // Short descriptions retain their existing length and purpose.
        $this->assertNull($policy->issue('Test Lotion.', $facts));
        $this->assertStringNotContainsString('FULL INGREDIENT LIST REQUIREMENT', $policy->writingPrompt('Short copy.'));
        $this->assertStringContainsString('FULL INGREDIENT LIST REQUIREMENT', $policy->writingPrompt('Full copy.', true));
    }

    public function test_japanese_ingredient_copy_is_rejected_when_the_writer_receives_english(): void
    {
        $policy = new ProductDescriptionPolicy();
        $english = 'Water, Myristic Acid, Glycerin, (Acrylates/Alkyl Acrylate (C10-30)) Crosspolymer';
        $facts = ['Name' => 'Test Soap', 'Full ingredient list' => $english];
        $japanese = '<h3>Ingredients</h3><p>水, ミリスチン酸, グリセリン, （アクリレーツ／アクリル酸アルキル（Ｃ１０－３０））クロスポリマー</p>';

        $this->assertStringContainsString('complete official ingredient list', $policy->issue($japanese, $facts, true));
        $this->assertNull($policy->issue('<h3>Ingredients</h3><p>'.$english.'</p>', $facts, true));
    }

    private function mockResearch(?array $ingredients = null): void
    {
        $research = \Mockery::mock(\App\Services\Ai\ProductResearch::class);
        $research->shouldReceive('providerKey')->andReturn('gemini');
        $research->shouldReceive('search')->once()->andReturn(AiResult::success(
            'Label directions: apply to wet hair and rinse.', ['sources' => [['url' => 'https://example.com/product', 'title' => 'Official product']], 'full_ingredients' => $ingredients],
            AiUsage::empty(), 'research-model', 'STOP', 10,
        ));
        \Illuminate\Container\Container::getInstance()->instance(\App\Services\Ai\ProductResearch::class, $research);
    }

    private function product(): Product
    {
        $product = \Mockery::mock(Product::class)->makePartial();
        $product->shouldReceive('loadMissing')->andReturnSelf();
        $product->name = 'Test Shampoo';
        $product->product_type = 1;
        foreach (['brand', 'unit', 'generic', 'productForm', 'manufactureCountry'] as $relation) {
            $product->setRelation($relation, null);
        }
        $product->setRelation('categories', collect([(object) ['name' => 'Hair Care'], (object) ['name' => 'Shampoo']]));
        return $product;
    }
}
