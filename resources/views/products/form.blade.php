<x-layout :title="$product->exists ? 'Edit product' : 'New product'">
    <div class="page-head"><h1>{{ $product->exists ? 'Edit product' : 'New product' }}</h1></div>
    <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf @if($product->exists) @method('PUT') @endif
        <div class="grid g2">
            <div class="card">
                <h3>Product details</h3>
                <div class="field"><label>Name</label><input name="name" value="{{ old('name', $product->name) }}" required></div>
                <div class="form-grid">
                    <div class="field"><label>SKU</label><input name="sku" value="{{ old('sku', $product->sku) }}" required></div>
                    <div class="field"><label>Product line</label>
                        <select name="category_id" required>
                            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                        </select></div>
                    <div class="field"><label>Base price (UGX)</label><input type="number" step="1000" min="0" name="base_price" value="{{ old('base_price', $product->base_price) }}" required></div>
                    <div class="field"><label>Production days</label><input type="number" min="1" name="production_days" value="{{ old('production_days', $product->production_days) }}" required></div>
                </div>
                <div class="field"><label>Description</label><textarea name="description" rows="3">{{ old('description', $product->description) }}</textarea></div>
                <label style="font-weight:500"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Available for new orders</label>
            </div>
            <div class="card">
                <h3><x-icon name="materials" /> Bill of materials <small class="muted">per 1 unit</small></h3>
                @php $bom = $product->materials->pluck('pivot.qty_per_unit', 'id'); @endphp
                @foreach($materials as $m)
                    <div style="display:grid;grid-template-columns:1fr 110px;gap:10px;align-items:center;margin-bottom:8px">
                        <span>{{ $m->name }} <span class="muted">({{ $m->unit }})</span></span>
                        <input type="number" step="0.01" min="0" name="materials[{{ $m->id }}]" value="{{ old("materials.$m->id", isset($bom[$m->id]) ? (float) $bom[$m->id] : '') }}" placeholder="0">
                    </div>
                @endforeach
            </div>
        </div>
        <button class="btn btn-amber">Save product</button>
        <a class="btn btn-ghost" href="{{ route('products.index') }}">Cancel</a>
    </form>
</x-layout>
