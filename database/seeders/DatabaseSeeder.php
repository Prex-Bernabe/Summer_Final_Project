<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * SUBO HOTEL - Master seeder.
     * If your project already has a DatabaseSeeder with other calls in it
     * (e.g. your own User factory), just add the three lines below into
     * your existing run() method instead of overwriting the whole file.
     *
     * Order matters: Categories before Products (products belong to a
     * category), Admin user can run any time.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
