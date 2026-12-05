<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ReviewerAdminSeeder extends Seeder
{
    public function run(): void
    {
        $primaryAdmin = User::where('is_primary', true)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'admin');
            })
            ->first();

        if (! $primaryAdmin) {
            throw new RuntimeException(
                'A primary administrator must exist before creating the reviewer account.'
            );
        }

        $reviewer = User::firstOrNew([
            'email' => 'peter45petrelli@gmail.com',
        ]);

        if (! $reviewer->exists) {
            $password = (string) env('APEX_REVIEWER_PASSWORD');

            if ($password === '') {
                throw new RuntimeException(
                    'Set APEX_REVIEWER_PASSWORD in .env before creating the reviewer account.'
                );
            }

            $reviewer->name = 'Kiwalabye Charles';
            $reviewer->password = Hash::make($password);
        }

        $reviewer->name = 'Kiwalabye Charles';
        $reviewer->is_active = true;
        $reviewer->is_primary = false;
        $reviewer->email_verified_at ??= now();
        $reviewer->created_by ??= $primaryAdmin->id;
        $reviewer->save();

        $reviewer->syncRoles(['admin']);

        $this->command?->info(
            "Reviewer administrator confirmed: {$reviewer->email}"
        );
    }
}
