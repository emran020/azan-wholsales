<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Models\Ai\AiDraft;
use App\Models\Product;

class DescriptionDuplicateCheck
{
    /** Check recent copy plus all siblings, even when their copy was saved long ago. */
    public function matches(string $text, string $name, ?int $productId, string $field, array $facts = []): bool
    {
        if (!in_array($field, ['description', 'short_description'], true)) {
            return false;
        }
        $policy = new ProductDescriptionPolicy();
        $siblings = Product::query()->select('products.id');
        $hasSiblings = !empty($facts['Brand']) || !empty($facts['Category']);
        if (!empty($facts['Brand'])) {
            $siblings->whereHas('brand', fn ($q) => $q->where('brand_name', $facts['Brand']));
        }
        if (!empty($facts['Category'])) {
            $categories = array_map('trim', explode(',', $facts['Category']));
            $siblings->whereHas('categories', fn ($q) => $q->whereIn('name', $categories));
        }
        $recent = Product::query()->whereNotNull($field)->latest('updated_at')->limit(100)->pluck('id');
        $products = Product::query()->select(['id', 'name', $field])
            ->when($productId, fn ($q) => $q->where('id', '!=', $productId))
            ->whereNotNull($field)
            ->where(fn ($q) => $q->whereIn('id', $recent)
                ->when($hasSiblings, fn ($q) => $q->orWhereIn('id', clone $siblings)))
            ->cursor();
        foreach ($products as $product) {
            if ($policy->isDuplicate($text, $name, (string) $product->$field, (string) $product->name, 0.6)) {
                return true;
            }
        }
        $recentDrafts = AiDraft::query()->where('subject_type', Product::class)
            ->where('field', $field)->whereIn('status', ['pending', 'approved'])->latest('id')->limit(100)->pluck('id');
        $drafts = AiDraft::query()->with('subject')->where('subject_type', Product::class)
            ->where('field', $field)->whereIn('status', ['pending', 'approved'])
            ->when($productId, fn ($q) => $q->where('subject_id', '!=', $productId))
            ->where(fn ($q) => $q->whereIn('id', $recentDrafts)
                ->when($hasSiblings, fn ($q) => $q->orWhereIn('subject_id', clone $siblings)));
        foreach ($drafts->lazyById(100) as $draft) {
            if ($policy->isDuplicate($text, $name, (string) $draft->content, (string) ($draft->subject?->name ?? ''), 0.6)) {
                return true;
            }
        }
        return false;
    }
}
