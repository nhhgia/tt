<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id', 'type', 'name', 'quantity', 'description'
    ];

    protected $table = 'room_items';

    public function room()
    {
        return $this->belongsTo(classroom::class, 'room_id');
    }
}