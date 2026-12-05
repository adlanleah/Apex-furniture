<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with('order.client')
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('invoice_number', 'like', "%$t%")
                ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%$t%"))
                ->orWhereHas('order.client', fn ($c) => $c->where('company_name', 'like', "%$t%"))))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('issue_date')->latest('id')->paginate(10)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function store(Request $request, Order $order)
    {
        if ($order->invoice()->exists()) {
            return back()->with('error', 'This order already has an invoice.');
        }
        $data = $request->validate(['due_date' => 'required|date|after_or_equal:today']);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad((string) ($order->id), 3, '0', STR_PAD_LEFT),
            'order_id' => $order->id,
            'issue_date' => today(),
            'due_date' => $data['due_date'],
            'total' => $order->total_amount,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice generated.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['order.client', 'order.items.product', 'payments.recorder']);

        return view('invoices.show', compact('invoice'));
    }

    /** Staff with invoice access, or the owning client, may download the PDF. */
    public function pdf(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->order->isVisibleTo($request->user()), 403);
        $invoice->load(['order.client', 'order.items.product', 'payments']);

        return Pdf::loadView('invoices.pdf', compact('invoice'))->download($invoice->invoice_number . '.pdf');
    }
}
