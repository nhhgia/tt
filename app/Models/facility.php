<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\classroom;

class facility extends Model
{
    use HasFactory;
    protected $table = 'schools';

     public function room()
    {
        return $this->hasMany(classroom::class, 'school_id'); 
    }
     
     public function branch()
    {
        return $this->belongsTo(branch::class, 'branch_id'); 
    }
}
