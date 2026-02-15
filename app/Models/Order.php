<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_number',
        'table_id',
        'order_type',
        'waiter_id',
        'customer_name',
        'customer_count',
        'status',
        'subtotal',
        'tax',
        'discount',
        'total',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    // Auto generate order number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . date('Ymd') . '-' . str_pad(Order::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    // Relasi
    public function table()
    {
        return $this->belongsTo(Table::class)->withDefault([
        'table_number' => 'Take Away',
        'capacity' => 0,
        'location' => '-',
        'status' => 'available',
        ]);
    }

    public function waiter()
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    // Accessor untuk status label
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => ['text' => 'Menunggu', 'color' => 'gray'],
            'confirmed' => ['text' => 'Dikonfirmasi', 'color' => 'blue'],
            'cooking' => ['text' => 'Dimasak', 'color' => 'yellow'],
            'ready' => ['text' => 'Siap Disajikan', 'color' => 'green'],
            'served' => ['text' => 'Disajikan', 'color' => 'indigo'],
            'completed' => ['text' => 'Selesai', 'color' => 'green'],
            'cancelled' => ['text' => 'Dibatalkan', 'color' => 'red'],
        ];

        return $labels[$this->status] ?? ['text' => 'Unknown', 'color' => 'gray'];
    }

    // Accessor untuk formatted total
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    // Method untuk calculate total
    public function calculateTotal()
    {
        $this->refresh(); // Refresh untuk get latest items
        $this->subtotal = $this->items->sum('subtotal');
        // $this->tax = $this->subtotal * 0.1; // PPN 10%
        $this->tax = $this->subtotal * 0; // PPN 0%
        $this->total = $this->subtotal + $this->tax - $this->discount;
        $this->total = $this->subtotal - $this->discount;
        $this->save();

        return $this;
    }
    // Scope
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled']);
    }

    // Method untuk cek apakah order sudah dibayar
    public function isPaid()
    {
        return $this->transaction && $this->transaction->status === 'paid';
    }

    // Method untuk cek apakah order bisa di-complete
    public function canBeCompleted()
    {
        return $this->status === 'served' && $this->isPaid();
    }

    // Tambahkan accessor untuk order type label
    public function getOrderTypeLabelAttribute()
    {
        return [
            'dine_in' => 'Dine In',
            'take_away' => 'Take Away',
        ][$this->order_type] ?? 'Dine In';
    }
}
