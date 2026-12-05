<x-layout title="Product Lines">
    <div class="page-head">
        <div><h1>Product lines</h1><p>Categories used to group your catalogue.</p></div>
        <a href="{{ route('categories.create') }}" class="btn btn-amber"><x-icon name="plus" /> New product line</a>
    </div>
    <div class="card">
        <div class="table-wrap"><table>
            <thead><tr><th>Name</th><th>Description</th><th>Products</th><th></th></tr></thead>
            <tbody>
            @forelse($categories as $c)
                <tr>
                    <td><span class="chip" style="background:{{ $c->color }}"></span><strong>{{ $c->name }}</strong></td>
                    <td class="muted">{{ $c->description }}</td><td>{{ $c->products_count }}</td>
                    <td class="actions">
                        <a class="btn btn-sm btn-ghost" href="{{ route('categories.edit', $c) }}">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Delete this product line?')">@csrf @method('DELETE')<button class="btn btn-sm btn-coral">Delete</button></form>
                    </td>
                </tr>
            @empty <tr><td colspan="4" class="muted">No product lines yet.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $categories->links() }}
    </div>
</x-layout>
