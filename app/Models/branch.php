<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\facility;

class branch extends Model
{
    use HasFactory;

     public function facility()
    {
        return $this->hasMany(Facilities::class, 'branch_id'); 
    }
}
