<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\facility;

class classroom extends Model
{
    use HasFactory;
    public function facility() {
    return $this->belongsTo(facility::class, 'school_id');
    }

    public function devices()
    {
        return $this->hasMany(devices::class, 'classroom_id'); 
    }
}
