<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Lamine',
            'email'=> 'lamine.azinakou@paymetrust.net',
            'password' => Hash::make('lamine.azinakou@paymetrust.net')
        ]);
    }
}
