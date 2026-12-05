<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Material;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(OrderService $service)
    {
        $user = auth()->user();

        if ($user->hasRole('client')) {
            return redirect()->route('portal.index');
        }

        $data = ['user' => $user];

        if ($user->hasAnyRole(['admin', 'sales_manager', 'accountant'])) {
            $data['stats'] = [
                'orders_today' => Order::whereDate('order_date', today())->count(),
                'active_orders' => Order::whereNotIn('stage', ['Delivered', 'Cancelled'])->count(),
                'pending_invoices' => (float) Invoice::where('status', '!=', 'Paid')->sum(DB::raw('total - amount_paid')),
                'month_revenue' => (float) Payment::whereYear('paid_at', now()->year)->whereMonth('paid_at', now()->month)->sum('amount'),
            ];

            $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
            $data['revenueLabels'] = $months->map(fn ($m) => $m->format('M Y'))->all();
            $data['revenueValues'] = $months->map(fn ($m) => (float) Payment::whereYear('paid_at', $m->year)->whereMonth('paid_at', $m->month)->sum('amount'))->all();
            $data['salesValues'] = $months->map(fn ($m) => (float) Order::where('stage', '!=', 'Cancelled')->whereYear('order_date', $m->year)->whereMonth('order_date', $m->month)->sum('total_amount'))->all();

            $counts = Order::select('stage', DB::raw('count(*) as c'))->groupBy('stage')->pluck('c', 'stage');
            $data['stageCounts'] = collect(Order::STAGES)->mapWithKeys(fn ($s) => [$s => (int) ($counts[$s] ?? 0)]);

            $data['lowStock'] = Material::whereColumn('stock_qty', '<=', 'reorder_level')->orderBy('name')->get();
            $data['workload'] = $service->workload();
            $data['recentOrders'] = Order::with('client')->latest()->take(6)->get();
            $data['lateOrders'] = Order::with('client')->whereNotIn('stage', ['Delivered', 'Cancelled'])
                ->whereDate('due_date', '<', today())->orderBy('due_date')->take(5)->get();
        }

        if ($user->hasAnyRole(['designer', 'craftsman'])) {
            $data['myOrders'] = Order::with('client')->visibleTo($user)
                ->whereNotIn('stage', ['Delivered', 'Cancelled'])->orderBy('due_date')->get();
        }

        return view('dashboard', $data);
    }
}
