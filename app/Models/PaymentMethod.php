<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     * Sesuai dengan migrasi yang kita buat sebelumnya.
     */
    protected $fillable = [
        'name',
        'bank_code',
        'account_number',
        'account_holder',
        'image',
        'is_active',
    ];

    /**
     * Casting tipe data.
     * Mengubah is_active menjadi boolean secara otomatis saat diakses.
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke model Transaction.
     * Satu metode pembayaran bisa digunakan oleh banyak transaksi.
     */
    public function transactions()
    {
        return $this::hasMany(Transaction::class, 'payment_methods_id');
    }
}
