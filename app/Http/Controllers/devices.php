<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Devices as Device;
use App\Models\Category;
use App\Models\classroom as room;
use Carbon\Carbon;

class devices extends Controller
{
    private function generateDeviceCode(): string
    {
        do {
            $code = 'DEV' . str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (Device::where('device_code', $code)->exists());

        return $code;
    }

    function index(Request $request){
        $name = room::find($request->classroom_id);

        $query = Device::with('classroom','category');
        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }
        $de = $query->get();

        $categoriesQuery = Category::orderBy('name');

        if ($request->filled('classroom_id')) {
            $categoriesQuery->withCount([
                'devices' => function ($q) use ($request) {
                    $q->where('classroom_id', $request->classroom_id);
                }
            ]);
        } else {
            $categoriesQuery->withCount('devices');
        }

        $categories = $categoriesQuery->get();

        return view('devices', compact('de', 'name', 'categories'));
    }

    function show($id){
        $data = Device::with('history','category')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }

    function add(Request $request){
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255',
            'qr_code' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|string|max:100',
            'condition_status' => 'required|in:good,fair,bad',
            'warranty_period' => 'nullable|in:6,12,24',
        ]);

        $deviceCode = $request->filled('device_code')
            ? $request->device_code
            : $this->generateDeviceCode();

        $purchaseDate = Carbon::now()->toDateString();
        $warrantyPeriod = (int) ($request->input('warranty_period', 0) ?? 0);
        $warrantyEnd = $warrantyPeriod > 0
            ? Carbon::parse($purchaseDate)->addMonths($warrantyPeriod)->toDateString()
            : $purchaseDate;

        Device::create([
            'classroom_id' => $request->classroom_id,
            'device_code' => $deviceCode,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'brand' => $request->brand,
            'model' => $request->model,
            'serial_number' => $request->serial_number,
            'qr_code' => $request->qr_code,
            'purchase_date' => $purchaseDate,
            'warranty_end' => $warrantyEnd,
            'price' => $request->price,
            'status' => $request->status,
            'condition_status' => $request->condition_status,
        ]);

        return redirect()->back()->with('success', 'Thiết bị đã được thêm thành công.');
    }

    function edit(Request $request)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'device_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices', 'device_code')->ignore($request->device_id),
            ],
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255',
            'qr_code' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|string|max:100',
            'condition_status' => 'required|in:good,fair,bad',
            'warranty_period' => 'nullable|in:6,12,24',
        ]);

        $device = Device::findOrFail($request->device_id);

        $purchaseDate = $device->purchase_date
            ? Carbon::parse($device->purchase_date)->toDateString()
            : Carbon::now()->toDateString();

        $warrantyPeriod = (int) ($request->input('warranty_period', 0) ?? 0);
        $warrantyEnd = $warrantyPeriod > 0
            ? Carbon::parse($purchaseDate)->addMonths($warrantyPeriod)->toDateString()
            : $purchaseDate;

        $device->update([
            'classroom_id' => $request->classroom_id,
            'device_code' => $request->device_code,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'brand' => $request->brand,
            'model' => $request->model,
            'serial_number' => $request->serial_number,
            'qr_code' => $request->qr_code,
            'warranty_end' => $warrantyEnd,
            'price' => $request->price,
            'status' => $request->status,
            'condition_status' => $request->condition_status,
        ]);

        return redirect()->back()->with('success', 'Thiết bị đã được cập nhật thành công.');
    }
}