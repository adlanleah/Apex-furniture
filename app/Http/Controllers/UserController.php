<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const STAFF_ROLES = [
        'admin',
        'sales_manager',
        'designer',
        'craftsman',
        'accountant',
    ];

    private const ORDINARY_ROLES = [
        'sales_manager',
        'designer',
        'craftsman',
        'accountant',
    ];

    public function index(Request $request)
    {
        $users = User::with('roles')
            ->role(self::STAFF_ROLES)
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;

                $query->where(function ($search) use ($term) {
                    $search->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when(
                in_array($request->role, self::STAFF_ROLES, true),
                fn ($query) => $query->role($request->role)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'roles' => self::STAFF_ROLES,
        ]);
    }

    public function create()
    {
        $actor = auth()->user();

        return view('users.form', [
            'user' => new User([
                'is_active' => true,
                'max_active_orders' => 5,
            ]),
            'roles' => $actor->isPrimaryAdmin()
                ? self::STAFF_ROLES
                : self::ORDINARY_ROLES,
        ]);
    }

    public function store(Request $request)
    {
        $actor = auth()->user();

        $roles = $actor->isPrimaryAdmin()
            ? self::STAFF_ROLES
            : self::ORDINARY_ROLES;

        $data = $request->validate($this->rules($roles));

        $user = DB::transaction(function () use ($data, $actor, $request) {

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'specialty' => $data['specialty'] ?? null,
                'max_active_orders' => $data['max_active_orders'],
                'password' => Str::random(64),
                'is_active' => $request->boolean('is_active'),
            ]);

            // Creator is assigned by the server, never by request input.
            $user->forceFill([
                'created_by' => $actor->id,
            ])->save();

            $user->syncRoles([$data['role']]);

            return $user;
        });

        // Send the account setup link.
        $status = Password::sendResetLink([
            'email' => $user->email,
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()
                ->route('users.index')
                ->with('success', 'Employee created. An account setup email has been sent.');
        }

        return redirect()
            ->route('users.index')
            ->with('warning', 'Employee created, but the invitation email could not be sent. Check the email configuration and retry.');
    }

    public function edit(User $user)
    {
        $actor = auth()->user();

        // The primary administrator cannot be edited by another administrator.
        if ($user->is_primary && $user->id !== $actor->id) {
            abort(403, 'The primary administrator account is protected.');
        }

        // Only the primary administrator can manage other administrator accounts.
        if (
            $user->hasRole('admin')
            && $user->id !== $actor->id
            && !$actor->isPrimaryAdmin()
        ) {
            abort(403, 'Only the primary administrator can manage administrator accounts.');
        }

        $roles = $actor->isPrimaryAdmin()
            ? self::STAFF_ROLES
            : self::ORDINARY_ROLES;

        return view('users.form', [
            'user' => $user,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $actor = auth()->user();

        if ($user->is_primary && $user->id !== $actor->id) {
            abort(403, 'The primary administrator account is protected.');
        }

        if (
            $user->hasRole('admin')
            && $user->id !== $actor->id
            && !$actor->isPrimaryAdmin()
        ) {
            abort(403, 'Only the primary administrator can manage administrator accounts.');
        }

        $roles = $actor->isPrimaryAdmin()
            ? self::STAFF_ROLES
            : self::ORDINARY_ROLES;

        $data = $request->validate(
            $this->rules($roles, $user)
        );

        $oldEmail = $user->email;

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'specialty' => $data['specialty'] ?? null,
            'max_active_orders' => $data['max_active_orders'],
            'is_active' => $request->boolean('is_active'),
        ];

        // Users cannot disable their own accounts.
        if ($user->id === $actor->id) {
            $payload['is_active'] = true;
        }

        // Protect the primary administrator's account.
        if ($user->is_primary) {
            $payload['is_active'] = true;
            $data['role'] = 'admin';
        }

        // Do not allow administrators to change their own roles.
        if ($user->id === $actor->id && !$user->is_primary) {
            $data['role'] = $user->getRoleNames()->first();
        }

        $user->update($payload);

        // If the email changes, the account must verify the new address.
        if ($oldEmail !== $user->email) {
            $user->forceFill([
                'email_verified_at' => null,
            ])->save();

            $user->sendEmailVerificationNotification();
        }

        $user->syncRoles([$data['role']]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Employee profile updated.');
    }

    public function destroy(User $user)
    {
        $actor = auth()->user();

        if ($user->id === $actor->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->is_primary) {
            abort(403, 'The primary administrator account cannot be deleted.');
        }

        if ($user->hasRole('admin') && !$actor->isPrimaryAdmin()) {
            abort(403, 'Only the primary administrator can remove another administrator.');
        }

        $user->delete();

        return back()->with('success', 'Employee removed.');
    }

    private function rules(array $roles, ?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],

            'phone' => ['nullable', 'string', 'max:30'],

            'role' => [
                'required',
                Rule::in($roles),
            ],

            'specialty' => ['nullable', 'string', 'max:120'],

            'max_active_orders' => [
                'required',
                'integer',
                'min:1',
                'max:50',
            ],

            'is_active' => ['nullable', 'boolean'],
        ];
    }
}