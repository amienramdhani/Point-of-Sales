<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // List semua transaksi
    public function index(Request $request)
    {
        $query = Transaction::with(['order.table', 'cashier']);

        // Filter by date
        if ($request->has('date') && $request->date) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter by payment method
        if ($request->has('payment_method') && $request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }

        $transactions = $query->latest()->paginate(15);

        // Stats
        $todayTotal = Transaction::whereDate('created_at', today())
            ->where('status', 'paid')
            ->sum('total');

        $todayCount = Transaction::whereDate('created_at', today())
            ->where('status', 'paid')
            ->count();

        return view('kasir.transactions.index', compact('transactions', 'todayTotal', 'todayCount'));
    }

    // List order yang siap dibayar
    public function pendingOrders()
    {
        $orders = Order::with(['table', 'waiter', 'items.menu', 'transaction'])
            ->whereIn('status', ['ready', 'served'])
            ->latest()
            ->get();

        return view('kasir.transactions.pending-orders', compact('orders'));
    }

    // Form create transaction
    public function create(Order $order)
    {
        // Cek apakah order sudah dibayar
        if ($order->transaction && $order->transaction->status === 'paid') {
            return redirect()->route('kasir.transactions.index')
                ->with('error', 'Order ini sudah dibayar!');
        }

        $order->load(['table', 'waiter', 'items.menu']);

        return view('kasir.transactions.create', compact('order'));
    }

    // Store transaction
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,debit,credit,qris,transfer',
            'paid_amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:amount,percentage',
            'service_charge' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'payment_proof' => 'nullable|string',
        ]);

        // Cek apakah order sudah dibayar
        if ($order->transaction && $order->transaction->status === 'paid') {
            return redirect()->route('kasir.transactions.index')
                ->with('error', 'Order ini sudah dibayar!');
        }

        DB::beginTransaction();
        try {
            $subtotal = $order->subtotal;
            $tax = $order->tax;
            $serviceCharge = $request->service_charge ?? 0;

            // Calculate discount berdasarkan tipe
            $discountType = $request->discount_type ?? 'amount';
            $discountValue = $request->discount ?? 0;

            if ($discountType === 'percentage') {
                $discountAmount = ($subtotal * $discountValue) / 100;
            } else {
                $discountAmount = $discountValue;
            }
            $total = $subtotal + $tax + $serviceCharge - $discountAmount;
            $paidAmount = $request->paid_amount;
            $changeAmount = $paidAmount - $total;

            // Validasi pembayaran cukup
             if ($request->payment_method === 'cash' && $paidAmount < $total) {
                return redirect()->back()
                    ->with('error', 'Jumlah pembayaran kurang!')
                    ->withInput();
            }

            // Buat atau update transaction
            $transaction = Transaction::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'cashier_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'discount' => $discountValue,
                    'discount_type' => $discountType,
                    'service_charge' => $serviceCharge,
                    'total' => $total,
                    'payment_method' => $request->payment_method,
                    'paid_amount' => $request->payment_method === 'cash' ? $paidAmount : $total,
                    'change_amount' => $request->payment_method === 'cash' ? $changeAmount : 0,
                    'payment_proof' => $request->payment_proof,
                    'status' => 'paid',
                    'notes' => $request->notes,
                    'paid_at' => now(),
                ]
            );

            // Update order status HANYA jika sudah served
            if ($order->status === 'served') {
                $order->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

                // Update table status hanya jika order completed dan dine in
                if ($order->order_type === 'dine_in' && $order->table_id) {
                    $order->table->update(['status' => 'available']);
                }
            }

            DB::commit();

            return redirect()->route('kasir.transactions.show', $transaction)
                ->with('success', 'Pembayaran berhasil! Order akan diproses kitchen.')
                ->with('auto_print', true); // Flag untuk auto print

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memproses transaksi: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Show transaction detail
    public function show(Transaction $transaction)
    {
        $transaction->load(['order.table', 'order.items.menu', 'cashier']);

        return view('kasir.transactions.show', compact('transaction'));
    }

    // Print receipt
    public function print(Transaction $transaction)
    {
        $transaction->load(['order.table', 'order.items.menu', 'cashier']);

        $pdf = Pdf::loadView('kasir.transactions.receipt', compact('transaction'));

        // Enable options
        $pdf->setOption('isRemoteEnabled', true);
        $pdf->setOption('isPhpEnabled', true);

        // Set ukuran kertas 58mm x 297mm
        // 58mm = 164.41 point, 297mm = 841.89 point
        $pdf->setPaper([0, 0, 164.41, 841.89], 'portrait');

        return $pdf->download('receipt-' . $transaction->transaction_number . '.pdf');
    }

    // Cancel transaction
    public function cancel(Transaction $transaction)
    {
        if ($transaction->status === 'paid') {
            return redirect()->back()
                ->with('error', 'Transaksi yang sudah dibayar tidak dapat dibatalkan!');
        }

        $transaction->update(['status' => 'cancelled']);
        $transaction->order->update(['status' => 'cancelled']);

        return redirect()->route('kasir.transactions.index')
            ->with('success', 'Transaksi berhasil dibatalkan.');
    }
}
