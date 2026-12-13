<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'Administrator']);
        $userRole = Role::firstOrCreate(['name' => 'Pengguna']);

        $permissions = [
            // Manajemen Dasar (Admin)
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',

            'view institutions',
            'create institutions',
            'edit institutions',
            'delete institutions',

            'view users',
            'create users',
            'edit users',
            'delete users',

            'view events',
            'create events',
            'edit events',
            'delete events',

            // Manajemen Event Lanjutan (Admin)
            'view attendance',
            'export attendance',
            'export event attendees',
            'scan attendance',
            'present qr-code',
            'manage static qrs',
        ];

        $userPermissions = [
            'join activities',
            'view activities',
        ];

        foreach ([...$permissions, ...$userPermissions] as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole->syncPermissions(Permission::all());
        $userRole->syncPermissions($userPermissions);

        $this->seedAdmin($adminRole);

        if (app()->environment('local')) {
            $demo = User::firstOrCreate(
                ['email' => 'pengguna@example.com'],
                [
                    'username' => 'pengguna',
                    'name' => 'Pengguna Demo',
                    'password' => Hash::make('password'),
                ],
            );
            $demo->assignRole($userRole);
        }
    }

    /**
     * Create the administrator from environment values instead of hard-coded
     * credentials. In local environments a weak default is used for convenience;
     * everywhere else the seeder skips it unless SEED_ADMIN_PASSWORD is set.
     */
    private function seedAdmin(Role $adminRole): void
    {
        $password = env('SEED_ADMIN_PASSWORD');

        if (blank($password)) {
            if (! app()->environment('local')) {
                $this->command?->warn('Skipping admin user: set SEED_ADMIN_PASSWORD to create one.');

                return;
            }

            $password = 'password';
            $this->command?->warn('SEED_ADMIN_PASSWORD not set, using the local default password.');
        }

        $admin = User::firstOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'admin@example.com')],
            [
                'username' => env('SEED_ADMIN_USERNAME', 'admin'),
                'name' => env('SEED_ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($password),
            ],
        );

        $admin->assignRole($adminRole);
    }
}
