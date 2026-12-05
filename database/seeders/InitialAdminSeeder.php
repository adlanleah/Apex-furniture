<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $primaryAdmins = User::where('is_primary', true)->get();

        if ($primaryAdmins->count() > 1) {
            throw new RuntimeException(
                'Multiple primary administrators exist. Resolve this before seeding.'
            );
        }

        $primaryAdmin = $primaryAdmins->first();

        if (! $primaryAdmin) {
            $name = trim((string) env('APEX_PRIMARY_ADMIN_NAME'));
            $email = trim((string) env('APEX_PRIMARY_ADMIN_EMAIL'));
            $password = (string) env('APEX_PRIMARY_ADMIN_PASSWORD');

            if ($name === '' || $email === '' || $password === '') {
                throw new RuntimeException(
                    'Set APEX_PRIMARY_ADMIN_NAME, APEX_PRIMARY_ADMIN_EMAIL and APEX_PRIMARY_ADMIN_PASSWORD in .env before creating the primary administrator.'
                );
            }

            $primaryAdmin = User::firstOrNew(['email' => $email]);

            if (! $primaryAdmin->exists) {
                $primaryAdmin->name = $name;
                $primaryAdmin->password = Hash::make($password);
                $primaryAdmin->email_verified_at = now();
            }
        }

        $primaryAdmin->is_primary = true;
        $primaryAdmin->is_active = true;
        $primaryAdmin->email_verified_at ??= now();
        $primaryAdmin->created_by = null;
        $primaryAdmin->save();

        $primaryAdmin->syncRoles(['admin']);

        $this->command?->info(
            "Primary administrator confirmed: {$primaryAdmin->email}"
        );
    }
}
