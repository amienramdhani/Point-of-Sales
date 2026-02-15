<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_number',
        'order_id',
        'cashier_id',
        'subtotal',
        'tax',
        'discount',
        'discount_type',
        'service_charge',
        'total',
        'payment_method',
        'paid_amount',
        'change_amount',
        'payment_proof',
        'status',
        'notes',
        'paid_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    // Auto generate transaction number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->transaction_number)) {
                $transaction->transaction_number = 'TRX-' . date('Ymd') . '-' . str_pad(
                    Transaction::whereDate('created_at', today())->count() + 1,
                    4,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    // Relasi
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    // Accessor
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getFormattedPaidAmountAttribute()
    {
        return 'Rp ' . number_format($this->paid_amount, 0, ',', '.');
    }

    public function getFormattedChangeAmountAttribute()
    {
        return 'Rp ' . number_format($this->change_amount, 0, ',', '.');
    }

    public function getPaymentMethodLabelAttribute()
    {
        $labels = [
            'cash' => 'Tunai',
            'debit' => 'Debit Card',
            'credit' => 'Credit Card',
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
        ];

        return $labels[$this->payment_method] ?? 'Unknown';
    }

    // Tambahkan method untuk calculate discount
    public function getDiscountAmountAttribute()
    {
        if ($this->discount_type === 'percentage') {
            return ($this->order->subtotal * $this->discount) / 100;
        }
        return $this->discount;
    }

    public function getFormattedDiscountAttribute()
    {
        if ($this->discount_type === 'percentage') {
            return $this->discount . '%';
        }
        return 'Rp ' . number_format($this->discount, 0, ',', '.');
    }
}
