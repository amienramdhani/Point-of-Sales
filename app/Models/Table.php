<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'capacity',
        'status',
        'location',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Status constants
    const STATUS_AVAILABLE = 'available';
    const STATUS_OCCUPIED = 'occupied';
    const STATUS_RESERVED = 'reserved';
    const STATUS_CLEANING = 'cleaning';

    // Get status label with color
    public function getStatusLabelAttribute()
    {
        $labels = [
            'available' => ['text' => 'Tersedia', 'color' => 'green'],
            'occupied' => ['text' => 'Terisi', 'color' => 'yellow'],
            'reserved' => ['text' => 'Reservasi', 'color' => 'blue'],
            'cleaning' => ['text' => 'Dibersihkan', 'color' => 'gray'],
        ];

        return $labels[$this->status] ?? ['text' => 'Unknown', 'color' => 'gray'];
    }

    // Scope untuk filter
    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE)
                    ->where('is_active', true);
    }

    public function scopeOccupied($query)
    {
        return $query->where('status', self::STATUS_OCCUPIED);
    }

    public function currentOrder()
    {
        return $this->hasOne(Order::class)->whereNotIn('status', ['completed', 'cancelled'])->latest();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
