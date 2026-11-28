<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Data\Ai\AiResult;

/** A reviewable catalogue summary when research or writing cannot supply usable copy. */
class ProductDescriptionFallback
{
    public const WARNING = 'Insufficient verified sources were found. This best-effort description uses the product title, brand, category and available catalogue/meta information and may be inaccurate. Please review carefully against the product label before accepting.';

    public function research(AiResult $result): AiResult
    {
        return AiResult::success('', [
            'sources' => [],
            'matched_product' => null,
            'full_ingredients' => null,
            'no_exact_match' => true,
            'best_effort' => true,
            'warning' => self::WARNING,
        ], $result->usage, $result->model, $result->stopReason, $result->latencyMs);
    }

    public function description(AiResult $result, array $facts, bool $fullDescription): AiResult
    {
        $plain = static fn ($value): string => trim(preg_replace('/\s+/u', ' ', strip_tags((string) $value)) ?? '');
        $name = $plain($facts['Name'] ?? '') ?: 'Product';
        $sentences = [$name.'.'];
        foreach (['Brand' => 'Brand', 'Category' => 'Category', 'Pack size' => 'Pack size',
            'Packaging' => 'Packaging', 'Strength' => 'Strength', 'Dosage form' => 'Dosage form',
            'Colour' => 'Colour', 'Size' => 'Size', 'Members' => 'Included products'] as $key => $label) {
            $value = $plain($facts[$key] ?? '');
            if ($value !== '') {
                $sentences[] = $label.': '.$value.'.';
            }
        }
        $text = implode(' ', $sentences);
        if ($fullDescription) {
            $text = '<h3>Product Overview</h3><p>'.htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</p>';
            if (!empty($facts['Full ingredient list'])) {
                $text .= '<h3>Ingredients</h3><p>'.htmlspecialchars($facts['Full ingredient list'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</p>';
            }
        }

        return AiResult::success($text, $result->structured, $result->usage, $result->model, $result->stopReason, $result->latencyMs);
    }
}
