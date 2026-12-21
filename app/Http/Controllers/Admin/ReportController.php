<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, OrderItem};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller {
    public function index(Request $request) {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from']);
        $from = Carbon::parse($request->query('from', now()->subDays(29)))->startOfDay();
        $to = Carbon::parse($request->query('to', now()))->endOfDay();

        $orders = Order::where('status', 'completed')->whereBetween('created_at', [$from, $to])->get();
        $daily = $orders->groupBy(fn ($o) => $o->created_at->format('Y-m-d'))
            ->map(fn ($g) => ['orders' => $g->count(), 'revenue' => $g->sum('total')])->sortKeys();

        if ($request->query('export') === 'csv') {
            return response()->streamDownload(function () use ($daily) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['Date', 'Orders', 'Revenue (PKR)']);
                foreach ($daily as $d => $row) fputcsv($out, [$d, $row['orders'], $row['revenue']]);
                fclose($out);
            }, 'sales-report.csv', ['Content-Type' => 'text/csv']);
        }

        return view('admin.reports.index', [
            'from' => $from, 'to' => $to, 'daily' => $daily,
            'revenue' => $orders->sum('total'), 'count' => $orders->count(),
            'average' => $orders->count() ? $orders->sum('total') / $orders->count() : 0,
            'byMethod' => $orders->groupBy('payment_method')->map(fn ($g) => $g->sum('total')),
            'topFoods' => OrderItem::select('food_name', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(line_total) as revenue'))
                ->whereHas('order', fn ($q) => $q->where('status', 'completed')->whereBetween('created_at', [$from, $to]))
                ->groupBy('food_name')->orderByDesc('qty')->take(10)->get(),
        ]);
    }
}
