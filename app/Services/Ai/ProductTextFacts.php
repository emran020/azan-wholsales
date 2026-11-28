<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Models\Product;

/** Shared factual context for inline and queued generation. Existing copy is not evidence. */
class ProductTextFacts
{
    public const SPECIFICATIONS_LIMIT = 8000;

    public function forProduct(Product $product): array
    {
        $product->loadMissing(['brand', 'unit', 'categories', 'generic', 'productForm', 'manufactureCountry']);
        $members = null;
        if ((int) $product->product_type === 3) {
            $product->loadMissing('comboProducts.product');
            $members = $product->comboProducts->map(fn ($item) => $item->product
                ? $item->product->name.' (quantity: '.$item->offer_quantity.')' : null)->filter()->implode('; ');
        } elseif ((int) $product->product_type === 2) {
            $product->loadMissing('groupProducts.product');
            $members = $product->groupProducts->pluck('product.name')->filter()->implode('; ');
        }
        return array_filter([
            'Name' => $product->name,
            // Search hints help identify a variant; they are not verified label claims.
            'Meta title' => $this->plainText($product->meta_title),
            'Meta description' => $this->plainText($product->meta_description),
            'SKU' => $product->sku,
            'Members' => $members,
            'Brand' => $product->brand?->brand_name,
            'Category' => $product->categories->pluck('name')->filter()->unique()->implode(', '),
            'Unit' => $product->unit?->name,
            // From here down: the physical and regulatory detail that
            // specifications and warning are allowed to restate, and nothing
            // beyond it. Anything null is simply absent from the prompt.
            'Packaging' => $product->packaging,
            'Pack size' => $product->pack_size,
            'Box size' => $product->box_size,
            'Strength' => $product->strength,
            'Weight' => $product->weight,
            'Dimensions' => $this->dimensions($product),
            'Dosage form' => $product->productForm?->name,
            'Generic' => $product->generic?->name,
            'Country of manufacture' => $product->manufactureCountry?->name,
            'Manufacturer part number' => $product->mfr_part_number,
            'Cold chain' => $product->cold_chain ? 'yes — keep refrigerated' : null,
            'Age restricted' => $product->age_restriction_enabled ? 'yes' : null,
            'Is medicine' => $product->generic_id || $product->product_form_id ? 'yes' : 'no',
            // Whatever an editor already recorded here is the best source of
            // ingredients and materials the catalogue has: no column holds
            // them, and a description is far richer when it can name them
            // instead of working from the product name alone.
            'Recorded specifications' => $this->plainText($product->specifications),
        ]);
    }

    public function plainText(?string $html): ?string
    {
        $text = preg_replace('/<\/(p|li|tr|h[1-6])>/i', '$0 ', $html ?? '');
        $text = trim(html_entity_decode(strip_tags($text ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
        return $text === '' ? null : mb_substr($text, 0, self::SPECIFICATIONS_LIMIT);
    }

    private function dimensions(Product $product): ?string
    {
        $parts = array_filter([$product->length, $product->width, $product->height]);
        return count($parts) === 3 ? implode(' x ', $parts) : null;
    }

    public function toPrompt(array $facts): string
    {
        return json_encode($facts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
