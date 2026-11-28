<?php

declare(strict_types=1);

namespace App\Services\Ai;

/**
 * Decides whether a short product fact is present in cited text or a source page.
 *
 * Providers rarely return a fact and its citation as the same byte-for-byte
 * sentence: a support segment can cover part of a sentence, and a page can use
 * different punctuation or casing. Requiring exact containment throws away
 * evidence that is genuinely there, while accepting any shared word lets an
 * invented tail ("..., retinol") ride along with a verified head. Matching
 * therefore requires whole-text containment, every number in the fact, and
 * near-complete coverage of the fact's meaningful words.
 */
final class FactEvidence
{
    /** Words that carry no evidentiary weight of their own. */
    private const STOPWORDS = [
        'a', 'an', 'and', 'are', 'as', 'at', 'be', 'been', 'being', 'but', 'by', 'for',
        'from', 'had', 'has', 'have', 'if', 'in', 'into', 'is', 'it', 'its', 'of', 'on',
        'or', 'such', 'than', 'that', 'the', 'their', 'then', 'there', 'these', 'this',
        'those', 'to', 'was', 'were', 'which', 'while', 'with', 'within', 'without',
    ];

    /** Short tokens that still carry meaning (measures). */
    private const UNITS = ['ml', 'mg', 'kg', 'oz', 'spf', 'ph'];

    public static function supports(string $fact, string $evidence): bool
    {
        $fact = self::normalize($fact);
        $evidence = self::normalize($evidence);

        if ($fact === '' || $evidence === '') {
            return false;
        }

        if (str_contains($evidence, $fact)) {
            return true;
        }

        // A different number or percentage is a different claim, not a paraphrase.
        if (!self::numbersAppear($fact, $evidence)) {
            return false;
        }

        $factTokens = self::significantTokens($fact);
        $total = count($factTokens);

        // One meaningful word is not enough to prove a paraphrase.
        if ($total < 2) {
            return false;
        }

        $evidenceTokens = array_fill_keys(self::significantTokens($evidence), true);
        $matched = count(array_filter($factTokens, fn (string $token): bool => isset($evidenceTokens[$token])));

        // Four out of five meaningful words, not merely a shared subject.
        return $matched >= 2 && ($matched * 10) >= ($total * 8);
    }

    public static function normalize(string $text): string
    {
        $text = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $text) ?? $text;
        // Table cells and list items are common in ingredient panels; keep their
        // text but separate adjacent cells so "水" and "ベース成分" stay distinct.
        $text = preg_replace('/<\/(?:p|li|div|tr|td|th|h[1-6])\s*>|<br\s*\/?>/i', ' ', $text) ?? $text;
        // Inline links may split names; strip tags without inserting words.
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Japanese labels often mix full-width letters/digits with ASCII ones.
        $text = mb_convert_kana($text, 'an', 'UTF-8');

        return trim(preg_replace('/[^\pL\pN]+/u', ' ', mb_strtolower($text)) ?? '');
    }

    /** @return list<string> */
    private static function significantTokens(string $normalized): array
    {
        $tokens = preg_split('/\s+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = array_filter($tokens, static function (string $token): bool {
            if (in_array($token, self::STOPWORDS, true)) {
                return false;
            }

            return mb_strlen($token) >= 3 || is_numeric($token) || in_array($token, self::UNITS, true);
        });

        return array_values(array_unique($tokens));
    }

    private static function numbersAppear(string $fact, string $evidence): bool
    {
        preg_match_all('/\d+(?:[.,]\d+)?/u', $fact, $matches);

        foreach (array_unique($matches[0] ?? []) as $number) {
            if (! str_contains($evidence, $number)) {
                return false;
            }
        }

        return true;
    }
}
