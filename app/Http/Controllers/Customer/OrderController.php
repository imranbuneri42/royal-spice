<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function index(Request $request) {
        return view('customer.orders', ['orders' => $request->user()->orders()->withCount('items')->latest()->paginate(10)]);
    }

    public function show(Request $request, Order $order) {
        abort_if($order->user_id !== $request->user()->id, 403);
        $order->load('items', 'payment');
        return view('customer.order-show', compact('order'));
    }
}
