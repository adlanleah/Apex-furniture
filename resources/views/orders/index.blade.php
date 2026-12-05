<x-layout title="Orders">
    <div class="page-head">
        <div><h1>Orders</h1><p>{{ auth()->user()->can('view all orders') ? 'All client orders.' : 'Orders assigned to you.' }}</p></div>
        @can('create orders')<a href="{{ route('orders.create') }}" class="btn btn-amber"><x-icon name="plus" /> New order</a>@endcan
    </div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Search</label><input name="q" value="{{ request('q') }}" placeholder="Order number or client name"></div>
            <div><label>Stage</label><select name="stage"><option value="">All stages</option>
                @foreach($stages as $s)<option @selected(request('stage') === $s)>{{ $s }}</option>@endforeach
            </select></div>
            <div><label>From</label><input type="date" name="from" value="{{ request('from') }}"></div>
            <div><label>To</label><input type="date" name="to" value="{{ request('to') }}"></div>
            <div><label style="font-weight:500"><input type="checkbox" name="late" value="1" @checked(request('late'))> Late only</label></div>
            <button class="btn">Filter</button>
            <a class="btn btn-ghost" href="{{ route('orders.index') }}">Reset</a>
        </form>
        <div class="table-wrap"><table>
            <thead><tr><th>Order</th><th>Client</th><th>Stage</th><th>Craftsman</th><th>Due</th><th class="right">Total</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $o)
                <tr>
                    <td><strong>{{ $o->order_number }}</strong><div class="muted">{{ $o->order_date->format('d M Y') }}</div></td>
                    <td>{{ $o->client->company_name }}</td>
                    <td><span class="badge st-{{ $o->stage_slug }}">{{ $o->stage }}</span></td>
                    <td>{{ $o->craftsman?->name ?? '—' }}</td>
                    <td class="nowrap {{ $o->isLate() ? 'bad-text' : '' }}">{{ $o->due_date->format('d M Y') }} @if($o->isLate())<x-icon name="clock" :size="15" />@endif</td>
                    <td class="right nowrap">@ugx($o->total_amount)</td>
                    <td class="actions"><a class="btn btn-sm" href="{{ route('orders.show', $o) }}">View</a></td>
                </tr>
            @empty <tr><td colspan="7" class="muted">No orders match your filters.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $orders->links() }}
    </div>
</x-layout>
