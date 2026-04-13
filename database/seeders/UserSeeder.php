<?php

namespace Database\Seeders;

use App\Models\Company;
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
        $companies = Company::all();

        User::factory()->count(5)->create()->each(function ($user) use ($companies) {
            if ($companies->isNotEmpty()) {
                $user->company()->associate($companies->random());
                $user->save();
            }
        });

        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
        ]);
    }
}

