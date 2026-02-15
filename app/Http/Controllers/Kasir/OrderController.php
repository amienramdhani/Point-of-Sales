<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    // List semua order
    public function index()
    {
        $orders = Order::with(['table', 'waiter', 'items'])
            ->latest()
            ->paginate(10);

        $activeOrders = Order::whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        return view('kasir.orders.index', compact('orders', 'activeOrders'));
    }

    // Form create - Step 1: Pilih Meja
    public function create()
    {
        $tables = Table::where('is_active', true)
            ->where('status', 'available')
            ->orderBy('table_number')
            ->get();

        // PERBAIKAN: Tidak perlu load categories di sini
        // Karena categories akan di-load di selectMenu()
        return view('kasir.orders.create', compact('tables'));
    }

    // Step 2: Pilih Menu
    public function selectMenu(Request $request)
    {
        // PERBAIKAN: Validasi berbeda untuk dine_in dan take_away
        $request->validate([
            'order_type' => 'required|in:dine_in,take_away',
            'table_id' => 'required_if:order_type,dine_in|nullable|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_count' => 'required|integer|min:1',
        ]);

        // PERBAIKAN: Handle table untuk dine_in dan take_away
        $table = null;
        if ($request->order_type === 'dine_in' && $request->table_id) {
            $table = Table::findOrFail($request->table_id);

            // Cek apakah meja sudah memiliki order aktif
            if ($table->currentOrder) {
                return redirect()->route('kasir.orders.show', $table->currentOrder)
                    ->with('info', 'Meja ini sudah memiliki pesanan aktif.');
            }
        }

        // Load categories dengan menus yang available
        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true)
                  ->orderBy('name');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        // Log untuk debugging
        Log::info('Categories loaded for kasir:', [
            'count' => $categories->count(),
            'categories' => $categories->pluck('name'),
            'order_type' => $request->order_type,
        ]);

        // Cek apakah ada categories dengan menus
        if ($categories->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Tidak ada kategori menu yang tersedia. Silakan hubungi administrator.');
        }

        // Cek apakah ada menu yang available
        $hasMenus = false;
        foreach ($categories as $category) {
            if ($category->menus->isNotEmpty()) {
                $hasMenus = true;
                break;
            }
        }

        if (!$hasMenus) {
            return redirect()->back()
                ->with('warning', 'Tidak ada menu yang tersedia saat ini. Silakan hubungi administrator.');
        }

        // Pass request as object
        return view('kasir.orders.select-menu', [
            'table' => $table, // Bisa null untuk take_away
            'categories' => $categories,
            'request' => (object) [
                'order_type' => $request->order_type,
                'customer_name' => $request->customer_name,
                'customer_count' => $request->customer_count,
                'table_id' => $request->table_id
            ]
        ]);
    }

    // Store order baru
    public function store(Request $request)
    {
        // PERBAIKAN: Validasi yang benar
        $request->validate([
            'order_type' => 'required|in:dine_in,take_away',
            'table_id' => 'required_if:order_type,dine_in|nullable|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_count' => 'required|integer|min:1',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
        ]);

        // Validasi tambahan - cek apakah menu available
        foreach ($request->items as $item) {
            $menu = Menu::find($item['menu_id']);
            if (!$menu || !$menu->is_available) {
                return redirect()->back()
                    ->with('error', 'Menu "' . ($menu->name ?? 'Unknown') . '" tidak tersedia.')
                    ->withInput();
            }
        }

        DB::beginTransaction();
        try {
            // PERBAIKAN: Handle table_id untuk take_away (bisa null)
            $orderData = [
                'order_type' => $request->order_type,
                'table_id' => $request->order_type === 'dine_in' ? $request->table_id : null,
                'waiter_id' => auth()->id(), // Kasir sebagai waiter
                'customer_name' => $request->customer_name,
                'customer_count' => $request->customer_count,
                'status' => 'confirmed', // Langsung confirmed karena dari kasir
                'payment_status' => 'unpaid', // Default unpaid
                'notes' => $request->notes,
            ];

            // Buat order
            $order = Order::create($orderData);

            // Buat order items
            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->menu_id = $menu->id;
                $orderItem->quantity = $item['quantity'];
                $orderItem->price = $menu->price;
                $orderItem->notes = $item['notes'] ?? null;

                // Cek apakah kolom status ada
                if (\Schema::hasColumn('order_items', 'status')) {
                    $orderItem->status = 'pending';
                }

                $orderItem->save();
            }

            // Calculate total
            $order->calculateTotal();

            // PERBAIKAN: Update status meja (hanya untuk dine in)
            if ($request->order_type === 'dine_in' && $request->table_id) {
                $table = Table::find($request->table_id);
                if ($table) {
                    $table->update(['status' => 'occupied']);
                }
            }

            DB::commit();

            // PERBAIKAN: Log yang benar
            Log::info('Order created successfully by kasir:', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'order_type' => $order->order_type,
                'table_number' => $request->order_type === 'dine_in' && $request->table_id
                    ? Table::find($request->table_id)->table_number ?? 'N/A'
                    : 'Take Away',
            ]);

            // Redirect langsung ke payment jika checkbox "langsung bayar" dicentang
            if ($request->has('pay_now') && $request->pay_now) {
                return redirect()->route('kasir.transactions.create', $order)
                    ->with('success', 'Pesanan berhasil dibuat! Silakan proses pembayaran.');
            }

            return redirect()->route('kasir.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create order:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Gagal membuat pesanan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Show order detail
    public function show(Order $order)
    {
        $order->load(['table', 'waiter', 'items.menu.category']);

        return view('kasir.orders.show', compact('order'));
    }

    // Update status order
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cooking,ready,served,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        // PERBAIKAN: Hanya update status meja jika dine_in
        if ($request->status === 'completed' && $order->isPaid()) {
            if ($order->order_type === 'dine_in' && $order->table) {
                $order->table->update(['status' => 'available']);
            }
            $order->update(['completed_at' => now()]);
        } elseif ($request->status === 'cancelled') {
            if ($order->order_type === 'dine_in' && $order->table) {
                $order->table->update(['status' => 'available']);
            }
            $order->update(['completed_at' => now()]);
        }

        return redirect()->back()
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // Edit order
    public function edit(Order $order)
    {
        // Tidak bisa edit order yang sudah completed atau cancelled
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return redirect()->route('kasir.orders.show', $order)
                ->with('error', 'Order yang sudah selesai tidak dapat diedit!');
        }

        // Tidak bisa edit order yang sudah dibayar
        if ($order->isPaid()) {
            return redirect()->route('kasir.orders.show', $order)
                ->with('error', 'Order yang sudah dibayar tidak dapat diedit! Silakan refund terlebih dahulu.');
        }

        $order->load(['table', 'items.menu']);

        // Load categories dengan menus yang available
        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true)
                  ->orderBy('name');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        return view('kasir.orders.edit', compact('order', 'categories'));
    }

    // Update order
    public function update(Request $request, Order $order)
    {
        // Validasi
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'customer_name' => 'nullable|string|max:255',
            'customer_count' => 'required|integer|min:1',
        ]);

        // Cek apakah order masih bisa diedit
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return redirect()->route('kasir.orders.show', $order)
                ->with('error', 'Order yang sudah selesai tidak dapat diedit!');
        }

        if ($order->isPaid()) {
            return redirect()->route('kasir.orders.show', $order)
                ->with('error', 'Order yang sudah dibayar tidak dapat diedit!');
        }

        // Validasi menu available
        foreach ($request->items as $item) {
            $menu = Menu::find($item['menu_id']);
            if (!$menu || !$menu->is_available) {
                return redirect()->back()
                    ->with('error', 'Menu "' . ($menu->name ?? 'Unknown') . '" tidak tersedia.')
                    ->withInput();
            }
        }

        DB::beginTransaction();
        try {
            // Hapus item lama
            $order->items()->delete();

            // Tambah item baru
            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->menu_id = $menu->id;
                $orderItem->quantity = $item['quantity'];
                $orderItem->price = $menu->price;
                $orderItem->notes = $item['notes'] ?? null;

                if (\Schema::hasColumn('order_items', 'status')) {
                    $orderItem->status = 'pending';
                }

                $orderItem->save();
            }

            // Update order info
            $order->update([
                'customer_name' => $request->customer_name,
                'customer_count' => $request->customer_count,
                'notes' => $request->notes,
            ]);

            // Recalculate total
            $order->calculateTotal();

            DB::commit();

            Log::info('Order updated successfully by kasir:', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return redirect()->route('kasir.orders.show', $order)
                ->with('success', 'Pesanan berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update order:', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Gagal memperbarui pesanan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Delete/Cancel order
    public function destroy(Order $order)
    {
        // Hanya bisa cancel order yang belum dibayar
        if ($order->isPaid()) {
            return redirect()->back()
                ->with('error', 'Order yang sudah dibayar tidak dapat dibatalkan! Silakan refund terlebih dahulu.');
        }

        // Hanya bisa cancel order yang belum completed
        if ($order->status === 'completed') {
            return redirect()->back()
                ->with('error', 'Order yang sudah selesai tidak dapat dibatalkan!');
        }

        DB::beginTransaction();
        try {
            // Update status meja jika dine_in
            if ($order->order_type === 'dine_in' && $order->table) {
                $order->table->update(['status' => 'available']);
            }

            // Update status order
            $order->update([
                'status' => 'cancelled',
                'completed_at' => now()
            ]);

            DB::commit();

            return redirect()->route('kasir.orders.index')
                ->with('success', 'Pesanan berhasil dibatalkan!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }
}
