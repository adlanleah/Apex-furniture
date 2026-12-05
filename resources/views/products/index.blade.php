<x-layout title="Products">
    <div class="page-head">
        <div><h1>Products</h1><p>Catalogue items with lead times and bill of materials.</p></div>
        <a href="{{ route('products.create') }}" class="btn btn-amber"><x-icon name="plus" /> New product</a>
    </div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Search</label><input name="q" value="{{ request('q') }}" placeholder="Name or SKU"></div>
            <div><label>Product line</label>
                <select name="category"><option value="">All</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
                </select></div>
            <button class="btn">Filter</button>
            <a class="btn btn-ghost" href="{{ route('products.index') }}">Reset</a>
        </form>
        <div class="table-wrap"><table>
            <thead><tr><th>Product</th><th>Line</th><th>Price</th><th>Lead time</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($products as $p)
                <tr>
                    <td><strong>{{ $p->name }}</strong><div class="muted">{{ $p->sku }}</div></td>
                    <td><span class="chip" style="background:{{ $p->category->color }}"></span>{{ $p->category->name }}</td>
                    <td>@ugx($p->base_price)</td><td>{{ $p->production_days }} days</td>
                    <td>{!! $p->is_active ? '<span class="ok-text">Active</span>' : '<span class="muted">Hidden</span>' !!}</td>
                    <td class="actions">
                        <a class="btn btn-sm btn-ghost" href="{{ route('products.edit', $p) }}">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn btn-sm btn-coral">Delete</button></form>
                    </td>
                </tr>
            @empty <tr><td colspan="6" class="muted">No products found.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $products->links() }}
    </div>
</x-layout>
