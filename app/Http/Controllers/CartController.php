<?php
namespace App\Http\Controllers;

use App\Models\Food;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller {
    public function __construct(private CartService $cart) {}

    public function index() {
        return view('cart.index', ['cart' => $this->cart->summary()]);
    }

    public function add(Request $request, Food $food) {
        $data = $request->validate(['quantity' => 'nullable|integer|min:1|max:' . CartService::MAX_QTY]);

        if (!$food->is_available) {
            $msg = $food->name . ' is currently unavailable.';
            return $request->expectsJson() ? response()->json(['message' => $msg], 422) : back()->with('error', $msg);
        }
        $this->cart->add($food, (int) ($data['quantity'] ?? 1));
        $msg = $food->name . ' added to your cart.';

        return $request->expectsJson()
            ? response()->json(['message' => $msg, 'count' => $this->cart->count()])
            : back()->with('success', $msg);
    }

    public function update(Request $request, int $item) {
        $data = $request->validate(['quantity' => 'required|integer|min:1|max:' . CartService::MAX_QTY]);
        $row = $this->cart->itemOf($item);
        abort_if(!$row, 404);
        $row->update(['quantity' => $data['quantity']]);
        return back();
    }

    public function remove(int $item) {
        $row = $this->cart->itemOf($item);
        abort_if(!$row, 404);
        $row->delete();
        return back()->with('success', 'Item removed from cart.');
    }
}
