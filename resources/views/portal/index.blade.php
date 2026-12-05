<x-layout title="My Orders">
    <div class="page-head"><div><h1>Your orders</h1><p>Follow production progress in real time.</p></div></div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Order number</label><input name="q" value="{{ request('q') }}" placeholder="e.g. APX-20261201-001"></div>
            <div><label>Status</label><select name="stage"><option value="">All</option>
                @foreach($stages as $s)<option @selected(request('stage') === $s)>{{ $s }}</option>@endforeach
            </select></div>
            <button class="btn">Filter</button><a class="btn btn-ghost" href="{{ route('portal.index') }}">Reset</a>
        </form>
        @forelse($orders as $o)
            <div style="padding:14px 0;border-bottom:1px solid #f6ede0">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
                    <div><strong>{{ $o->order_number }}</strong> <span class="badge st-{{ $o->stage_slug }}">{{ $o->stage }}</span>
                        <div class="muted">Ordered {{ $o->order_date->format('d M Y') }} · delivery {{ $o->due_date->format('d M Y') }}</div></div>
                    <div class="right"><strong>@ugx($o->total_amount)</strong><br><a class="btn btn-sm" href="{{ route('portal.show', $o) }}">View details</a></div>
                </div>
                <div class="bar" style="margin-top:10px"><span style="width:{{ $o->progress }}%"></span></div>
            </div>
        @empty <p class="muted">No orders found.</p> @endforelse
        {{ $orders->links() }}
    </div>
</x-layout>
