<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (RoleName::cases() as $roleEnum) {
            Role::query()->firstOrCreate([
                'name' => $roleEnum->value,
                'guard_name' => 'web',
            ]);
        }

        $demoUsers = [
            [
                'name' => 'Ahmad Admin Sistem',
                'email' => 'admin@simpesantren.test',
                'role' => RoleName::SUPER_ADMIN,
            ],
            [
                'name' => 'KH. Mahmud Pimpinan',
                'email' => 'pimpinan@simpesantren.test',
                'role' => RoleName::PIMPINAN,
            ],
            [
                'name' => 'Hendra Manajer Sarpras',
                'email' => 'sarpras@simpesantren.test',
                'role' => RoleName::MANAJER_SARPRAS,
            ],
            [
                'name' => 'Budi Teknisi Lapangan',
                'email' => 'teknisi@simpesantren.test',
                'role' => RoleName::TEKNISI,
            ],
            [
                'name' => 'Siti Petugas Kesling',
                'email' => 'kesling@simpesantren.test',
                'role' => RoleName::PETUGAS_KESLING,
            ],
        ];

        foreach ($demoUsers as $item) {
            $user = User::query()->updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password123'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$item['role']->value]);
        }
    }
}
