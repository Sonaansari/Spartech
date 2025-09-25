<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TraderDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'aadhar_no',
        'pan_no',
        'gst_no',
        'aadhar_file',
        'pan_file',
        'gst_file',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
