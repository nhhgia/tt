<?php

namespace App\Http\Controllers;
use App\Models\facility;
use App\Models\branch;

use Illuminate\Http\Request;

class facilities extends Controller
{
     function get(Request $request){
        $query = facility::withcount('room')->getQuery();
         if ($request->filled('branch_id')) {      
            $query->where('branch_id', $request->branch_id);
        }
        $facy = $query->get(); 
        
        $currentBranch = null;
        if ($request->filled('branch_id')) {
            $currentBranch = branch::find($request->branch_id);
        }
        
      return view('facilities', compact('facy', 'currentBranch'));
    }
}
