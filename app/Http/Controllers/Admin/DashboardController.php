<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, OrderItem, Reservation, User};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'revenue' => (float) Order::where('status', 'completed')->sum('total'),
            'orders' => Order::count(),
            'customers' => User::where('role', 'customer')->count(),
            'reservations' => Reservation::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];

        $start = now()->startOfMonth()->subMonths(11);
        $byMonth = Order::where('status', 'completed')->where('created_at', '>=', $start)->get(['total', 'created_at'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'))->map(fn ($g) => $g->sum('total'));
        $labels = []; $values = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $start->copy()->addMonths($i);
            $labels[] = $m->format('M Y');
            $values[] = (float) ($byMonth[$m->format('Y-m')] ?? 0);
        }

        return view('admin.dashboard', [
            'stats' => $stats, 'labels' => $labels, 'values' => $values,
            'recentOrders' => Order::latest()->take(6)->get(),
            'recentCustomers' => User::where('role', 'customer')->latest()->take(6)->get(),
            'popularFoods' => OrderItem::select('food_name', DB::raw('SUM(quantity) as qty'))->groupBy('food_name')->orderByDesc('qty')->take(5)->get(),
        ]);
    }
}
