<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\classroom;
use App\Models\category;
use App\Models\device_histories;

class Devices extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'classroom_id', 'device_code', 'name', 'category_id', 'brand', 'model',
        'serial_number', 'qr_code', 'purchase_date', 'warranty_end', 'price',
        'status', 'condition_status', 'note', 'specifications'
    ];

    protected $casts = [
        'specifications' => 'array',
    ];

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

