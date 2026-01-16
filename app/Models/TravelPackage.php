<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TravelPackage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'location', 'about', 'featured_event',
        'language', 'foods', 'departure_date', 'duration',
        'type', 'price',
    ];

    /**
     * Relasi ke Gallery (1 paket punya banyak foto)
     */
    public function galleries(): HasMany
    {
        // Gunakan hasMany, pastikan foreign key sudah benar di migration
        return $this->hasMany(Gallery::class, 'travel_packages_id', 'id');
    }

    /**
     * Relasi ke Review
     */
    public function reviews(): HasMany
    {
        // Perbaikan: Menghapus spasi pada 'travel_packages_id'
        return $this->hasMany(Review::class, 'travel_packages_id', 'id');
    }

    /**
     * Menghitung rata-rata rating
     */
    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating') ?: 0, 1);
    }

    /**
     * Accessor untuk Harga
     * REKOMENDASI: Gunakan nama method yang berbeda agar tidak merusak data asli
     * saat simpan ke database atau perhitungan angka.
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }
}
