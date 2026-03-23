<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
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
            ['email' => 'admin@shoehub.test'],
            ['name' => 'Admin User', 'password' => Hash::make('password123'), 'role' => User::ROLE_ADMIN, 'is_active' => true]
        );

        User::updateOrCreate(
            ['email' => 'seller@shoehub.test'],
            ['name' => 'Seller User', 'password' => Hash::make('password123'), 'role' => User::ROLE_SELLER, 'is_active' => true]
        );

        User::updateOrCreate(
            ['email' => 'customer@shoehub.test'],
            ['name' => 'Customer User', 'password' => Hash::make('password123'), 'role' => User::ROLE_CUSTOMER, 'is_active' => true]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'cod'],
            ['name' => 'Cash on Delivery', 'is_enabled' => true],
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'stripe_sandbox'],
            ['name' => 'Stripe Sandbox', 'is_enabled' => true],
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'paymongo_sandbox'],
            ['name' => 'PayMongo Sandbox', 'is_enabled' => true],
        );
    }
}
