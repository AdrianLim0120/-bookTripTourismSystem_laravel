<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $primaryKey = 'booking_id';

    protected $fillable = [
        'user_id',
        'package_id',
        'quantity',
        'total_amount',
        'created_date'
    ];

    public $timestamps = false;

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }


}
