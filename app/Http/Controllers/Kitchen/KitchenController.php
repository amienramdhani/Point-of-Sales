<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index()
    {
        $data = $this->getOrdersData();
        return view('kitchen.index', $data);
    }

    // AJAX endpoint untuk polling
    public function getOrders()
    {
        $data = $this->getOrdersData();

        return response()->json([
            'pending' => $data['pendingOrders'],
            'cooking' => $data['cookingOrders'],
            'ready' => $data['readyOrders'],
            'counts' => [
                'pending' => $data['pendingOrders']->count(),
                'cooking' => $data['cookingOrders']->count(),
                'ready' => $data['readyOrders']->count(),
            ]
        ]);
    }

    private function getOrdersData()
    {
        // Optimized query dengan eager loading untuk menghindari N+1
        $pendingOrders = Order::with(['table', 'items.menu', 'transaction'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest()
            ->get();

        $cookingOrders = Order::with(['table', 'items.menu', 'transaction'])
            ->where('status', 'cooking')
            ->latest()
            ->get();

        $readyOrders = Order::with(['table', 'items.menu', 'transaction'])
            ->where('status', 'ready')
            ->latest()
            ->get();

        return compact('pendingOrders', 'cookingOrders', 'readyOrders');
    }

   public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,cooking,ready,served',
        ]);

        try {
            $order->update(['status' => $request->status]);

            // Update semua items dalam order ke status yang sama
            $order->items()->update(['status' => $request->status]);

            // Auto complete jika sudah served dan sudah bayar
            if ($request->status === 'served' && $order->isPaid()) {
                $order->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
                $order->table->update(['status' => 'cleaning']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Status order berhasil diperbarui!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Kitchen update status error:', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal update status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateItemStatus(Request $request, OrderItem $item)
    {
        $request->validate([
            'status' => 'required|in:pending,cooking,ready,served',
        ]);

        $item->update(['status' => $request->status]);

        $order = $item->order;
        $allItemsReady = $order->items()->where('status', '!=', 'ready')->count() === 0;

        if ($allItemsReady && $order->status !== 'ready') {
            $order->update(['status' => 'ready']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status item diperbarui!'
        ]);
    }
}
