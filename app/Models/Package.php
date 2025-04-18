<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $table = 'packages';

    protected $primaryKey = 'package_id';

    public $timestamps = false;
    
    protected $fillable = [
        'package_name',
        'description',
        'price',
        'date',
        'is_active',
        'photo_path',
    ];

    // Optionally cast attributes to their native types for ease of use
    protected $casts = [
        'price'     => 'float',
        'date'      => 'date',
        'is_active' => 'boolean',
    ];

    public function bookings() {
        return $this->hasMany(Booking::class, 'package_id');
    }

    //home controller index
    public function scopeActive($query)
    {
        return $query->where('is_active', 1 )
        ->where('date', '>=', now());
    }

    //home controller search ajax
    public function scopeSearch($query, $term)
    {
        $term = "%{$term}%";
        return $query->where(function ($q) use ($term) {
            $q->where('package_name', 'LIKE', $term);
        });
    }

    //package controller show
    public function scopeFindById($query, $id)
    {
        return $query->where('package_id', $id)->first();
    }
    
}
