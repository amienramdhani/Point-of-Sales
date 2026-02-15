<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_available',
        'is_recommended',
        'preparation_time',
        'stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'is_recommended' => 'boolean',
    ];

    //Auto Generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($menu){
            if (empty($menu->slug)) {
                $menu->slug = Str::slug($menu->name);
            }
        });

        static::updating(function ($menu){
            if ($menu->isDirty('name')) {
                $menu->slug = Str::slug($menu->name);
            }
        });

        //Hapus Gambar Saat Menu Dihapus
        static::deleting(function ($menu){
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
        });
    }

    //Relasi Ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor untuk URL gambar
    public function getImageUrlAttribute()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }

        // Return placeholder SVG instead of loading external file
        return 'data:image/svg+xml;base64,' . base64_encode('
            <svg width="200" height="200" xmlns="http://www.w3.org/2000/svg">
                <rect width="200" height="200" fill="#e5e7eb"/>
                <text x="50%" y="50%" font-family="Arial" font-size="16" fill="#9ca3af" text-anchor="middle" dominant-baseline="middle">No Image</text>
            </svg>
        ');
    }

    // Accessor Untuk Format harga
    public function getFormattedPriceAttribute(){
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
