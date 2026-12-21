<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function index(Request $request) {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));
        $orders = Order::withCount('items')
            ->when($status && in_array($status, Order::STATUSES), fn ($x) => $x->where('status', $status))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('order_number', 'like', "%$q%")->orWhere('customer_name', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders', 'status', 'q'));
    }

    public function show(Order $order) {
        $order->load('items', 'payment', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order) {
        $data = $request->validate(['status' => 'required|in:' . implode(',', Order::STATUSES)]);
        $order->update(['status' => $data['status']]);

        // Cash orders complete hone par payment automatically "paid" ho jati hai.
        if ($data['status'] === 'completed' && $order->payment && $order->payment_method !== 'online') {
            $order->payment->update(['status' => 'paid', 'paid_at' => now()]);
        }
        return back()->with('success', "Order {$order->order_number} is now " . $order->status_label . '.');
    }
}
