<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>
    body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#2a2340}
    .head{background:#2d1b69;color:#fff;padding:18px 22px}
    .head h1{margin:0;font-size:22px}.accent{height:6px;background:#ff9f1c}
    table{width:100%;border-collapse:collapse;margin-top:14px}
    th{background:#fff3e0;text-align:left;padding:8px;border-bottom:2px solid #ff9f1c}
    td{padding:8px;border-bottom:1px solid #eee}.r{text-align:right}
    .tot td{font-weight:bold;border-top:2px solid #2d1b69}
    .box{margin-top:16px;padding:10px 14px;background:#f5f0ff;border-left:5px solid #7c3aed}
</style></head><body>
<div class="head">
    <img src="{{ public_path('images/apex-mark.png') }}" style="width:46px;height:46px;float:left;margin-right:14px" alt="Apex">
    <h1>INVOICE {{ $invoice->invoice_number }}</h1>Apex Custom Furniture &amp; Commercial Interiors Ltd
    <div style="clear:both"></div>
</div><div class="accent"></div>
<table style="margin-top:16px"><tr>
    <td><strong>Billed to</strong><br>{{ $invoice->order->client->company_name }}<br>{{ $invoice->order->client->contact_person }}<br>{{ $invoice->order->client->address }}</td>
    <td class="r">Issued: {{ $invoice->issue_date->format('d M Y') }}<br>Due: {{ $invoice->due_date->format('d M Y') }}<br>Order: {{ $invoice->order->order_number }}<br>Status: {{ $invoice->status }}</td>
</tr></table>
<table>
    <tr><th>Item</th><th class="r">Qty</th><th class="r">Unit price</th><th class="r">Total</th></tr>
    @foreach($invoice->order->items as $i)
        <tr><td>{{ $i->product?->name ?? 'Custom item' }} {{ $i->description ? '— ' . $i->description : '' }}</td><td class="r">{{ $i->quantity }}</td>
            <td class="r">UGX {{ number_format($i->unit_price) }}</td><td class="r">UGX {{ number_format($i->line_total) }}</td></tr>
    @endforeach
    <tr class="tot"><td colspan="3" class="r">Total</td><td class="r">UGX {{ number_format($invoice->total) }}</td></tr>
    <tr><td colspan="3" class="r">Paid</td><td class="r">UGX {{ number_format($invoice->amount_paid) }}</td></tr>
    <tr class="tot"><td colspan="3" class="r">Balance due</td><td class="r">UGX {{ number_format($invoice->balance) }}</td></tr>
</table>
@if($invoice->payments->count())
    <div class="box"><strong>Payments received</strong><br>
    @foreach($invoice->payments as $p){{ $p->paid_at->format('d M Y') }} · {{ $p->receipt_number }} · {{ $p->method }} · UGX {{ number_format($p->amount) }}<br>@endforeach</div>
@endif
</body></html>
