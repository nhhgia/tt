<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class branch extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'phone'];

    public function facility()
    {
        return $this->hasMany(facility::class, 'branch_id');
    }
}
