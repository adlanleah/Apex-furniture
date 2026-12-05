<x-layout title="Invoices">
    <div class="page-head"><div><h1>Invoices</h1><p>Create invoices from an order's page; track deposits and balances here.</p></div></div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Search</label><input name="q" value="{{ request('q') }}" placeholder="Invoice no., order no. or client"></div>
            <div><label>Status</label><select name="status"><option value="">All</option>
                @foreach(['Unpaid', 'Partial', 'Paid'] as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach
            </select></div>
            <button class="btn">Filter</button>
            <a class="btn btn-ghost" href="{{ route('invoices.index') }}">Reset</a>
        </form>
        <div class="table-wrap"><table>
            <thead><tr><th>Invoice</th><th>Client</th><th>Due</th><th class="right">Total</th><th class="right">Balance</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($invoices as $i)
                <tr>
                    <td><strong>{{ $i->invoice_number }}</strong><div class="muted">{{ $i->order->order_number }}</div></td>
                    <td>{{ $i->order->client->company_name }}</td>
                    <td class="nowrap {{ $i->isOverdue() ? 'bad-text' : '' }}">{{ $i->due_date->format('d M Y') }}</td>
                    <td class="right nowrap">@ugx($i->total)</td><td class="right nowrap">@ugx($i->balance)</td>
                    <td><span class="badge pay-{{ strtolower($i->isOverdue() ? 'overdue' : $i->status) }}">{{ $i->isOverdue() ? 'Overdue' : $i->status }}</span></td>
                    <td class="actions"><a class="btn btn-sm" href="{{ route('invoices.show', $i) }}">Open</a></td>
                </tr>
            @empty <tr><td colspan="7" class="muted">No invoices found.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $invoices->links() }}
    </div>
</x-layout>
