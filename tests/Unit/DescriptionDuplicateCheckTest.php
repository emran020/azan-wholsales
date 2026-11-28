<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Services\Ai\DescriptionDuplicateCheck;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DescriptionDuplicateCheckTest extends TestCase
{
    private Manager $database;

    protected function setUp(): void
    {
        parent::setUp();
        if (!extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('SQLite is needed for this isolated catalogue test.');
        }
        Container::getInstance()->instance('config', new Repository());
        $this->database = new Manager(Container::getInstance());
        $this->database->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->database->bootEloquent();
        $schema = $this->database->getConnection()->getSchemaBuilder();
        $schema->create('products', function ($table) {
            $table->increments('id'); $table->string('name'); $table->integer('brand_id')->nullable();
            $table->text('description')->nullable(); $table->timestamp('updated_at')->nullable(); $table->softDeletes();
        });
        $schema->create('brands', function ($table) { $table->increments('id'); $table->string('brand_name'); $table->softDeletes(); });
        $schema->create('categories', function ($table) { $table->increments('id'); $table->string('name'); $table->softDeletes(); });
        $schema->create('category_product', function ($table) { $table->integer('product_id'); $table->integer('category_id'); });
        $schema->create('ai_drafts', function ($table) {
            $table->increments('id'); $table->string('subject_type'); $table->integer('subject_id');
            $table->string('field'); $table->text('content'); $table->string('status');
        });
    }

    protected function tearDown(): void
    {
        Model::unsetConnectionResolver();
        Model::clearBootedModels();
        Container::setInstance(null);
        parent::tearDown();
    }

    public static function copyLocations(): array
    {
        return ['old saved description' => [false], 'old pending draft' => [true]];
    }

    #[DataProvider('copyLocations')]
    public function test_old_sibling_copy_is_checked_beyond_recent_history(bool $draft): void
    {
        $db = $this->database->getConnection();
        $body = 'A lightweight cream with a smooth texture that absorbs quickly into the skin and provides daily moisture for the face and hands.';
        $db->table('brands')->insert(['id' => 1, 'brand_name' => 'Shared Brand']);
        $db->table('categories')->insert(['id' => 1, 'name' => 'Moisturizers']);
        $db->table('products')->insert(['id' => 1, 'name' => 'Sibling', 'brand_id' => 1, 'description' => $draft ? null : $body, 'updated_at' => '2020-01-01']);
        $db->table('category_product')->insert(['product_id' => 1, 'category_id' => 1]);
        if ($draft) {
            $db->table('ai_drafts')->insert(['id' => 1, 'subject_type' => Product::class, 'subject_id' => 1, 'field' => 'description', 'content' => $body, 'status' => 'pending']);
        }
        for ($i = 2; $i <= 105; $i++) {
            $db->table('products')->insert(['id' => $i, 'name' => 'Unrelated '.$i, 'description' => 'Different.', 'updated_at' => '2026-01-01']);
            if ($draft) {
                $db->table('ai_drafts')->insert(['id' => $i, 'subject_type' => Product::class, 'subject_id' => $i, 'field' => 'description', 'content' => 'Different.', 'status' => 'pending']);
            }
        }
        $check = new DescriptionDuplicateCheck();
        $facts = ['Brand' => 'Shared Brand', 'Category' => 'Moisturizers'];
        $this->assertTrue($check->matches($body, 'New Variant', null, 'description', $facts));
        $this->assertFalse($check->matches($body, 'Sibling', 1, 'description', $facts));
    }
}
