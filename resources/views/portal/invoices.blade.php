<x-layout title="Invoices & Receipts">
    <div class="page-head"><div><h1>Invoices &amp; receipts</h1><p>Your billing history with Apex.</p></div></div>
    <div class="card">
        <div class="table-wrap"><table>
            <thead><tr><th>Invoice</th><th>Order</th><th>Due</th><th class="right">Total</th><th class="right">Balance</th><th>Status</th><th>Receipts</th></tr></thead>
            <tbody>
            @forelse($invoices as $i)
                <tr>
                    <td><strong>{{ $i->invoice_number }}</strong> <a href="{{ route('invoices.pdf', $i) }}">PDF</a></td>
                    <td><a href="{{ route('portal.show', $i->order) }}">{{ $i->order->order_number }}</a></td>
                    <td>{{ $i->due_date->format('d M Y') }}</td>
                    <td class="right">@ugx($i->total)</td><td class="right">@ugx($i->balance)</td>
                    <td><span class="badge pay-{{ strtolower($i->status) }}">{{ $i->status }}</span></td>
                    <td>@foreach($i->payments as $p)<a href="{{ route('payments.receipt', $p) }}">{{ $p->receipt_number }}</a><br>@endforeach</td>
                </tr>
            @empty <tr><td colspan="7" class="muted">No invoices yet.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $invoices->links() }}
    </div>
</x-layout>
