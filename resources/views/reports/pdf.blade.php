<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>
    body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#2a2340}
    .head{background:#2d1b69;color:#fff;padding:14px 18px}.head h1{margin:0;font-size:20px}
    .accent{height:5px;background:#ff9f1c}
    table{width:100%;border-collapse:collapse;margin-top:14px}
    th{background:#fff3e0;text-align:left;padding:7px;border-bottom:2px solid #ff9f1c}
    td{padding:7px;border-bottom:1px solid #eee}.r{text-align:right}
</style></head><body>
<div class="head">
    <img src="{{ public_path('images/apex-mark.png') }}" style="width:42px;height:42px;float:left;margin-right:14px" alt="Apex">
    <h1>{{ $report['title'] }} Report</h1>Apex Custom Furniture &amp; Commercial Interiors Ltd · generated {{ now()->format('d M Y H:i') }}
    @if($range[0] || $range[1]) · range {{ $range[0] ?: '…' }} to {{ $range[1] ?: '…' }}@endif<div style="clear:both"></div></div>
<div class="accent"></div>
<table>
    <tr>@foreach($report['headings'] as $h)<th>{{ $h }}</th>@endforeach</tr>
    @foreach($report['rows'] as $row)
        <tr>@foreach($row as $i => $cell)<td class="{{ in_array($i, $report['money']) ? 'r' : '' }}">{{ in_array($i, $report['money']) ? number_format($cell) : $cell }}</td>@endforeach</tr>
    @endforeach
</table>
</body></html>
