<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OwnerAdminSeeder::class,
            DemoStaffSeeder::class,
            PlumberCatalogSeeder::class,
            CatalogUnitsSizesSeeder::class,
        ]);
    }
}
