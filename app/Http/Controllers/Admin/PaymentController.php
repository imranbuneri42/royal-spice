<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller {
    public function index(Request $request) {
        $status = $request->query('status');
        $payments = Payment::with('order')->when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(15)->withQueryString();
        return view('admin.payments.index', [
            'payments' => $payments, 'status' => $status,
            'paidTotal' => Payment::where('status', 'paid')->sum('amount'),
            'unpaidTotal' => Payment::where('status', 'unpaid')->sum('amount'),
        ]);
    }

    public function update(Request $request, Payment $payment) {
        $data = $request->validate(['status' => 'required|in:unpaid,paid,refunded']);
        $payment->update(['status' => $data['status'], 'paid_at' => $data['status'] === 'paid' ? now() : null]);
        return back()->with('success', 'Payment status updated.');
    }
}
