<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;

class categories extends Controller
{
    function index(){
        $categories = category::withCount('devices')->get();
        return view('categories', compact('categories'));
    }
}