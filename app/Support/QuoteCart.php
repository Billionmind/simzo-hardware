<?php

namespace App\Support;

class QuoteCart
{
    private const SESSION_KEY = 'quote_items';

    public static function contents(): array
    {
        $raw = session()->get(self::SESSION_KEY, []);

        if (! is_array($raw)) {
            return [];
        }

        if (array_is_list($raw)) {
            $normalized = [];

            foreach ($raw as $productId) {
                $productId = (int) $productId;

                if ($productId > 0) {
                    $normalized[$productId] = ($normalized[$productId] ?? 0) + 1;
                }
            }

            return $normalized;
        }

        $normalized = [];

        foreach ($raw as $productId => $quantity) {
            $productId = (int) $productId;
            $quantity = max(0, (int) $quantity);

            if ($productId > 0 && $quantity > 0) {
                $normalized[$productId] = $quantity;
            }
        }

        return $normalized;
    }

    public static function add(int $productId, int $quantity = 1): array
    {
        $cart = self::contents();
        $cart[$productId] = ($cart[$productId] ?? 0) + max(1, $quantity);
        self::store($cart);

        return $cart;
    }

    public static function update(int $productId, int $quantity): array
    {
        $cart = self::contents();

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }

        self::store($cart);

        return $cart;
    }

    public static function remove(int $productId): array
    {
        $cart = self::contents();
        unset($cart[$productId]);
        self::store($cart);

        return $cart;
    }

    public static function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function productIds(): array
    {
        return array_map('intval', array_keys(self::contents()));
    }

    public static function totalQuantity(): int
    {
        return array_sum(self::contents());
    }

    private static function store(array $cart): void
    {
        session()->put(self::SESSION_KEY, $cart);
    }
}
