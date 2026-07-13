<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class facility extends Model
{
    use HasFactory;

    protected $table = 'schools';

    protected $fillable = ['name', 'address', 'branch_id'];

    public function room()
    {
        return $this->hasMany(classroom::class, 'school_id');
    }
}
