<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'transactions_id',
        'username',
        'nationality',
        'is_visa',
        'doe_passport',
    ];

    protected $hidden = [];

    /**
     * Casts: Mengotomatiskan tipe data saat diakses
     */
    protected $casts = [
        'is_visa' => 'boolean',
        'doe_passport' => 'date',
    ];

    /**
     * Relasi balik ke Transaction
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transactions_id', 'id');
    }
}
