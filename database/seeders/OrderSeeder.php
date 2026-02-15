<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\Menu;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $waiter = User::role('waiter')->first();

        if (!$waiter) {
            $this->command->warn('No waiter found. Skipping order seeder.');
            return;
        }

        // Order 1 - Pending
        $table1 = Table::where('table_number', '3')->first();
        if ($table1) {
            $table1->update(['status' => 'occupied']);

            $order1 = Order::create([
                'table_id' => $table1->id,
                'waiter_id' => $waiter->id,
                'customer_name' => 'John Doe',
                'customer_count' => 2,
                'status' => 'pending',
            ]);

            $menu1 = Menu::where('name', 'Nasi Goreng Spesial')->first();
            $menu2 = Menu::where('name', 'Es Teh Manis')->first();

            if ($menu1) {
                OrderItem::create([
                    'order_id' => $order1->id,
                    'menu_id' => $menu1->id,
                    'quantity' => 2,
                    'price' => $menu1->price,
                    'status' => 'pending',
                ]);
            }

            if ($menu2) {
                OrderItem::create([
                    'order_id' => $order1->id,
                    'menu_id' => $menu2->id,
                    'quantity' => 2,
                    'price' => $menu2->price,
                    'status' => 'pending',
                ]);
            }

            $order1->calculateTotal();
        }

        // Order 2 - Cooking
        $table2 = Table::where('table_number', '5')->first();
        if ($table2) {
            $table2->update(['status' => 'occupied']);

            $order2 = Order::create([
                'table_id' => $table2->id,
                'waiter_id' => $waiter->id,
                'customer_name' => 'Jane Smith',
                'customer_count' => 4,
                'status' => 'cooking',
            ]);

            $menu3 = Menu::where('name', 'Ayam Bakar Madu')->first();
            $menu4 = Menu::where('name', 'Kopi Susu')->first();

            if ($menu3) {
                OrderItem::create([
                    'order_id' => $order2->id,
                    'menu_id' => $menu3->id,
                    'quantity' => 4,
                    'price' => $menu3->price,
                    'status' => 'cooking',
                ]);
            }

            if ($menu4) {
                OrderItem::create([
                    'order_id' => $order2->id,
                    'menu_id' => $menu4->id,
                    'quantity' => 4,
                    'price' => $menu4->price,
                    'status' => 'cooking',
                ]);
            }

            $order2->calculateTotal();
        }

        // Order 3 - Ready
        $table3 = Table::where('table_number', '11')->first();
        if ($table3) {
            $table3->update(['status' => 'occupied']);

            $order3 = Order::create([
                'table_id' => $table3->id,
                'waiter_id' => $waiter->id,
                'customer_name' => 'Bob Johnson',
                'customer_count' => 6,
                'status' => 'ready',
            ]);

            $menu5 = Menu::where('name', 'Sate Ayam')->first();
            $menu6 = Menu::where('name', 'Es Jeruk')->first();

            if ($menu5) {
                OrderItem::create([
                    'order_id' => $order3->id,
                    'menu_id' => $menu5->id,
                    'quantity' => 3,
                    'price' => $menu5->price,
                    'status' => 'ready',
                ]);
            }

            if ($menu6) {
                OrderItem::create([
                    'order_id' => $order3->id,
                    'menu_id' => $menu6->id,
                    'quantity' => 6,
                    'price' => $menu6->price,
                    'status' => 'ready',
                ]);
            }

            $order3->calculateTotal();
        }
    }
}
