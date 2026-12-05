<x-layout title="Payments">
    <div class="page-head"><div><h1>Payment transactions</h1><p>Every deposit, part-payment and final balance received.</p></div></div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Search</label><input name="q" value="{{ request('q') }}" placeholder="Receipt, reference, invoice or client"></div>
            <div><label>Method</label><select name="method"><option value="">All</option>
                @foreach($methods as $m)<option @selected(request('method') === $m)>{{ $m }}</option>@endforeach
            </select></div>
            <div><label>From</label><input type="date" name="from" value="{{ request('from') }}"></div>
            <div><label>To</label><input type="date" name="to" value="{{ request('to') }}"></div>
            <button class="btn">Filter</button>
            <a class="btn btn-ghost" href="{{ route('payments.index') }}">Reset</a>
        </form>
        <div class="table-wrap"><table>
            <thead><tr><th>Receipt</th><th>Client</th><th>Invoice</th><th>Method</th><th>Date</th><th class="right">Amount</th><th></th></tr></thead>
            <tbody>
            @forelse($payments as $p)
                <tr>
                    <td><strong>{{ $p->receipt_number }}</strong></td>
                    <td>{{ $p->invoice->order->client->company_name }}</td>
                    <td><a href="{{ route('invoices.show', $p->invoice) }}">{{ $p->invoice->invoice_number }}</a></td>
                    <td>{{ $p->method }}<div class="muted">{{ $p->reference }}</div></td>
                    <td>{{ $p->paid_at->format('d M Y') }}</td>
                    <td class="right nowrap">@ugx($p->amount)</td>
                    <td class="actions"><a class="btn btn-sm btn-ghost" href="{{ route('payments.receipt', $p) }}">Receipt</a></td>
                </tr>
            @empty <tr><td colspan="7" class="muted">No payments found.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $payments->links() }}
    </div>
</x-layout>
