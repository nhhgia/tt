<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class device_histories extends Model
{
    use HasFactory;

    protected $fillable = ['device_id', 'type', 'title', 'description', 'cost', 'performed_by', 'status'];

    public function device()
    {
        return $this->belongsTo(Devices::class, 'device_id');
    }
}
