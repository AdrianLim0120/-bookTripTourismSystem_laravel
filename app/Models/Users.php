<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    use HasFactory;

    // Explicitly specify the table name (optional if it follows conventions)
    protected $table = 'users';

    // Define the primary key field as used in your migration
    protected $primaryKey = 'user_id';

    // Disable automatic timestamp management since your migration does not include them
    public $timestamps = false;

    // Define the attributes that are mass assignable
    protected $fillable = [
        'email',
        'password',
        'name',
        'contact_number',
        'is_admin',
    ];
}
