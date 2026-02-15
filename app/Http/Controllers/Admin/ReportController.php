<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
     public function index(Request $request)
    {
        // Default date range: today
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::today();

        // Summary Statistics
        $totalRevenue = Transaction::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->sum('total');

        $totalTransactions = Transaction::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->count();

        $totalOrders = Order::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->count();

        $avgTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Revenue by Payment Method
        $revenueByPayment = Transaction::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->select('payment_method', DB::raw('SUM(total) as total'))
            ->groupBy('payment_method')
            ->get();

        // Top Selling Items
        $topItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->whereBetween('orders.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->select('menus.name', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        // Revenue by Category
        $revenueByCategory = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->whereBetween('orders.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->select('categories.name', 'categories.icon', DB::raw('SUM(order_items.subtotal) as total'))
            ->groupBy('categories.id', 'categories.name', 'categories.icon')
            ->orderByDesc('total')
            ->get();

        // Daily Revenue (for chart)
        $dailyRevenue = Transaction::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.index', compact(
            'totalRevenue',
            'totalTransactions',
            'totalOrders',
            'avgTransaction',
            'revenueByPayment',
            'topItems',
            'revenueByCategory',
            'dailyRevenue',
            'startDate',
            'endDate'
        ));
    }

    public function sales(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::today();

        $transactions = Transaction::with(['order.table', 'cashier'])
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->latest()
            ->paginate(20);

        return view('admin.reports.sales', compact('transactions', 'startDate', 'endDate'));
    }

    public function menu(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::today();

        $menuPerformance = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->whereBetween('orders.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->select(
                'menus.id',
                'menus.name',
                'categories.name as category_name',
                'menus.price',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('menus.id', 'menus.name', 'categories.name', 'menus.price')
            ->orderByDesc('total_sold')
            ->paginate(20);

        return view('admin.reports.menu', compact('menuPerformance', 'startDate', 'endDate'));
    }

    public function exportPDF(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::today();

        // Get all data
        $totalRevenue = Transaction::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->sum('total');

        $totalTransactions = Transaction::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->count();

        $transactions = Transaction::with(['order.table', 'cashier'])
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->where('status', 'paid')
            ->latest()
            ->get();

        $topItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->whereBetween('orders.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->select('menus.name', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'totalRevenue',
            'totalTransactions',
            'transactions',
            'topItems',
            'startDate',
            'endDate'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.pdf');
    }
}
