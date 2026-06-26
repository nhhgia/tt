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
         if ($request->filled('classroom_id')) {      
            $query->where('classroom_id', $request->classroom_id);
        }
        $de = $query->get();
        
        $currentClassroom = null;
        if ($request->filled('classroom_id')) {
            $currentClassroom = \App\Models\classroom::with('facility.branch')->find($request->classroom_id);
        }
        
      return view('devices', compact('de', 'currentClassroom'));
   }

   function byCategory($category_id){
    $category = Category::withCount('devices')->findOrFail($category_id);
    $de = Device::with('classroom','category')
            ->where('category_id', $category_id)
            ->get();
    return view('devices', compact('de', 'category'));
   }

   function statusList(){
    $conditionCounts = Device::selectRaw("condition_status, COUNT(*) as total")
        ->groupBy('condition_status')->pluck('total', 'condition_status');
    $statusCounts = Device::selectRaw("status, COUNT(*) as total")
        ->groupBy('status')->pluck('total', 'status');
    return view('device_status', compact('conditionCounts', 'statusCounts'));
   }

   function byStatus($type, $value){
    $de = Device::with('classroom','category')
            ->where($type, $value)->get();
    $filterLabel = ($type === 'condition_status' ? 'Tình trạng: ' : 'Trạng thái: ') . $value;
    return view('devices', compact('de', 'filterLabel'));
   }

   function create(){
      $classrooms = room::all();
      $categories = Category::all();
      return view('device_form', compact('classrooms', 'categories'));
   }

   function store(Request $request){
        $request->validate([
         'classroom_id' => 'required',
         'device_code' => 'required|unique:devices,device_code',
        'name'        => 'required|string',
        'category_id' => 'required',
        'brand' => 'required',
        'model' => 'required',
        'serial_number' => 'required',
        'qr_code' => 'nullable',
        'purchase_date' => 'nullable|date',
        'warranty_end' => 'nullable|date',
        'price' => 'nullable|numeric',
        'status' => 'required',
        'condition_status' => 'required',
        ]);
     $data = $request->except(['_token', 'spec_keys', 'spec_vals']);
     // Build specifications from key/value arrays
     if ($request->filled('spec_keys')) {
         $specs = [];
         foreach ($request->spec_keys as $i => $key) {
             if (trim($key)) {
                 $specs[trim($key)] = trim($request->spec_vals[$i] ?? '');
             }
         }
         $data['specifications'] = $specs;
     }
     Device::create($data);
     return redirect()->route('devices.index')->with('success', 'Thêm thiết bị thành công!');
   }

   function edit($id, Request $request){
      $device = Device::findOrFail($id);
      $classrooms = room::all();
      $categories = Category::all();
      $returnUrl = $request->query('return_url', route('devices.index'));
      return view('device_form', compact('device', 'classrooms', 'categories', 'returnUrl'));
   }

   function update(Request $request, $id){
      $device = Device::findOrFail($id);
      $request->validate([
         'classroom_id' => 'required',
         'device_code' => 'required|unique:devices,device_code,' . $id,
        'name'        => 'required|string',
        'category_id' => 'required',
        'brand' => 'required',
        'model' => 'required',
        'serial_number' => 'required',
        'qr_code' => 'nullable',
        'purchase_date' => 'nullable|date',
        'warranty_end' => 'nullable|date',
        'price' => 'nullable|numeric',
        'status' => 'required',
        'condition_status' => 'required',
        ]);
     $data = $request->except(['_token', '_method', 'spec_keys', 'spec_vals', 'return_url']);
     if ($request->filled('spec_keys')) {
         $specs = [];
         foreach ($request->spec_keys as $i => $key) {
             if (trim($key)) {
                 $specs[trim($key)] = trim($request->spec_vals[$i] ?? '');
             }
         }
         $data['specifications'] = $specs;
     }
     $device->update($data);
     $returnUrl = $request->input('return_url', route('devices.index'));
     return redirect($returnUrl)->with('success', 'Cập nhật thiết bị thành công!');
   }

   function destroy($id){
      $device = Device::findOrFail($id);
      $device->delete(); // soft delete
      return redirect()->route('devices.index')->with('success', 'Đã xóa thiết bị!');
   }

   function show($id){
      $device = Device::with('history','category', 'classroom.facility.branch')->findOrFail($id);
      return view('device_detail', compact('device'));
   }

   function apiShow($id){
      $data = Device::with('history','category', 'classroom.facility.branch')->findOrFail($id);
       return response()->json([
        'success' => true,
        'data' => $data
    ], 200);
   }
       
}
