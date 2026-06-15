<?php
// database/seeders/UserSeeder.php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@carhubbd.com',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Seller User
        User::create([
            'name' => 'Karim Seller',
            'email' => 'seller@carhubbd.com',
            'password' => Hash::make('Seller@123'),
            'role' => 'seller',
            'email_verified_at' => now(),
        ]);

        // Buyer User
        User::create([
            'name' => 'Rahim Buyer',
            'email' => 'buyer@carhubbd.com',
            'password' => Hash::make('Buyer@123'),
            'role' => 'buyer',
            'email_verified_at' => now(),
        ]);

        // Extra random buyers (factory দিয়ে)
        User::factory()->count(5)->create([
            'role' => 'buyer',
        ]);
    }
}