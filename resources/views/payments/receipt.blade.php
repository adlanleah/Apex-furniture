<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>
    body{font-family:DejaVu Sans,sans-serif;font-size:13px;color:#2a2340}
    .head{background:#06b6a4;color:#fff;padding:18px 22px}.head h1{margin:0;font-size:22px}
    .accent{height:6px;background:#ff9f1c}
    table{width:100%;border-collapse:collapse;margin-top:18px}td{padding:9px;border-bottom:1px solid #eee}
    .big{font-size:24px;font-weight:bold;color:#2d1b69;margin-top:22px}
</style></head><body>
<div class="head">
    <img src="{{ public_path('images/apex-mark.png') }}" style="width:46px;height:46px;float:left;margin-right:14px" alt="Apex">
    <h1>PAYMENT RECEIPT</h1>Apex Custom Furniture &amp; Commercial Interiors Ltd
    <div style="clear:both"></div>
</div><div class="accent"></div>
<table>
    <tr><td>Receipt no.</td><td><strong>{{ $payment->receipt_number }}</strong></td></tr>
    <tr><td>Received from</td><td>{{ $payment->invoice->order->client->company_name }}</td></tr>
    <tr><td>Invoice / Order</td><td>{{ $payment->invoice->invoice_number }} / {{ $payment->invoice->order->order_number }}</td></tr>
    <tr><td>Date</td><td>{{ $payment->paid_at->format('d M Y') }}</td></tr>
    <tr><td>Method</td><td>{{ $payment->method }} {{ $payment->reference ? '(' . $payment->reference . ')' : '' }}</td></tr>
    <tr><td>Recorded by</td><td>{{ $payment->recorder?->name }}</td></tr>
    <tr><td>Invoice balance after payment</td><td>UGX {{ number_format($payment->invoice->balance) }}</td></tr>
</table>
<div class="big">Amount received: UGX {{ number_format($payment->amount) }}</div>
</body></html>
