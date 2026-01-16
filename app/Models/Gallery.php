<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'travel_packages_id',
        'image',
    ];

  
    protected static function booted()
    {
        
        static::deleted(function ($gallery) {
            if ($gallery->isForceDeleting()) {
                if ($gallery->image) {
                    Storage::disk('public')->delete($gallery->image);
                }
            }
        });
    }

    
    public function travel_package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_packages_id', 'id');
    }
}
