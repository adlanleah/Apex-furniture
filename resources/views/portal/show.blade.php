<x-layout :title="'Order ' . $order->order_number">
    @php $flow = array_slice(\App\Models\Order::STAGES, 0, 7); $cur = array_search($order->stage, $flow); @endphp
    <div class="page-head">
        <div><h1>{{ $order->order_number }} <span class="badge st-{{ $order->stage_slug }}">{{ $order->stage }}</span></h1>
            <p>Expected delivery {{ $order->due_date->format('d M Y') }}</p></div>
        <a class="btn btn-ghost" href="{{ route('portal.index') }}">← Back</a>
    </div>

    <div class="card"><div class="stepper">
        @foreach($flow as $i => $s)<div class="step {{ $cur !== false && $i < $cur ? 'done' : '' }} {{ $i === $cur ? 'current' : '' }}">{{ $s }}</div>@endforeach
    </div></div>

    <div class="grid g2">
        <div class="card">
            <h3>Items</h3>
            @foreach($order->items as $i)
                <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f6ede0">
                    <span>{{ $i->quantity }} × {{ $i->product?->name ?? 'Custom item' }}</span><span>@ugx($i->line_total)</span></div>
            @endforeach
            <div style="display:flex;justify-content:space-between;padding-top:10px"><strong>Total</strong><strong>@ugx($order->total_amount)</strong></div>
            @if($order->specifications)<h3 style="margin-top:18px">Specifications</h3><p>{!! nl2br(e($order->specifications)) !!}</p>@endif
        </div>

        <div class="card">
            <h3><x-icon name="palette" /> Design specifications</h3>
            @forelse($order->revisions as $r)
                <div style="padding:9px 0;border-bottom:1px solid #f6ede0">
                    <strong>Version {{ $r->version }}</strong> <span class="muted">{{ $r->created_at->format('d M Y') }}</span><div>{{ $r->notes }}</div>
                    @if($r->file_path)<a class="btn btn-sm btn-teal" style="margin-top:6px" href="{{ route('designs.download', $r) }}"><x-icon name="download" /> Download {{ $r->original_name }}</a>@endif
                </div>
            @empty <p class="muted">Design files will appear here once uploaded by our designers.</p> @endforelse

            <h3 style="margin-top:20px"><x-icon name="invoice" /> Invoice &amp; payments</h3>
            @if($order->invoice)
                <p><strong>{{ $order->invoice->invoice_number }}</strong> · {{ $order->invoice->status }} · balance @ugx($order->invoice->balance)
                    <a class="btn btn-sm btn-ghost" href="{{ route('invoices.pdf', $order->invoice) }}">PDF</a></p>
                @foreach($order->invoice->payments as $p)
                    <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f6ede0">
                        <span>{{ $p->paid_at->format('d M Y') }} · {{ $p->method }}</span>
                        <span>@ugx($p->amount) <a href="{{ route('payments.receipt', $p) }}">Receipt</a></span></div>
                @endforeach
            @else <p class="muted">No invoice issued yet.</p> @endif
        </div>
    </div>

    <div class="card"><h3><x-icon name="clock" /> Progress history</h3>
        <ul class="timeline">
            @foreach($order->logs as $l)
                <li><span class="badge st-{{ \Illuminate\Support\Str::slug($l->to_stage) }}">{{ $l->to_stage }}</span> <span class="muted">{{ $l->created_at->format('d M Y H:i') }}</span></li>
            @endforeach
        </ul>
    </div>
</x-layout>
