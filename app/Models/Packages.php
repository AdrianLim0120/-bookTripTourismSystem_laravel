<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Packages extends Model
{
    use HasFactory;

    // Explicitly specify the table name (optional as it matches the conventional name)
    protected $table = 'packages';

    // Define the custom primary key used in the migration
    protected $primaryKey = 'package_id';

    // Disable timestamps since your migration does not include created_at or updated_at columns
    public $timestamps = false;

    // Allow mass assignment on these attributes to support the create() method in your seeder
    protected $fillable = [
        'package_name',
        'description',
        'price',
        'date',
        'is_active',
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

    
}
