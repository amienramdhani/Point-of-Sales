<?php

namespace App\Http\Controllers\Waiter;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\Menu;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'waiter', 'items', 'transaction'])
            ->latest()
            ->paginate(10);

        $myActiveOrders = Order::where('waiter_id', auth()->id())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        $totalActiveOrders = Order::whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        return view('waiter.orders.index', compact('orders', 'myActiveOrders', 'totalActiveOrders'));
    }

    // NEW: AJAX endpoint untuk polling order detail
    public function getOrderData(Order $order)
    {
        $order->load(['table', 'waiter', 'items.menu.category', 'transaction']);

        return response()->json([
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'created_at' => $order->created_at->format('d F Y, H:i'),
                'table' => [
                    'table_number' => $order->table->table_number,
                    'location' => $order->table->location,
                ],
                'customer_name' => $order->customer_name ?? '-',
                'customer_count' => $order->customer_count,
                'waiter' => [
                    'name' => $order->waiter->name,
                ],
                'notes' => $order->notes,
                'items' => $order->items->map(function($item) {
                    return [
                        'id' => $item->id,
                        'menu_name' => $item->menu->name,
                        'menu_image' => $item->menu->image_url,
                        'category_name' => $item->menu->category->name,
                        'quantity' => $item->quantity,
                        'price' => $item->formatted_price,
                        'subtotal' => $item->formatted_subtotal,
                        'notes' => $item->notes,
                        'status' => $item->status,
                    ];
                }),
                'subtotal' => $order->formatted_subtotal,
                'tax' => number_format($order->tax, 0, ',', '.'),
                'discount' => number_format($order->discount, 0, ',', '.'),
                'total' => $order->formatted_total,
                'is_paid' => $order->isPaid(),
                'transaction' => $order->transaction ? [
                    'status' => $order->transaction->status,
                    'payment_method' => $order->transaction->payment_method_label,
                    'paid_at' => $order->transaction->paid_at ? $order->transaction->paid_at->format('d/m/Y H:i') : null,
                ] : null,
            ]
        ]);
    }

    public function create()
    {
        $tables = Table::where('is_active', true)
            ->where('status', 'available')
            ->orderBy('table_number')
            ->get();

        return view('waiter.orders.create', compact('tables'));
    }

    public function selectMenu(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_count' => 'required|integer|min:1',
        ]);

        $table = Table::findOrFail($request->table_id);

        if ($table->currentOrder) {
            return redirect()->route('waiter.orders.edit', $table->currentOrder)
                ->with('info', 'Meja ini sudah memiliki pesanan aktif. Anda dapat menambah item.');
        }

        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true)
                  ->orderBy('name');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        Log::info('Categories loaded:', [
            'count' => $categories->count(),
            'categories' => $categories->pluck('name'),
            'menus_per_category' => $categories->map(function($cat) {
                return [
                    'category' => $cat->name,
                    'menus_count' => $cat->menus->count(),
                    'menus' => $cat->menus->pluck('name')
                ];
            })
        ]);

        if ($categories->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Tidak ada kategori menu yang tersedia. Silakan hubungi administrator.');
        }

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

        return view('waiter.orders.select-menu', [
            'table' => $table,
            'categories' => $categories,
            'request' => (object) [
                'customer_name' => $request->customer_name,
                'customer_count' => $request->customer_count,
                'table_id' => $request->table_id
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_count' => 'required|integer|min:1',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
        ]);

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
            $order = Order::create([
                'table_id' => $request->table_id,
                'waiter_id' => auth()->id(),
                'customer_name' => $request->customer_name,
                'customer_count' => $request->customer_count,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'notes' => $item['notes'] ?? null,
                    'status' => 'pending',
                ]);
            }

            $order->calculateTotal();

            $table = Table::findOrFail($request->table_id);
            $table->update(['status' => 'occupied']);

            DB::commit();

            Log::info('Order created successfully:', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'table' => $table->table_number,
                'items_count' => count($request->items)
            ]);

            return redirect()->route('waiter.orders.show', $order)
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

    public function show(Order $order)
    {
        $order->load(['table', 'waiter', 'items.menu.category', 'transaction']);
        return view('waiter.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return redirect()->route('waiter.orders.show', $order)
                ->with('error', 'Order yang sudah selesai tidak dapat diedit!');
        }

        $order->load(['table', 'items.menu']);

        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true)
                  ->orderBy('name');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        return view('waiter.orders.edit', compact('order', 'categories'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $order->items()->delete();

            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'notes' => $item['notes'] ?? null,
                    'status' => 'pending',
                ]);
            }

            $order->update([
                'customer_name' => $request->customer_name,
                'customer_count' => $request->customer_count,
                'notes' => $request->notes,
            ]);

            $order->calculateTotal();

            DB::commit();

            return redirect()->route('waiter.orders.show', $order)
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

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cooking,ready,served,completed,cancelled',
        ]);

        // PERBAIKAN: Validasi status transition
        $allowedTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['cooking', 'cancelled'],
            'cooking' => ['ready', 'cancelled'],
            'ready' => ['served', 'cancelled'],
            'served' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        $currentStatus = $order->status;
        $newStatus = $request->status;

        // Check if transition is allowed
        if (!in_array($newStatus, $allowedTransitions[$currentStatus])) {
            return response()->json([
                'success' => false,
                'message' => 'Transisi status tidak diperbolehkan dari ' . $currentStatus . ' ke ' . $newStatus
            ], 422);
        }

        // Update order status
        $order->update(['status' => $newStatus]);

        // Update all items status
        $order->items()->update(['status' => $newStatus]);

        // Jika order completed atau cancelled, update status meja
        if (in_array($newStatus, ['completed', 'cancelled'])) {
            $order->table->update(['status' => 'available']);
            $order->update(['completed_at' => now()]);
        }

        // Auto complete jika sudah served dan sudah bayar
        if ($newStatus === 'served' && $order->isPaid()) {
            $order->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);
            $order->table->update(['status' => 'available']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diperbarui!',
            'new_status' => $newStatus
        ]);
    }

    public function destroy(Order $order)
    {
        if ($order->waiter_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Hanya pesanan dengan status pending yang dapat dihapus!');
        }

        $order->table->update(['status' => 'available']);
        $order->delete();

        return redirect()->route('waiter.orders.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }

    public function print(Order $order)
    {
        if ($order->waiter_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $order->load(['table', 'waiter', 'items.menu.category']);

        $pdf = Pdf::loadView('waiter.orders.print', compact('order'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('order-' . $order->order_number . '.pdf');
    }
}
