<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::search($request->q)->withCount('orders')->latest()->paginate(10)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.form', ['client' => new Client()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            $client = Client::create($data);

            // Optionally create a portal login for the client.
            if ($request->filled('portal_password')) {
                $request->validate([
                    'email' => 'required|email|unique:users,email',
                    'portal_password' => 'min:8',
                ]);
                $user = User::create([
                    'name' => $data['contact_person'], 'email' => $data['email'],
                    'phone' => $data['phone'] ?? null, 'password' => $request->portal_password,
                    'email_verified_at' => now(), // created by staff, so no verification email needed
                ]);
                $user->assignRole('client');
                $client->update(['user_id' => $user->id]);
            }
        });

        return redirect()->route('clients.index')->with('success', 'Client added.');
    }

    public function edit(Client $client)
    {
        return view('clients.form', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $client->update($this->validated($request));

        return redirect()->route('clients.index')->with('success', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        if ($client->orders()->exists()) {
            return back()->with('error', 'This client has orders and cannot be deleted.');
        }
        $client->delete();

        return back()->with('success', 'Client deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'company_name' => 'required|string|max:150',
            'contact_person' => 'required|string|max:120',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
        ]);
    }
}
