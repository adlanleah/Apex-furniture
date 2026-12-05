<x-layout :title="'Invoice ' . $invoice->invoice_number">
    <div class="page-head">
        <div>
            <h1>{{ $invoice->invoice_number }} <span class="badge pay-{{ strtolower($invoice->isOverdue() ? 'overdue' : $invoice->status) }}">{{ $invoice->isOverdue() ? 'Overdue' : $invoice->status }}</span></h1>
            <p>{{ $invoice->order->client->company_name }} · order <a href="{{ route('orders.show', $invoice->order) }}">{{ $invoice->order->order_number }}</a></p>
        </div>
        <a class="btn btn-teal" href="{{ route('invoices.pdf', $invoice) }}"><x-icon name="download" /> Download PDF</a>
    </div>

    <div class="grid g4" style="margin-bottom:22px">
        <div class="stat s-violet"><div class="l">Invoice total</div><div class="n">@ugx($invoice->total)</div></div>
        <div class="stat s-teal"><div class="l">Paid so far</div><div class="n">@ugx($invoice->amount_paid)</div></div>
        <div class="stat s-coral"><div class="l">Balance</div><div class="n">@ugx($invoice->balance)</div></div>
        <div class="stat s-amber"><div class="l">Due date</div><div class="n" style="font-size:22px">{{ $invoice->due_date->format('d M Y') }}</div></div>
    </div>

    <div class="grid g2">
        <div class="card">
            <h3><x-icon name="payment" /> Payment history</h3>
            <div class="table-wrap"><table>
                <thead><tr><th>Receipt</th><th>Date</th><th>Method</th><th class="right">Amount</th><th></th></tr></thead>
                <tbody>
                @forelse($invoice->payments as $p)
                    <tr><td><strong>{{ $p->receipt_number }}</strong><div class="muted">{{ $p->notes }}</div></td><td>{{ $p->paid_at->format('d M Y') }}</td>
                        <td>{{ $p->method }}<div class="muted">{{ $p->reference }}</div></td><td class="right">@ugx($p->amount)</td>
                        <td><a class="btn btn-sm btn-ghost" href="{{ route('payments.receipt', $p) }}">Receipt</a></td></tr>
                @empty <tr><td colspan="5" class="muted">No payments recorded yet.</td></tr> @endforelse
                </tbody>
            </table></div>
        </div>

        <div class="card">
            <h3><x-icon name="plus" /> Record payment</h3>
            @can('record payments')
                @if($invoice->balance > 0)
                    <form method="POST" action="{{ route('payments.store', $invoice) }}">
                        @csrf
                        <div class="form-grid">
                            <div class="field"><label>Amount (UGX) <small class="muted">max @ugx($invoice->balance)</small></label>
                                <input type="number" name="amount" min="1" max="{{ $invoice->balance }}" step="1" value="{{ old('amount') }}" required></div>
                            <div class="field"><label>Method</label>
                                <select name="method">@foreach(\App\Models\Payment::METHODS as $m)<option @selected(old('method') === $m)>{{ $m }}</option>@endforeach</select></div>
                            <div class="field"><label>Payment date</label><input type="date" name="paid_at" value="{{ old('paid_at', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required></div>
                            <div class="field"><label>Reference / Txn ID</label><input name="reference" value="{{ old('reference') }}"></div>
                        </div>
                        <div class="field"><label>Note</label><input name="notes" value="{{ old('notes') }}" placeholder="e.g. 50% deposit, final balance"></div>
                        <button class="btn btn-amber">Record payment</button>
                    </form>
                @else
                    <p class="ok-text"><x-icon name="success" /> This invoice is fully paid.</p>
                @endif
            @endcan
        </div>
    </div>
</x-layout>
