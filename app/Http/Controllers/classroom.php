<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\classroom as room;

class classroom extends Controller
{
    function index(Request $request){
         $filters = $request->only(['school_id', 'floor', 'devices_min']);

         $floorOptions = room::select('floor')->distinct()->orderBy('floor')->pluck('floor');

         $query = room::with('facility')
             ->withCount('devices as devices_total_count')
             ->withCount([
                 'devices as devices_count' => function ($q) {
                     $q->whereIn('category_id', [2, 3]);
                 },
                 'devices as good_devices_count' => function ($q) {
                     $q->whereIn('category_id', [2, 3])
                       ->where('condition_status', 'good');
                 },
                 'devices as fair_devices_count' => function ($q) {
                     $q->whereIn('category_id', [2, 3])
                       ->where('condition_status', 'fair');
                 },
                 'devices as bad_devices_count' => function ($q) {
                     $q->whereIn('category_id', [2, 3])
                       ->where('condition_status', 'bad');
                 },
             ]);

         if ($request->filled('school_id')) {
             $query->where('school_id', $request->school_id);
         }

         if ($request->filled('floor')) {
             $query->where('floor', $request->floor);
         }

         if ($request->filled('devices_min')) {
             $query->having('devices_count', '>=', $request->devices_min);
         }

         $room = $query->orderBy('floor','asc')->get();
         return view('room', compact('room', 'filters', 'floorOptions'));
    }
}