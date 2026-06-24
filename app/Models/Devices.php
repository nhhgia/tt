<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\classroom;
use App\Models\category;
use App\Models\device_histories;

class Devices extends Model
{
    use HasFactory;
    public function classroom() {
    return $this->belongsTo(Classroom::class, 'classroom_id');
    }
    public function category() {
    return $this->belongsTo(category::class, 'category_id');
    }
    public function history() {
   return $this->hasMany(device_histories::class, 'device_id', 'id');
    }

}

