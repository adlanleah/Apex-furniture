<x-layout title="Reports">
    <div class="page-head"><div><h1>Reports</h1><p>Operational summaries for management — preview, then export.</p></div></div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Report</label><select name="type">
                @foreach($types as $k => $label)<option value="{{ $k }}" @selected($type === $k)>{{ $label }}</option>@endforeach
            </select></div>
            @if($type !== 'production_pipeline')
                <div><label>From</label><input type="date" name="from" value="{{ request('from') }}"></div>
                <div><label>To</label><input type="date" name="to" value="{{ request('to') }}"></div>
            @endif
            <button class="btn">Preview</button>
        </form>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
            @php $q = request()->only('from', 'to'); @endphp
            <a class="btn btn-coral" href="{{ route('reports.export', ['type' => $type, 'format' => 'pdf'] + $q) }}"><x-icon name="download" /> PDF</a>
            <a class="btn btn-teal" href="{{ route('reports.export', ['type' => $type, 'format' => 'xlsx'] + $q) }}"><x-icon name="download" /> Excel</a>
            <a class="btn btn-amber" href="{{ route('reports.export', ['type' => $type, 'format' => 'csv'] + $q) }}"><x-icon name="download" /> CSV</a>
        </div>

        <h3>{{ $report['title'] }} <span class="muted">{{ count($report['rows']) }} rows</span></h3>
        <div class="table-wrap"><table>
            <thead><tr>@foreach($report['headings'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse($report['rows'] as $row)
                <tr>@foreach($row as $i => $cell)
                    <td class="{{ in_array($i, $report['money']) ? 'right' : '' }}">{{ in_array($i, $report['money']) ? number_format($cell) : $cell }}</td>
                @endforeach</tr>
            @empty <tr><td colspan="{{ count($report['headings']) }}" class="muted">No data for the selected range.</td></tr> @endforelse
            </tbody>
        </table></div>
    </div>
</x-layout>
