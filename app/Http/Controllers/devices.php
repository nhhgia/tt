<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Devices as Device;
use App\Models\Category;
use App\Models\classroom as room;
class devices extends Controller
{
   function index(Request $request){
    $query = Device::with('classroom','category');
    $roomName = '';
    $schoolId = null;
         if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
            $room = room::find($request->classroom_id);
            $roomName = $room ? $room->room_name : '';
            $schoolId = $room ? $room->school_id : null;
        }
        $de = $query->get();
      return view('devices', compact('de', 'roomName', 'schoolId'));}
   function show($id){
      $data = Device::with('history','category')->findOrFail($id);
       return response()->json([
        'success' => true,
        'data' => $data
    ], 200);
   }
   function detail($id){
      $device = Device::with('history','category','classroom')->findOrFail($id);
      return view('device-detail', compact('device'));
   }
/*
   Function add(Request $request){
        $request->validate([
         'classroom_id' => 'required',
         'device_code' => 'required',
        'name'        => 'required|string',
        'category_id' => 'required',
        'brand' => 'required',
        'model' => 'required',
        'serial_number' => 'required',
        'qr_code' => 'required',
        'warranty_end' => 'require',
        'price' => 'required',
        'status' => 'required',
        'condition_status' => 'required',
        ]);
     Device::create([
         'classroom_id' => $request->classroom_id,
         'device_code' =>  $request->device_code,
        'name'        =>  $request->name,
        'category_id' =>  $request->category_id,
        'brand' =>  $request->brand,
        'model' =>  $request->model,
        'serial_number' =>  $request->serial_number,
        'qr_code' =>  $request->qr_code,
        'warranty_end' =>  $request->warranty_end,
        'price' =>  $request->price,
        'status' =>  $request->status,
        'condition_status' =>  $request->condition_status,
        ]);
    }
       
   } */
      
}