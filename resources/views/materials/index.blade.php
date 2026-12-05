<x-layout title="Materials">
    <div class="page-head">
        <div><h1>Materials inventory</h1><p>Raw materials consumed by production.</p></div>
        <a href="{{ route('materials.create') }}" class="btn btn-amber"><x-icon name="plus" /> Add material</a>
    </div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Search</label><input name="q" value="{{ request('q') }}" placeholder="Material name"></div>
            <div><label>Stock</label><select name="low"><option value="">All</option><option value="1" @selected(request('low'))>Low stock only</option></select></div>
            <button class="btn">Filter</button>
            <a class="btn btn-ghost" href="{{ route('materials.index') }}">Reset</a>
        </form>
        <div class="table-wrap"><table>
            <thead><tr><th>Material</th><th>In stock</th><th>Reorder level</th><th>Unit cost</th><th></th></tr></thead>
            <tbody>
            @forelse($materials as $m)
                <tr>
                    <td><strong>{{ $m->name }}</strong></td>
                    <td class="{{ $m->isLow() ? 'bad-text' : 'ok-text' }}">{{ (float) $m->stock_qty }} {{ $m->unit }} @if($m->isLow())<x-icon name="alert" :size="15" />@endif</td>
                    <td>{{ (float) $m->reorder_level }} {{ $m->unit }}</td>
                    <td>@ugx($m->unit_cost)</td>
                    <td class="actions">
                        <a class="btn btn-sm btn-ghost" href="{{ route('materials.edit', $m) }}">Edit / restock</a>
                        <form method="POST" action="{{ route('materials.destroy', $m) }}" onsubmit="return confirm('Delete this material?')">@csrf @method('DELETE')<button class="btn btn-sm btn-coral">Delete</button></form>
                    </td>
                </tr>
            @empty <tr><td colspan="5" class="muted">No materials found.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $materials->links() }}
    </div>
</x-layout>
