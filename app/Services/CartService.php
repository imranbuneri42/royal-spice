<?php
namespace App\Services;

use App\Models\{Cart, CartItem, Food, Setting, User};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService {
    public const MAX_QTY = 20;

    public function cart(bool $create = false): ?Cart {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            if (!$cart && $create) $cart = Cart::create(['user_id' => Auth::id()]);
        } else {
            $sid = session()->getId();
            $cart = Cart::whereNull('user_id')->where('session_id', $sid)->first();
            if (!$cart && $create) $cart = Cart::create(['session_id' => $sid]);
        }
        return $cart;
    }

    /** Sirf available foods wali items. */
    public function items(): Collection {
        $cart = $this->cart();
        if (!$cart) return collect();
        return $cart->items()->with('food')->get()->filter(fn ($i) => $i->food && $i->food->is_available)->values();
    }

    public function count(): int { return (int) $this->items()->sum('quantity'); }

    public function summary(): array {
        $items = $this->items();
        $subtotal = (float) $items->sum(fn ($i) => $i->food->final_price * $i->quantity);
        $percent = (float) Setting::get('tax_percent', config('restaurant.tax_percent'));
        $tax = round($subtotal * $percent / 100);
        return [
            'items' => $items, 'count' => (int) $items->sum('quantity'),
            'subtotal' => $subtotal, 'tax_percent' => $percent, 'tax' => $tax, 'total' => $subtotal + $tax,
        ];
    }

    public function add(Food $food, int $qty = 1): void {
        $cart = $this->cart(true);
        $item = $cart->items()->where('food_id', $food->id)->first();
        if ($item) $item->update(['quantity' => min(self::MAX_QTY, $item->quantity + $qty)]);
        else $cart->items()->create(['food_id' => $food->id, 'quantity' => min(self::MAX_QTY, $qty)]);
    }

    public function itemOf(int $itemId): ?CartItem {
        $cart = $this->cart();
        return $cart ? $cart->items()->where('id', $itemId)->first() : null;
    }

    public function clear(): void {
        if ($cart = $this->cart()) $cart->items()->delete();
    }

    /** Login ke baad guest cart ko user cart mein merge karta hai. */
    public function mergeGuestCart(string $oldSessionId, User $user): void {
        $guest = Cart::whereNull('user_id')->where('session_id', $oldSessionId)->first();
        if (!$guest) return;
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        foreach ($guest->items as $gi) {
            $existing = $cart->items()->where('food_id', $gi->food_id)->first();
            if ($existing) $existing->update(['quantity' => min(self::MAX_QTY, $existing->quantity + $gi->quantity)]);
            else $gi->update(['cart_id' => $cart->id]);
        }
        $guest->delete();
    }
}
