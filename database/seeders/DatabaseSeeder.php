<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Kirana',
            'username' => 'kirana',
            'email' => 'kirana@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('kirana123'),
        ]);

        // user that can only edit products
        User::create([
            'name' => 'Editor Produk',
            'username' => 'editor',
            'email' => 'editor@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('editor123'),
            'can_edit_products' => true,
        ]);

        $this->call(ProductSeeder::class);
    }
}
