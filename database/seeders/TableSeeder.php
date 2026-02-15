<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            // Indoor Tables
            ['table_number' => '1', 'capacity' => 2, 'status' => 'available', 'location' => 'Indoor'],
            ['table_number' => '2', 'capacity' => 4, 'status' => 'available', 'location' => 'Indoor'],
            ['table_number' => '3', 'capacity' => 4, 'status' => 'occupied', 'location' => 'Indoor'],
            ['table_number' => '4', 'capacity' => 6, 'status' => 'available', 'location' => 'Indoor'],
            ['table_number' => '5', 'capacity' => 2, 'status' => 'occupied', 'location' => 'Indoor'],
            ['table_number' => '6', 'capacity' => 4, 'status' => 'available', 'location' => 'Indoor'],
            ['table_number' => '7', 'capacity' => 4, 'status' => 'reserved', 'location' => 'Indoor'],
            ['table_number' => '8', 'capacity' => 8, 'status' => 'available', 'location' => 'Indoor'],

            // Outdoor Tables
            ['table_number' => '9', 'capacity' => 4, 'status' => 'available', 'location' => 'Outdoor'],
            ['table_number' => '10', 'capacity' => 4, 'status' => 'available', 'location' => 'Outdoor'],
            ['table_number' => '11', 'capacity' => 6, 'status' => 'occupied', 'location' => 'Outdoor'],
            ['table_number' => '12', 'capacity' => 6, 'status' => 'available', 'location' => 'Outdoor'],

            // VIP Tables
            ['table_number' => 'VIP-1', 'capacity' => 8, 'status' => 'available', 'location' => 'VIP'],
            ['table_number' => 'VIP-2', 'capacity' => 10, 'status' => 'reserved', 'location' => 'VIP'],
        ];

        foreach ($tables as $table) {
            Table::create($table);
        }
    }
}
