<x-layout title="Employees">

    <div class="page-head">
        <div>
            <h1>Employees</h1>
            <p>Sales managers, designers, craftsmen and accountants.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-amber">
            <x-icon name="plus" /> Add employee
        </a>
    </div>

    <div class="card">

        <form class="filters" method="GET">

            <div class="grow">
                <label>Search</label>
                <input
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Name or email"
                >
            </div>

            <div>
                <label>Role</label>
                <select name="role">
                    <option value="">All</option>

                    @foreach($roles as $r)
                        <option
                            value="{{ $r }}"
                            @selected(request('role') === $r)
                        >
                            {{ ucwords(str_replace('_', ' ', $r)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn">Filter</button>

            <a class="btn btn-ghost" href="{{ route('users.index') }}">
                Reset
            </a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Capacity</th>
                        <th>Account</th>
                        <th>Verification</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $u)

                        <tr>

                            <td>
                                <strong>{{ $u->name }}</strong>
                                <div class="muted">{{ $u->email }}</div>

                                @if($u->is_primary)
                                    <small class="role-pill">Primary administrator</small>
                                @endif
                            </td>

                            <td>
                                <span class="role-pill">{{ $u->roleLabel() }}</span>
                            </td>

                            <td>{{ $u->phone ?? '—' }}</td>

                            <td>
                                {{ $u->hasRole('craftsman')
                                    ? $u->max_active_orders . ' concurrent orders'
                                    : '—' }}
                            </td>

                            <td>
                                @if($u->is_active)
                                    <span class="ok-text">Active</span>
                                @else
                                    <span class="bad-text">Disabled</span>
                                @endif
                            </td>

                            <td>
                                @if($u->hasVerifiedEmail())
                                    <span class="ok-text">Verified</span>
                                @else
                                    <span class="bad-text">Pending</span>
                                @endif
                            </td>

                            <td class="actions">

                                @if(!$u->is_primary || $u->id === auth()->id())
                                    <a
                                        class="btn btn-sm btn-ghost"
                                        href="{{ route('users.edit', $u) }}"
                                    >
                                        Edit
                                    </a>
                                @endif

                                @if($u->id !== auth()->id() && !$u->is_primary)
                                    @if(!$u->hasRole('admin') || auth()->user()->isPrimaryAdmin())

                                        <form
                                            method="POST"
                                            action="{{ route('users.destroy', $u) }}"
                                            onsubmit="return confirm('Remove this employee?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-coral">
                                                Delete
                                            </button>
                                        </form>

                                    @endif
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">No employees found.</td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $users->links() }}

    </div>

</x-layout>