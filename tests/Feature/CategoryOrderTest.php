<?php

namespace Tests\Feature;

use App\Http\Controllers\CategoryController;
use App\Models\Category;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CategoryOrderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'category_test',
            'database.connections.category_test' => [
                'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
            ],
            'activitylog.enabled' => false,
        ]);
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            foreach (['web_id', 'parent_id', 'top_menu', 'top_menu_2', 'special', 'home_view', 'home_view_2', 'status', 'status_2', 'showing_order', 'showing_order_2'] as $field) {
                $table->integer($field)->nullable();
            }
            foreach (['code', 'name', 'slug', 'cover_photo_description', 'banner_photo_description', 'meta_title', 'meta_keyword', 'meta_description'] as $field) {
                $table->string($field)->nullable();
            }
            $table->timestamps();
            $table->softDeletes();
        });
    }

    private function payload(array $values = []): array
    {
        return array_merge([
            'web_id' => 1, 'name' => 'Health', 'slug' => 'health',
            'top_menu' => 1, 'top_menu_2' => 0, 'special_category' => 0,
            'home_view_category' => 1, 'home_view_category_2' => 0,
        ], $values);
    }

    public function test_create_and_edit_save_independent_website_orders_including_zero(): void
    {
        $controller = new CategoryController();
        $controller->store(Request::create('/', 'POST', $this->payload(['showing_order' => 7, 'showing_order_2' => 3])));
        $category = Category::firstOrFail();
        $this->assertEquals(7, $category->showing_order);
        $this->assertEquals(3, $category->showing_order_2);

        $controller->update(Request::create('/', 'POST', $this->payload(['showing_order' => 0, 'showing_order_2' => 8])), $category->id);
        $this->assertEquals(0, $category->fresh()->showing_order);
        $this->assertEquals(8, $category->fresh()->showing_order_2);
    }

    public function test_edit_without_order_inputs_preserves_existing_values(): void
    {
        $category = Category::create(['name' => 'Health', 'slug' => 'health', 'showing_order' => 4, 'showing_order_2' => 9]);
        (new CategoryController())->update(Request::create('/', 'POST', $this->payload()), $category->id);
        $this->assertEquals(4, $category->fresh()->showing_order);
        $this->assertEquals(9, $category->fresh()->showing_order_2);
    }

    public function test_invalid_orders_are_rejected(): void
    {
        $this->expectException(ValidationException::class);
        (new CategoryController())->store(Request::create('/', 'POST', $this->payload(['showing_order' => -1])));
    }
}
