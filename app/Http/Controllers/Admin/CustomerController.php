<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->query('q'));
        $customers = User::where('role', 'customer')->withCount('orders')->withSum('orders', 'total')
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.customers.index', compact('customers', 'q'));
    }

    public function show(User $customer) {
        abort_if($customer->role !== 'customer', 404);
        $orders = $customer->orders()->latest()->take(10)->get();
        $reservations = $customer->reservations()->latest()->take(10)->get();
        return view('admin.customers.show', compact('customer', 'orders', 'reservations'));
    }

    public function destroy(User $customer) {
        abort_if($customer->role !== 'customer', 404);
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted.');
    }
}
