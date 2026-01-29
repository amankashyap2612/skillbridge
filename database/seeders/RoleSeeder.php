<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $guard = 'web';

        /*
        |--------------------------------------------------------------------------
        | Create Roles
        |--------------------------------------------------------------------------
        */
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => $guard,
        ]);

        $counsellorRole = Role::firstOrCreate([
            'name' => 'counsellor',
            'guard_name' => $guard,
        ]);

        $teacherRole = Role::firstOrCreate([
            'name' => 'teacher',
            'guard_name' => $guard,
        ]);

        $userRole = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => $guard,
        ]);
 

        // Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('123456'),
            ]
        );
        $admin->assignRole($adminRole);

        // Counsellor User
        $counsellor = User::firstOrCreate(
            ['email' => 'counsellor@gmail.com'],
            [
                'name' => 'Counsellor User',
                'password' => Hash::make('123456'),
            ]
        );
        $counsellor->assignRole($counsellorRole);

        // Digital Marketing User
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@gmail.com'],
            [
                'name' => 'Digital Marketing User',
                'password' => Hash::make('123456'),
            ]
        );
        $teacher->assignRole($teacherRole);

        // Normal User
        $user = User::firstOrCreate(
            ['email' => 'aman@gmail.com'],
            [
                'name' => 'Aman User',
                'password' => Hash::make('123456'),
            ]
        );
        $user->assignRole($userRole);
    }
}
