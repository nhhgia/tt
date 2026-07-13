<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class classroom extends Model
{
    use HasFactory;

    protected $fillable = ['room_name', 'room_code', 'floor', 'school_id'];

    public function facility()
    {
        return $this->belongsTo(facility::class, 'school_id');
    }

    public function devices()
    {
        return $this->hasMany(Devices::class, 'classroom_id');
    }
}
