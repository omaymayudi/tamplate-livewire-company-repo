<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ─────────────────────────────────────────
        $roles = ['admin', 'presdir', 'manager', 'purchasing', 'finance', 'warehouse', 'supplier'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // ── Users per role ─────────────────────────────────
        $users = [
            [
                'name'     => 'Mayudi',
                'username' => 'mayudi',
                'email'    => 'omaymayud@gmail.com',
                'role'     => 'admin',
            ],
            [
                'name'     => 'Presdir User',
                'username' => 'presdir',
                'email'    => 'presdir@company.com',
                'role'     => 'presdir',
            ],
            [
                'name'     => 'Manager User',
                'username' => 'manager',
                'email'    => 'manager@company.com',
                'role'     => 'manager',
            ],
            [
                'name'     => 'Purchasing User',
                'username' => 'purchasing',
                'email'    => 'purchasing@company.com',
                'role'     => 'purchasing',
            ],
            [
                'name'     => 'Finance User',
                'username' => 'finance',
                'email'    => 'finance@company.com',
                'role'     => 'finance',
            ],
            [
                'name'     => 'Warehouse User',
                'username' => 'warehouse',
                'email'    => 'warehouse@company.com',
                'role'     => 'warehouse',
            ],
            [
                'name'     => 'Supplier User',
                'username' => 'supplier',
                'email'    => 'supplier@company.com',
                'role'     => 'supplier',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'username'          => $data['username'],
                    'email_verified_at' => now(),
                    'password'          => Hash::make('password'),
                    'is_active'         => true,
                ]
            );

            $user->syncRoles([$data['role']]);

            $this->command->info("✅ {$data['role']} → {$data['email']}");
        }

        $this->command->info('');
        $this->command->info('🔑 Semua akun password: password');
    }
}