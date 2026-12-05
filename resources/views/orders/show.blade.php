<x-layout :title="'Order ' . $order->order_number">
    @php
        $flow = array_slice(\App\Models\Order::STAGES, 0, 7);
        $cur = array_search($order->stage, $flow);
        $u = auth()->user();
    @endphp

    <div class="page-head">
        <div>
            <h1>{{ $order->order_number }} <span class="badge st-{{ $order->stage_slug }}" style="vertical-align:middle">{{ $order->stage }}</span></h1>
            <p>{{ $order->client->company_name }} · ordered {{ $order->order_date->format('d M Y') }} · due <span class="{{ $order->isLate() ? 'bad-text' : '' }}">{{ $order->due_date->format('d M Y') }}</span></p>
        </div>
        <div style="display:flex;gap:8px">
            @can('create orders')<a class="btn btn-ghost" href="{{ route('orders.edit', $order) }}"><x-icon name="calendar" /> Schedule</a>@endcan
            @if($order->invoice)@can('manage invoices')<a class="btn btn-teal" href="{{ route('invoices.show', $order->invoice) }}"><x-icon name="invoice" /> View invoice</a>@endcan @endif
        </div>
    </div>

    <div class="card">
        <div class="stepper">
            @foreach($flow as $i => $s)
                <div class="step {{ $cur !== false && $i < $cur ? 'done' : '' }} {{ $i === $cur ? 'current' : '' }}">{{ $s }}</div>
            @endforeach
        </div>
        <div class="bar" style="margin-top:10px"><span style="width:{{ $order->progress }}%"></span></div>
    </div>

    <div class="grid g2">
        <div class="card">
            <h3>Order details</h3>
            <dl class="kv">
                <dt>Client</dt><dd>{{ $order->client->company_name }} <span class="muted">({{ $order->client->contact_person }}, {{ $order->client->phone }})</span></dd>
                <dt>Sales manager</dt><dd>{{ $order->salesManager?->name ?? '—' }}</dd>
                <dt>Designer</dt><dd>{{ $order->designer?->name ?? '—' }}</dd>
                <dt>Craftsman</dt><dd>{{ $order->craftsman?->name ?? '—' }}</dd>
                <dt>Start date</dt><dd>{{ $order->start_date?->format('d M Y') ?? '—' }}</dd>
                <dt>Total</dt><dd><strong>@ugx($order->total_amount)</strong></dd>
                <dt>Specifications</dt><dd>{!! nl2br(e($order->specifications ?: '—')) !!}</dd>
            </dl>
        </div>

        <div class="card">
            <h3>Update production stage</h3>
            @if(count($allowedStages))
                <form method="POST" action="{{ route('orders.stage', $order) }}">
                    @csrf
                    <div class="field"><label>New stage</label>
                        <select name="stage">
                            @foreach($allowedStages as $s)<option @selected($s === $order->stage)>{{ $s }}</option>@endforeach
                        </select></div>
                    <div class="field"><label>Note (optional)</label><input name="note" maxlength="500" placeholder="e.g. Polishing finished, client sign-off received"></div>
                    <button class="btn btn-amber">Update stage</button>
                </form>
            @else
                <p class="muted">Your role cannot change production stages.</p>
            @endif

            @if($materialCheck->isNotEmpty())
                <h3 style="margin-top:20px"><x-icon name="materials" /> Material check</h3>
                @foreach($materialCheck as $r)
                    <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f6ede0">
                        <span>{{ $r['name'] }}</span><span class="{{ $r['ok'] ? 'ok-text' : 'bad-text' }}">{{ $r['ok'] ? '✔' : '✖' }} need {{ $r['required'] }} / have {{ $r['available'] }} {{ $r['unit'] }}</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <div class="card">
        <h3>Items</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>Product</th><th>Notes</th><th>Qty</th><th class="right">Unit price</th><th class="right">Total</th></tr></thead>
            <tbody>
            @foreach($order->items as $i)
                <tr><td>{{ $i->product?->name ?? 'Custom item' }}</td><td class="muted">{{ $i->description }}</td><td>{{ $i->quantity }}</td>
                    <td class="right">@ugx($i->unit_price)</td><td class="right">@ugx($i->line_total)</td></tr>
            @endforeach
            </tbody>
        </table></div>
    </div>

    <div class="grid g2">
        <div class="card">
            <h3><x-icon name="palette" /> Design blueprints &amp; revisions</h3>
            @forelse($order->revisions as $r)
                <div style="padding:10px 0;border-bottom:1px solid #f6ede0">
                    <div style="display:flex;justify-content:space-between">
                        <strong>Version {{ $r->version }}</strong><span class="muted">{{ $r->created_at->format('d M Y H:i') }} · {{ $r->author?->name }}</span>
                    </div>
                    <div>{{ $r->notes }}</div>
                    @if($r->file_path)<a class="btn btn-sm btn-ghost" style="margin-top:6px" href="{{ route('designs.download', $r) }}"><x-icon name="download" /> {{ $r->original_name }}</a>@endif
                </div>
            @empty <p class="muted">No design revisions uploaded yet.</p> @endforelse

            @canany(['create orders', 'update design'])
                <form method="POST" action="{{ route('orders.designs.store', $order) }}" enctype="multipart/form-data" style="margin-top:16px">
                    @csrf
                    <div class="field"><label>Revision notes</label><textarea name="notes" rows="2" required></textarea></div>
                    <div class="field"><label>Blueprint file (pdf, image, dwg, dxf, zip — max 20MB)</label><input type="file" name="file"></div>
                    <button class="btn btn-teal">Upload revision</button>
                </form>
            @endcanany
        </div>

        <div class="card">
            <h3><x-icon name="clock" /> Stage history</h3>
            <ul class="timeline">
                @foreach($order->logs as $l)
                    <li><span class="badge st-{{ \Illuminate\Support\Str::slug($l->to_stage) }}">{{ $l->to_stage }}</span>
                        <div class="muted">{{ $l->created_at->format('d M Y H:i') }} · {{ $l->user?->name }}</div>
                        @if($l->note)<div>{{ $l->note }}</div>@endif</li>
                @endforeach
            </ul>
        </div>
    </div>

    @can('manage invoices')
        @unless($order->invoice)
            <div class="card">
                <h3><x-icon name="invoice" /> Generate invoice</h3>
                <form method="POST" action="{{ route('invoices.store', $order) }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
                    @csrf
                    <div><label>Payment due date</label><input type="date" name="due_date" value="{{ $order->due_date->toDateString() }}" min="{{ today()->toDateString() }}" required></div>
                    <button class="btn btn-amber">Create invoice for @ugx($order->total_amount)</button>
                </form>
            </div>
        @endunless
    @endcan
</x-layout>
