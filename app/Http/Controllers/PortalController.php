<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;

/** Client self-service portal: everything is scoped to the logged-in client's own records. */
class PortalController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('invoice')->visibleTo($request->user())
            ->when($request->q, fn ($q, $t) => $q->where('order_number', 'like', "%$t%"))
            ->when($request->stage, fn ($q, $s) => $q->where('stage', $s))
            ->latest('order_date')->paginate(8)->withQueryString();

        return view('portal.index', ['orders' => $orders, 'stages' => Order::STAGES]);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->isVisibleTo($request->user()), 403);
        $order->load(['items.product', 'revisions', 'invoice.payments', 'logs.user', 'craftsman']);

        return view('portal.show', compact('order'));
    }

    public function invoices(Request $request)
    {
        $invoices = Invoice::with('order', 'payments')
            ->whereHas('order', fn ($o) => $o->visibleTo($request->user()))
            ->latest('issue_date')->paginate(8);

        return view('portal.invoices', compact('invoices'));
    }
}
