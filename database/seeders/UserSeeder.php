<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $masterRole = Role::where('name', 'Master')->first();

        User::firstOrCreate(['email' => 'master@example.com'], [
            'username' => 'MasterUser',
            'password' => bcrypt('password'), // Change this in production
            'role_id' => $masterRole->id,
        ]);
    }
}