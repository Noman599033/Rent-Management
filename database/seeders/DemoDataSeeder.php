<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Example Property
        $prop = Property::create([
            'property_type_id' => 1, // House
            'property_code' => 'R-06',
            'address' => '0466, Shibrampur, Pabna'
        ]);

        // Example Room
        $room = Room::create([
            'property_id' => $prop->id,
            'room_name' => 'Unit # 0466',
            'rent_amount' => 2130,
            'utility_bill' => 0,
            'internet_bill' => 0
        ]);

        // Example Tenant
        Tenant::create([
            'room_id' => $room->id,
            'name' => 'Shajim',
            'phone' => '01775908989',
            'advance_amount' => 0,
            'previous_due' => 615,
            'move_in_date' => '2025-02-18',
            'is_active' => true
        ]);
    }
}
