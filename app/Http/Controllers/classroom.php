<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\classroom as room;

class classroom extends Controller
{
    function index(Request $request){
         $query = room::with('facility')->withCount('devices');
         if ($request->filled('school_id')) {      
          $query->where('school_id', $request->school_id);
        }
        $room = $query->orderBy('floor','asc')->get();
       return view('room', compact('room'));
}
}