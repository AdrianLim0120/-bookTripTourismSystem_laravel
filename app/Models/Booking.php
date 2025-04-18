<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $primaryKey = 'booking_id';

    public $incrementing = true; // Set to false if you want to use UUID or other non-incrementing IDs
    protected $keyType = 'int'; // default
    protected $fillable = [
        'user_id',
        'package_id',
        'quantity',
        'total_amount',
        'created_date'
    ];

    // If you want created_date / updated_date instead of default timestamps:
    // public const CREATED_AT = 'created_date';
    // public const UPDATED_AT = 'updated_date';

    public $timestamps = false;

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }


}
