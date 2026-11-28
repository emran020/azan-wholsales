<?php

namespace Tests\Unit;

use App\Http\Controllers\BrandController;
use App\Repositories\BrandRepository;
use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use PHPUnit\Framework\TestCase;

class BrandFeatureTest extends TestCase
{
    private Manager $db;
    private BrandController $controller;

    protected function setUp(): void
    {
        parent::setUp();
        $container = new Container;
        Container::setInstance($container);
        $translator = new \Illuminate\Translation\Translator(new \Illuminate\Translation\ArrayLoader, 'en');
        $container->instance(\Illuminate\Contracts\Validation\Factory::class,
            new \Illuminate\Validation\Factory($translator, $container));
        $redirect = \Mockery::mock(\Illuminate\Routing\Redirector::class);
        $response = \Mockery::mock(\Illuminate\Http\RedirectResponse::class);
        $redirect->shouldReceive('route')->with('admin.brands.index')->andReturn($response);
        $response->shouldReceive('with')->andReturnSelf();
        $container->instance('redirect', $redirect);
        $container->instance('request', Request::create('/'));
        $this->db = new Manager($container);
        $this->db->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db->setAsGlobal();
        $this->db->bootEloquent();
        $container->instance('db', $this->db->getDatabaseManager());
        $container->instance('db.schema', $this->db->schema());
        Facade::setFacadeApplication($container);
        $this->db->schema()->create('brands', function ($t) {
            $t->increments('id'); $t->string('brand_name'); $t->string('slug');
            $t->json('feature_for')->nullable();
            $t->integer('showing_order_sa')->nullable();
            $t->integer('showing_order_eur')->nullable();
            $t->timestamps(); $t->softDeletes();
            $t->integer('status'); $t->integer('status_2');
            foreach (['code', 'logo', 'banner', 'banner_app', 'eu_banner', 'eu_banner_app', 'logo_description', 'meta_title', 'meta_keyword', 'meta_description'] as $column) {
                $t->string($column)->nullable();
            }
        });
        $this->controller = new BrandController(new BrandRepository);
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);
        Container::setInstance(null);
        \Mockery::close();
        parent::tearDown();
    }

    private function form(array $data = []): Request
    {
        return Request::create('/admin/settings/brands', 'POST', array_merge([
            'brand_name' => 'Test', 'slug' => 'test', 'meta_title' => 'Test', 'meta_keyword' => 'test',
        ], $data));
    }

    public function test_create_normalizes_multiple_selections_to_numeric_json(): void
    {
        $this->controller->store($this->form(['feature_for' => ['1', '2', '3']]));
        $this->assertSame('[1,2,3]', $this->db->table('brands')->value('feature_for'));
    }

    public function test_create_without_selection_saves_sql_null(): void
    {
        $this->controller->store($this->form());
        $this->assertNull($this->db->table('brands')->value('feature_for'));
    }

    public function test_edit_can_replace_and_clear_selections(): void
    {
        $this->controller->store($this->form(['feature_for' => ['1', '2']]));
        $this->controller->update($this->form(['feature_for' => ['3']]), 1);
        $this->assertSame('[3]', $this->db->table('brands')->value('feature_for'));
        $this->controller->update($this->form(), 1);
        $this->assertNull($this->db->table('brands')->value('feature_for'));
    }

    public function test_invalid_feature_selection_is_rejected_before_insert(): void
    {
        try {
            $this->controller->store($this->form(['feature_for' => ['4']]));
            $this->fail('Invalid site should be rejected');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $this->assertArrayHasKey('feature_for.0', $exception->errors());
            $this->assertSame(0, $this->db->table('brands')->count());
        }
    }

    public function test_migration_preserves_existing_brands_as_null_and_rolls_back(): void
    {
        $this->controller->store($this->form());
        $this->db->schema()->table('brands', fn ($t) => $t->dropColumn('feature_for'));
        $migration = require __DIR__.'/../../database/migrations/2026_11_10_000001_add_feature_for_to_brands_table.php';
        $migration->up();
        $this->assertNull($this->db->table('brands')->value('feature_for'));
        $migration->down();
        $this->assertFalse($this->db->schema()->hasColumn('brands', 'feature_for'));
    }

    public function test_showing_orders_migration_and_rollback(): void
    {
        $this->db->schema()->table('brands', function ($t) {
            $t->dropColumn(['showing_order_sa', 'showing_order_eur']);
        });
        $migration = require __DIR__.'/../../database/migrations/2026_11_11_000001_add_showing_orders_to_brands_table.php';
        $migration->up();
        $this->assertTrue($this->db->schema()->hasColumn('brands', 'showing_order_sa'));
        $this->assertTrue($this->db->schema()->hasColumn('brands', 'showing_order_eur'));
        $migration->down();
        $this->assertFalse($this->db->schema()->hasColumn('brands', 'showing_order_sa'));
        $this->assertFalse($this->db->schema()->hasColumn('brands', 'showing_order_eur'));
    }

    public function test_banner_columns_migration_and_rollback(): void
    {
        $this->db->schema()->table('brands', function ($t) {
            $t->dropColumn(['banner_app', 'eu_banner', 'eu_banner_app']);
        });
        $migration = require __DIR__.'/../../database/migrations/2026_11_18_000001_add_banner_columns_to_brands_table.php';
        $migration->up();
        $this->assertTrue($this->db->schema()->hasColumn('brands', 'banner_app'));
        $this->assertTrue($this->db->schema()->hasColumn('brands', 'eu_banner'));
        $this->assertTrue($this->db->schema()->hasColumn('brands', 'eu_banner_app'));
        $migration->down();
        $this->assertFalse($this->db->schema()->hasColumn('brands', 'banner_app'));
        $this->assertFalse($this->db->schema()->hasColumn('brands', 'eu_banner'));
        $this->assertFalse($this->db->schema()->hasColumn('brands', 'eu_banner_app'));
    }

    public function test_create_and_update_with_showing_orders(): void
    {
        $this->controller->store($this->form([
            'feature_for' => ['1', '2'],
            'showing_order_sa' => '5',
            'showing_order_eur' => '10',
        ]));
        $row = $this->db->table('brands')->first();
        $this->assertSame(5, $row->showing_order_sa);
        $this->assertSame(10, $row->showing_order_eur);

        $this->controller->update($this->form([
            'feature_for' => ['1'],
            'showing_order_sa' => '1',
            'showing_order_eur' => null,
        ]), 1);
        $updated = $this->db->table('brands')->first();
        $this->assertSame(1, $updated->showing_order_sa);
        $this->assertNull($updated->showing_order_eur);
    }

    public function test_meta_fields_are_nullable_on_store_and_update(): void
    {
        $request = Request::create('/admin/settings/brands', 'POST', [
            'brand_name' => 'Brand Without Meta',
            'slug' => 'brand-without-meta',
            'meta_title' => '',
            'meta_keyword' => null,
            'meta_description' => '',
        ]);
        $this->controller->store($request);
        $row = $this->db->table('brands')->where('slug', 'brand-without-meta')->first();
        $this->assertNull($row->meta_title);
        $this->assertNull($row->meta_keyword);
        $this->assertNull($row->meta_description);

        $updateRequest = Request::create('/admin/settings/brands/1', 'POST', [
            'brand_name' => 'Brand Without Meta Updated',
            'slug' => 'brand-without-meta',
            'meta_title' => null,
            'meta_keyword' => '',
            'meta_description' => null,
        ]);
        $this->controller->update($updateRequest, $row->id);
        $updated = $this->db->table('brands')->where('slug', 'brand-without-meta')->first();
        $this->assertNull($updated->meta_title);
        $this->assertNull($updated->meta_keyword);
        $this->assertNull($updated->meta_description);
    }
}
