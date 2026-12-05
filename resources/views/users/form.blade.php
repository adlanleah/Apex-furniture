<x-layout :title="$user->exists ? 'Edit employee' : 'Add employee'">

    <div class="page-head">
        <h1>{{ $user->exists ? 'Edit employee' : 'Add employee' }}</h1>
    </div>

    <div class="card" style="max-width:820px">

        @if(!$user->exists)
            <div class="alert alert-warn">
                <strong>Account invitation</strong>
                <p>
                    The employee will receive an email containing a secure link
                    to set their own password. You will not create or see their password.
                </p>
            </div>
        @endif

        <form method="POST"
              action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">

            @csrf

            @if($user->exists)
                @method('PUT')
            @endif

            <div class="form-grid">

                <div class="field">
                    <label>Full name</label>
                    <input
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                    @error('name') <small class="bad-text">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                    @error('email') <small class="bad-text">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>Phone</label>
                    <input
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                    >
                </div>

                <div class="field">
                    <label>Role</label>

                    @if($user->exists && $user->id === auth()->id())
                        <input
                            type="text"
                            value="{{ $user->roleLabel() }} (your role cannot be changed here)"
                            disabled
                        >
                        <input
                            type="hidden"
                            name="role"
                            value="{{ $user->getRoleNames()->first() }}"
                        >
                    @else
                        <select name="role" required>
                            @foreach($roles as $r)
                                <option
                                    value="{{ $r }}"
                                    @selected(old('role', $user->getRoleNames()->first()) === $r)
                                >
                                    {{ ucwords(str_replace('_', ' ', $r)) }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    @error('role') <small class="bad-text">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>Specialty</label>
                    <input
                        name="specialty"
                        value="{{ old('specialty', $user->specialty) }}"
                        placeholder="e.g. Joinery, upholstery"
                    >
                </div>

                <div class="field">
                    <label>
                        Max concurrent orders
                        <small class="muted">(craftsmen)</small>
                    </label>
                    <input
                        type="number"
                        min="1"
                        max="50"
                        name="max_active_orders"
                        value="{{ old('max_active_orders', $user->max_active_orders ?? 5) }}"
                        required
                    >
                </div>

            </div>

            <div class="field">
                <label style="font-weight:500">

                    @if($user->is_primary || $user->id === auth()->id())
                        <input type="hidden" name="is_active" value="1">
                        <input type="checkbox" checked disabled>
                    @else
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $user->is_active ?? true))
                        >
                    @endif

                    Account active (can sign in)

                </label>
            </div>

            <button class="btn btn-amber">
                {{ $user->exists ? 'Save employee' : 'Create employee and send invitation' }}
            </button>

            <a class="btn btn-ghost" href="{{ route('users.index') }}">
                Cancel
            </a>

        </form>
    </div>

</x-layout>