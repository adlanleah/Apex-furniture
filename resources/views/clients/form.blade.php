<x-layout :title="$client->exists ? 'Edit client' : 'Add client'">
    <div class="page-head"><h1>{{ $client->exists ? 'Edit client' : 'Add client' }}</h1></div>
    <div class="card" style="max-width:820px">
        <form method="POST" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}">
            @csrf @if($client->exists) @method('PUT') @endif
            <div class="form-grid">
                <div class="field"><label>Company name</label><input name="company_name" value="{{ old('company_name', $client->company_name) }}" required></div>
                <div class="field"><label>Contact person</label><input name="contact_person" value="{{ old('contact_person', $client->contact_person) }}" required></div>
                <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email', $client->email) }}"></div>
                <div class="field"><label>Phone</label><input name="phone" value="{{ old('phone', $client->phone) }}"></div>
            </div>
            <div class="field"><label>Address</label><textarea name="address" rows="2">{{ old('address', $client->address) }}</textarea></div>

            @unless($client->exists)
                <div class="alert alert-warn">
                    <strong>Optional portal login</strong> — set a password to let this client sign in using the email above.
                    <div class="field" style="margin:10px 0 0"><input type="password" name="portal_password" minlength="8" placeholder="Portal password (min 8 characters)"></div>
                </div>
            @endunless
            <button class="btn btn-amber">Save client</button>
            <a class="btn btn-ghost" href="{{ route('clients.index') }}">Cancel</a>
        </form>
    </div>
</x-layout>
