<?php

namespace Database\Seeders;

use App\Models\PropertyType;
use Illuminate\Database\Seeder;

class PropertyTypeSeeder extends Seeder
{
    public function run(): void
    {
        PropertyType::create(['name' => 'House']);
        PropertyType::create(['name' => 'Shop (City)']);
        PropertyType::create(['name' => 'Shop (Urban)']);
    }
}
