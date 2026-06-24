<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\branch;

class branchs extends Controller
{
    function get(){
        $branches = branch::get();
      return view('branch', compact('branches'));
    }
}
