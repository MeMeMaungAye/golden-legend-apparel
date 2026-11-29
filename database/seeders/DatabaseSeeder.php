<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gla.com'],
            [
                'name'     => 'GLA Admin',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'member@gla.com'],
            [
                'name'            => 'Mee Mee Maung Aye',
                'password'        => Hash::make('member123'),
                'role'            => 'user',
                'phone'           => '+95 9 123456789',
                'preferred_style' => 'Smart Casual',
                'size_preference' => 'L',
            ]
        );

        // ProductSeeder ထဲမှာ Code ရှိရင် အောက်က Line ကို Comment ဖြုတ်ပြီး သုံးနိုင်ပါတယ်
        // $this->call(ProductSeeder::class);
    }
}