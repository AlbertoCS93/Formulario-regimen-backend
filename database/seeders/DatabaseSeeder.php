<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Sistemas',
        //     'email' => 'sistemas@control010.com',
        //     'password' => Hash::make('515t3M45'), 
        // ]);

        // User::factory()->create([
        //     'name' => 'Humberto Hernandez',
        //     'email' => 'humberto.hernandez@control010.com',
        //     'password' => Hash::make('humbert02026'), 
        // ]);

        User::factory()->create([
            'name' => 'Samuel',
            'email' => 'samuel@control010.com',
            'password' => Hash::make('s4mU3L'), 
        ]);
    }
}
