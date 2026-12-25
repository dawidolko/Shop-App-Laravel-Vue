<?php

namespace App\Support;

/** The ways of delivery from config/shop.php and what each costs for a basket. */
class Delivery
{
    public const USUAL = 'courier';

    /** Every way with its key, for the pages. */
    public static function all(): array
    {
        return collect(config('shop.delivery'))->map(fn (array $way, string $key) => ['key' => $key, ...$way])->values()->all();
    }

    public static function name(?string $key): ?string
    {
        return config("shop.delivery.$key.name");
    }

    public static function price(string $key, float $products): float
    {
        $way = config("shop.delivery.$key");

        return $products >= $way['free_from'] ? 0.0 : (float) $way['price'];
    }
}
