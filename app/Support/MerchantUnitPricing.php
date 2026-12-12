<?php

namespace App\Support;

use App\Models\Product;

/**
 * Derives Google Merchant unit_pricing_measure values from explicit product text.
 * Never invents weights or volumes that are not stated on the offer.
 */
class MerchantUnitPricing
{
    /**
     * @return array{measure: string, base: string}|null
     */
    public static function forProduct(Product $product): ?array
    {
        if (! self::requiresUnitPricing($product)) {
            return null;
        }

        $text = self::searchText($product);

        if ($kg = self::extractKilograms($text)) {
            return [
                'measure' => self::formatQuantity($kg).'kg',
                'base' => '1kg',
            ];
        }

        if ($cbm = self::extractCubicMeters($text)) {
            return [
                'measure' => self::formatQuantity($cbm).'cbm',
                'base' => '1cbm',
            ];
        }

        return null;
    }

    public static function requiresUnitPricing(Product $product): bool
    {
        $slug = $product->category?->slug;
        $fuelSlugs = [
            'peleti-din-lemn',
            'pellet-di-legno',
            'lemn-de-foc',
            'legna-da-ardere',
            'brichete-din-lemn',
            'bricchetti-di-legno',
        ];

        return in_array($slug, $fuelSlugs, true);
    }

    protected static function searchText(Product $product): string
    {
        return trim(implode("\n", array_filter([
            $product->name,
            $product->short_description,
            strip_tags((string) $product->description),
        ])));
    }

    protected static function extractKilograms(string $text): ?float
    {
        $normalized = self::normalizeNumberSeparators($text);

        // Explicit total in parentheses wins: "(960 kg)"
        if (preg_match('/\((\d+(?:\.\d+)?)\s*kg\)/iu', $normalized, $matches) === 1) {
            return (float) $matches[1];
        }

        // Bag / pack multiplication: "65×15 kg", "64 x 15 kg"
        if (preg_match('/\b(\d+)\s*[x×]\s*(\d+(?:\.\d+)?)\s*kg\b/iu', $normalized, $matches) === 1) {
            return (float) $matches[1] * (float) $matches[2];
        }

        // "65 saci de 15 kg" / "70 saci, 15 kg"
        if (preg_match('/\b(\d+)\s+saci(?:\s+de)?\s+(\d+(?:\.\d+)?)\s*kg\b/iu', $normalized, $matches) === 1) {
            return (float) $matches[1] * (float) $matches[2];
        }

        // Standalone pallet totals: "975 kg" (ignore typical bag sizes ≤ 20 kg)
        if (preg_match_all('/(?<![\d.])(\d+(?:\.\d+)?)\s*kg\b/iu', $normalized, $all) > 0) {
            foreach ($all[1] as $raw) {
                $value = (float) $raw;
                if ($value > 20) {
                    return $value;
                }
            }
        }

        return null;
    }

    protected static function extractCubicMeters(string $text): ?float
    {
        $normalized = self::normalizeNumberSeparators($text);

        if (preg_match('/\b(\d+(?:\.\d+)?)\s*(?:RM|SRM|stere|st[eè]re|metri\s+cubi|m[³3]|cbm)\b/iu', $normalized, $matches) === 1) {
            return (float) $matches[1];
        }

        return null;
    }

    protected static function normalizeNumberSeparators(string $text): string
    {
        // European thousands: 1.050 kg / 1,050 kg → 1050 kg
        $text = preg_replace('/(\d)[.,](\d{3})(?=\s*(?:kg|RM|cbm|m))/iu', '$1$2', $text) ?? $text;

        return $text;
    }

    protected static function formatQuantity(float $value): string
    {
        if (abs($value - round($value)) < 0.001) {
            return (string) (int) round($value);
        }

        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }
}
