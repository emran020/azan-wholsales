<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;

class PackLabelTest extends TestCase
{
    public function test_editor_label_is_returned_as_is(): void
    {
        $this->assertSame('Custom blister pack', $this->product('Custom blister pack')->pack_label);
    }

    public function test_empty_label_falls_back_to_the_generated_label(): void
    {
        $this->assertSame('Strip of 10 Tablet', $this->product(null)->pack_label);
    }

    public function test_whitespace_only_label_falls_back_to_the_generated_label(): void
    {
        $this->assertSame('Strip of 10 Tablet', $this->product('   ')->pack_label);
    }

    private function product(?string $label): Product
    {
        $attributes = ['pack_size' => 10];
        if ($label !== null) {
            $attributes['pack_label'] = $label;
        }

        $product = new Product();
        $product->setRawAttributes($attributes);
        $product->setRelation('unit', (object) ['name' => 'Strip']);
        $product->setRelation('productForm', (object) ['name' => 'Tablet']);

        return $product;
    }
}
