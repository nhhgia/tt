<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\facility;
use App\Models\Devices;
use App\Models\RoomItem;

class classroom extends Model
{
    use HasFactory;
    protected $table = 'classrooms';
    protected $fillable = ['school_id', 'room_code', 'room_name', 'floor'];
    
    public function facility() {
    return $this->belongsTo(facility::class, 'school_id');
    }

    public function devices()
    {
        return $this->hasMany(Devices::class, 'classroom_id', 'id'); 
    }

    public function items()
    {
        return $this->hasMany(RoomItem::class, 'room_id', 'id');
    }
}
