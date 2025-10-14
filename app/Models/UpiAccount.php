<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpiAccount extends Model
{
    use HasFactory;

    protected $fillable = [
       
        'upi_id',
        'qr_code',
        'is_active'
    ];
}
