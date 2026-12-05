<x-layout title="Schedule order">
    <div class="page-head"><div><h1>Schedule {{ $order->order_number }}</h1><p>{{ $order->client->company_name }} · allocate designer, craftsman and dates.</p></div></div>
    <div class="grid g2">
        <div class="card">
            <form method="POST" action="{{ route('orders.update', $order) }}">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="field"><label>Designer</label>
                        <select name="designer_id"><option value="">— Unassigned —</option>
                            @foreach($designers as $d)<option value="{{ $d->id }}" @selected(old('designer_id', $order->designer_id) == $d->id)>{{ $d->name }}</option>@endforeach
                        </select></div>
                    <div class="field"><label>Craftsman</label>
                        <select name="craftsman_id"><option value="">— Unassigned —</option>
                            @foreach($workload as $w)
                                <option value="{{ $w['id'] }}" @selected(old('craftsman_id', $order->craftsman_id) == $w['id'])
                                    @disabled($w['full'] && $order->craftsman_id != $w['id'])>{{ $w['name'] }} — {{ $w['active'] }}/{{ $w['max'] }} {{ $w['full'] ? '(FULL)' : '' }}</option>
                            @endforeach
                        </select></div>
                    <div class="field"><label>Start date</label><input type="date" name="start_date" value="{{ old('start_date', $order->start_date?->toDateString()) }}"></div>
                    <div class="field"><label>Due date</label><input type="date" name="due_date" value="{{ old('due_date', $order->due_date->toDateString()) }}" required></div>
                </div>
                <div class="field"><label>Specifications</label><textarea name="specifications" rows="4">{{ old('specifications', $order->specifications) }}</textarea></div>
                <button class="btn btn-amber">Save schedule</button>
                <a class="btn btn-ghost" href="{{ route('orders.show', $order) }}">Cancel</a>
            </form>
        </div>
        <div class="card">
            <h3><x-icon name="worker" /> Current workload</h3>
            @foreach($workload as $w)
                <div style="margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between"><strong>{{ $w['name'] }}</strong><span class="muted">{{ $w['active'] }} / {{ $w['max'] }}</span></div>
                    <div class="bar {{ $w['full'] ? 'full' : ($w['percent'] >= 70 ? 'warn' : '') }}"><span style="width:{{ $w['percent'] }}%"></span></div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
