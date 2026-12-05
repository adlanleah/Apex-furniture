<x-layout title="Clients">
    <div class="page-head">
        <div><h1>Clients</h1><p>Corporate customers and their portal access.</p></div>
        <a href="{{ route('clients.create') }}" class="btn btn-amber"><x-icon name="plus" /> Add client</a>
    </div>
    <div class="card">
        <form class="filters" method="GET">
            <div class="grow"><label>Search</label><input name="q" value="{{ request('q') }}" placeholder="Company, contact, email or phone"></div>
            <button class="btn">Search</button>
            <a class="btn btn-ghost" href="{{ route('clients.index') }}">Reset</a>
        </form>
        <div class="table-wrap"><table>
            <thead><tr><th>Company</th><th>Contact</th><th>Phone</th><th>Orders</th><th>Portal</th><th></th></tr></thead>
            <tbody>
            @forelse($clients as $c)
                <tr>
                    <td><strong>{{ $c->company_name }}</strong><div class="muted">{{ $c->email }}</div></td>
                    <td>{{ $c->contact_person }}</td><td>{{ $c->phone }}</td>
                    <td>{{ $c->orders_count }}</td>
                    <td>{!! $c->user_id ? '<span class="ok-text">● Active</span>' : '<span class="muted">—</span>' !!}</td>
                    <td class="actions">
                        <a class="btn btn-sm btn-ghost" href="{{ route('clients.edit', $c) }}">Edit</a>
                        <form method="POST" action="{{ route('clients.destroy', $c) }}" onsubmit="return confirm('Delete this client?')">@csrf @method('DELETE')<button class="btn btn-sm btn-coral">Delete</button></form>
                    </td>
                </tr>
            @empty <tr><td colspan="6" class="muted">No clients found.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $clients->links() }}
    </div>
</x-layout>
