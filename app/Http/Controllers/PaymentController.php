<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('invoice.order.client', 'recorder')
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('receipt_number', 'like', "%$t%")
                ->orWhere('reference', 'like', "%$t%")
                ->orWhereHas('invoice', fn ($i) => $i->where('invoice_number', 'like', "%$t%"))
                ->orWhereHas('invoice.order.client', fn ($c) => $c->where('company_name', 'like', "%$t%"))))
            ->when($request->method, fn ($q, $m) => $q->where('method', $m))
            ->when($request->from, fn ($q, $d) => $q->whereDate('paid_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('paid_at', '<=', $d))
            ->latest('paid_at')->latest('id')->paginate(10)->withQueryString();

        return view('payments.index', ['payments' => $payments, 'methods' => Payment::METHODS]);
    }

    /** Record a deposit, part-payment or the final balance against an invoice. */
    public function store(Request $request, Invoice $invoice)
    {
        $balance = $invoice->balance;
        if ($balance <= 0) {
            return back()->with('error', 'This invoice is already fully paid.');
        }

        $data = $request->validate([
            'amount' => "required|numeric|min:1|max:$balance",
            'method' => ['required', Rule::in(Payment::METHODS)],
            'reference' => 'nullable|string|max:80',
            'paid_at' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($invoice, $data, $request) {
            $seq = $invoice->payments()->count() + 1;
            $invoice->payments()->create($data + [
                'receipt_number' => 'RCT-' . now()->format('Ymd') . '-' . $invoice->id . '-' . $seq,
                'recorded_by' => $request->user()->id,
            ]);
            $invoice->recalculate();
        });

        return back()->with('success', 'Payment recorded.');
    }

    public function receipt(Request $request, Payment $payment)
    {
        abort_unless($payment->invoice->order->isVisibleTo($request->user()), 403);
        $payment->load('invoice.order.client', 'recorder');

        return Pdf::loadView('payments.receipt', compact('payment'))->download($payment->receipt_number . '.pdf');
    }
}
