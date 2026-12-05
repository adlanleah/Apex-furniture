<x-layout :title="$material->exists ? 'Edit material' : 'Add material'">
    <div class="page-head"><h1>{{ $material->exists ? 'Edit material' : 'Add material' }}</h1></div>
    <div class="card" style="max-width:720px">
        <form method="POST" action="{{ $material->exists ? route('materials.update', $material) : route('materials.store') }}">
            @csrf @if($material->exists) @method('PUT') @endif
            <div class="form-grid">
                <div class="field"><label>Name</label><input name="name" value="{{ old('name', $material->name) }}" required></div>
                <div class="field"><label>Unit (m, sheets, litres…)</label><input name="unit" value="{{ old('unit', $material->unit) }}" required></div>
                <div class="field"><label>Stock on hand</label><input type="number" step="0.01" min="0" name="stock_qty" value="{{ old('stock_qty', (float) $material->stock_qty) }}" required></div>
                <div class="field"><label>Reorder level</label><input type="number" step="0.01" min="0" name="reorder_level" value="{{ old('reorder_level', (float) $material->reorder_level) }}" required></div>
                <div class="field"><label>Unit cost (UGX)</label><input type="number" step="100" min="0" name="unit_cost" value="{{ old('unit_cost', (float) $material->unit_cost) }}" required></div>
            </div>
            <button class="btn btn-amber">Save material</button>
            <a class="btn btn-ghost" href="{{ route('materials.index') }}">Cancel</a>
        </form>
    </div>
</x-layout>
