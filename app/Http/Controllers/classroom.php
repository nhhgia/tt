<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\classroom as room;
use App\Models\facility;
use App\Models\RoomItem;

class classroom extends Controller
{
    function index(Request $request){
         $query = room::with('facility')
            ->withCount([
                'devices',
                'devices as devices_good_count' => fn($q) => $q->where('condition_status', 'good'),
                'devices as devices_fair_count' => fn($q) => $q->where('condition_status', 'fair'),
                'devices as devices_bad_count' => fn($q) => $q->where('condition_status', 'bad'),
                'devices as devices_available_count' => fn($q) => $q->where('status', 'available'),
                'devices as devices_borrowed_count' => fn($q) => $q->where('status', 'borrowed'),
                'devices as devices_maintenance_count' => fn($q) => $q->where('status', 'maintenance'),
                'devices as devices_broken_count' => fn($q) => $q->where('status', 'broken'),
            ]);

         if ($request->filled('school_id')) {      
            $query->where('school_id', $request->school_id);
         }
         if ($request->filled('floor')) {      
            $query->where('floor', $request->floor);
         }
         if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('room_name', 'like', "%{$search}%")
                  ->orWhere('room_code', 'like', "%{$search}%");
            });
         }
         if ($request->filled('device_status')) {
            $status = $request->device_status;
            if ($status === 'has_broken') {
                $query->whereHas('devices', fn($q) => $q->where('status', 'broken'));
            } elseif ($status === 'has_borrowed') {
                $query->whereHas('devices', fn($q) => $q->where('status', 'borrowed'));
            } elseif ($status === 'has_maintenance') {
                $query->whereHas('devices', fn($q) => $q->where('status', 'maintenance'));
            } elseif ($status === 'no_devices') {
                $query->doesntHave('devices');
            }
         }

         $room = $query->orderBy('floor','asc')->get();
         $floors = room::where('school_id', $request->school_id)->distinct()->orderBy('floor')->pluck('floor');
         $facilities = facility::all();

         $currentFacility = null;
         if ($request->filled('school_id')) {
             $currentFacility = facility::with('branch')->find($request->school_id);
         }

       return view('room', compact('room', 'floors', 'facilities', 'currentFacility'));
    }

    function show($id){
        $r = room::with(['facility.branch', 'devices.category', 'items'])
            ->withCount([
                'devices',
                'devices as devices_good_count' => fn($q) => $q->where('condition_status', 'good'),
                'devices as devices_available_count' => fn($q) => $q->where('status', 'available'),
                'devices as devices_borrowed_count' => fn($q) => $q->where('status', 'borrowed'),
                'devices as devices_maintenance_count' => fn($q) => $q->where('status', 'maintenance'),
                'devices as devices_broken_count' => fn($q) => $q->where('status', 'broken'),
            ])->findOrFail($id);
        
        // Group devices by category
        $devicesByCategory = $r->devices->groupBy(fn($d) => $d->category->name ?? 'Khác');
        
        // Group items by type
        $itemsByType = $r->items->groupBy('type');
        
        return view('room_detail', compact('r', 'devicesByCategory', 'itemsByType'));
    }

    function addItem(Request $request, $id){
        $request->validate([
            'type' => 'required',
            'name' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);
        RoomItem::create(array_merge($request->all(), ['room_id' => $id]));
        return back()->with('success', 'Đã thêm vật phẩm!');
    }

    function deleteItem($id){
        RoomItem::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa vật phẩm!');
    }
}
