<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Order;
use App\Models\Menu;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        // Sales Today
        $salesToday = Transaction::whereDate('created_at', today())
            ->where('status', 'paid')
            ->sum('total');

        // Sales Yesterday
        $salesYesterday = Transaction::whereDate('created_at', Carbon::yesterday())
            ->where('status', 'paid')
            ->sum('total');

        // Calculate percentage change
        $salesChange = $salesYesterday > 0
            ? (($salesToday - $salesYesterday) / $salesYesterday) * 100
            : 0;

        // Total Transactions Today
        $transactionsToday = Transaction::whereDate('created_at', today())
            ->where('status', 'paid')
            ->count();

        // Tables Statistics
        $totalTables = Table::count();
        $occupiedTables = Table::where('status', 'occupied')->count();
        $availableTables = Table::where('status', 'available')->count();

        // Best Selling Menu Today
        $bestSeller = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->whereDate('orders.created_at', today())
            ->select('menus.name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_qty')
            ->first();

        // Recent Orders (Last 10)
        $recentOrders = Order::with(['table', 'waiter'])
            ->latest()
            ->limit(10)
            ->get();

        // Total Users
        $totalUsers = User::count();

        // Total Menus
        $totalMenus = Menu::count();

        return view('dashboard.admin', compact(
            'salesToday',
            'salesChange',
            'transactionsToday',
            'totalTables',
            'occupiedTables',
            'availableTables',
            'bestSeller',
            'recentOrders',
            'totalUsers',
            'totalMenus'
        ));
    }

    public function kasir()
    {
        // Transactions Today
        $transactionsToday = Transaction::whereDate('created_at', today())
            ->where('status', 'paid')
            ->count();

        // Sales Today
        $salesToday = Transaction::whereDate('created_at', today())
            ->where('status', 'paid')
            ->sum('total');

        // Active Orders (Ready/Served but not paid)
        $activeOrders = Order::whereIn('status', ['ready', 'served'])
            ->whereDoesntHave('transaction', function($query) {
                $query->where('status', 'paid');
            })
            ->count();

        // Recent Transactions
        $recentTransactions = Transaction::with(['order.table', 'cashier'])
            ->where('cashier_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.kasir', compact(
            'transactionsToday',
            'salesToday',
            'activeOrders',
            'recentTransactions'
        ));
    }

    public function waiter()
    {
        // Tables Statistics
        $availableTables = Table::where('status', 'available')->count();
        $occupiedTables = Table::where('status', 'occupied')->count();

        // Active Orders (by this waiter)
        $activeOrders = Order::where('waiter_id', auth()->id())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        // Orders Ready to Serve
        $readyOrders = Order::where('waiter_id', auth()->id())
            ->where('status', 'ready')
            ->count();

        // All Tables with Status
        $tables = Table::orderBy('table_number')->get();

        // My Recent Orders
        $myOrders = Order::with(['table'])
            ->where('waiter_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.waiter', compact(
            'availableTables',
            'occupiedTables',
            'activeOrders',
            'readyOrders',
            'tables',
            'myOrders'
        ));
    }

    public function kitchen()
    {
        // New Orders (Pending/Confirmed)
        $newOrders = Order::whereIn('status', ['pending', 'confirmed'])
            ->count();

        // Cooking Orders
        $cookingOrders = Order::where('status', 'cooking')
            ->count();

        // Ready Orders
        $readyOrders = Order::where('status', 'ready')
            ->count();

        // Today's Completed Orders
        $completedToday = Order::whereDate('completed_at', today())
            ->where('status', 'completed')
            ->count();

        return view('dashboard.kitchen', compact(
            'newOrders',
            'cookingOrders',
            'readyOrders',
            'completedToday'
        ));
    }
}
