<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'travel_packages_id',
        'users_id',
        'additional_visa',
        'transaction_total',
        'transaction_status',
        'payment_methods_id',
        'payment_proof',
    ];

    /**
     * ACCESSOR: Format total transaksi otomatis menjadi Rupiah
     */
    protected function transactionTotal(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => 'Rp '.number_format($value, 0, ',', '.'),
        );
    }

    // Relasi: Satu transaksi punya banyak detail (orang)
    public function details()
    {
        return $this->hasMany(TransactionDetail::class, 'transactions_id', 'id');
    }

    // Relasi: Transaksi ini milik paket wisata mana
    public function travel_package()
    {
        return $this->belongsTo(TravelPackage::class, 'travel_packages_id', 'id');
    }

    // Relasi: Transaksi ini milik user siapa
    public function user()
    {
        // Catatan: Di fillable Anda menggunakan 'users_id',
        // pastikan foreign key di sini sama dengan di database
        return $this->belongsTo(User::class, 'users_id', 'id');
    }
}
