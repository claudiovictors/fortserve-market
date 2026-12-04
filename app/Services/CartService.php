<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'fortserve_cart';

    public function raw(): array
    {
        $cart = Session::get(self::SESSION_KEY, []);

        return is_array($cart) ? $cart : [];
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $quantity = max(1, $quantity);
        $cart = $this->raw();
        $current = (int) ($cart[$product->id] ?? 0);
        $cart[$product->id] = min($product->stock, $current + $quantity);

        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = $this->raw();

        if (! isset($cart[$productId])) {
            return;
        }

        $product = Product::find($productId);

        if (! $product) {
            unset($cart[$productId]);
            Session::put(self::SESSION_KEY, $cart);

            return;
        }

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min($product->stock, max(1, $quantity));
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: float}>
     */
    public function items(): Collection
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return collect();
        }

        $products = Product::with(['store', 'images'])
            ->active()
            ->whereIn('id', array_keys($cart))
            ->get();

        return $products->map(function (Product $product) use ($cart) {
            $quantity = max(1, (int) $cart[$product->id]);

            return [
                'product' => $product,
                'quantity' => $quantity,
                'line_total' => (float) $product->price * $quantity,
            ];
        })->values();
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('line_total');
    }

    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }
}
