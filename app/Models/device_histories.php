<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Devices;

class device_histories extends Model
{
    use HasFactory;
    protected $table = 'device_histories';
    
    public function device()
    {
        return $this->belongsTo(Devices::class, 'device_id'); 
    }
}
