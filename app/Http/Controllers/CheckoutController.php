<?php
namespace App\Http\Controllers;

use App\Models\{Order, Payment};
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller {
    public function __construct(private CartService $cart) {}

    public function index() {
        $summary = $this->cart->summary();
        if ($summary['items']->isEmpty()) return redirect()->route('menu.index')->with('error', 'Your cart is empty.');
        return view('checkout.index', ['cart' => $summary, 'user' => Auth::user(), 'onlineEnabled' => (bool) config('restaurant.online_payment_enabled')]);
    }

    public function store(Request $request) {
        $summary = $this->cart->summary();
        if ($summary['items']->isEmpty()) return redirect()->route('menu.index')->with('error', 'Your cart is empty.');

        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'order_type' => 'required|in:delivery,pickup,dine_in',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string|max:500',
            'payment_method' => 'required|in:cod,cash_at_restaurant,online',
            'notes' => 'nullable|string|max:500',
        ], ['phone.regex' => 'Please enter a valid phone number.']);

        if ($data['payment_method'] === 'online' && !config('restaurant.online_payment_enabled')) {
            throw ValidationException::withMessages(['payment_method' => 'Online payment is not available yet. A payment gateway has not been configured.']);
        }
        if ($data['payment_method'] === 'cod' && $data['order_type'] !== 'delivery') {
            throw ValidationException::withMessages(['payment_method' => 'Cash on Delivery is only available for delivery orders.']);
        }
        if ($data['payment_method'] === 'cash_at_restaurant' && $data['order_type'] === 'delivery') {
            throw ValidationException::withMessages(['payment_method' => 'Cash at Restaurant is only available for pickup or dine-in orders.']);
        }

        $order = DB::transaction(function () use ($data, $summary) {
            $order = Order::create($data + [
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => Auth::id(),
                'status' => 'pending',
                'subtotal' => $summary['subtotal'], 'tax' => $summary['tax'], 'total' => $summary['total'],
            ]);
            foreach ($summary['items'] as $item) {
                $order->items()->create([
                    'food_id' => $item->food_id, 'food_name' => $item->food->name,
                    'price' => $item->food->final_price, 'quantity' => $item->quantity,
                    'line_total' => $item->food->final_price * $item->quantity,
                ]);
            }
            Payment::create(['order_id' => $order->id, 'amount' => $order->total, 'method' => $order->payment_method, 'status' => 'unpaid']);
            $this->cart->clear();
            return $order;
        });

        $request->session()->put('last_order_id', $order->id);
        return redirect()->route('checkout.success');
    }

    public function success(Request $request) {
        $order = Order::with('items')->find($request->session()->get('last_order_id'));
        if (!$order) return redirect()->route('home');
        return view('checkout.success', compact('order'));
    }
}
