<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin_role = Role::where('name', 'Administrador')->first();
        $supervisor_role = Role::where('name', 'Supervisor')->first();
        $operator_role = Role::where('name', 'Operador de Almacén')->first();

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@kardex.com',
            'password' => Hash::make('password'),
            'role_id' => $admin_role->id,
        ]);

        User::create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@kardex.com',
            'password' => Hash::make('password'),
            'role_id' => $supervisor_role->id,
        ]);

        User::create([
            'name' => 'Operator User',
            'email' => 'operator@kardex.com',
            'password' => Hash::make('password'),
            'role_id' => $operator_role->id,
        ]);
    }
}
