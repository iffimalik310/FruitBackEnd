<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer'; // Table ka naam
    protected $primaryKey = 'customer_id'; // Primary key ka naam
    public $timestamps = false; // Laravel default timestamps disable

    protected $fillable = [
        'name',
        'phone',
        'created_on',
        'updated_on'
    ];
}
