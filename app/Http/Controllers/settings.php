<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class settings extends Controller
{
    function index()
    {
        $setting = Setting::instance();
        return view('settings', compact('setting'));
    }

    function update(Request $request)
    {
        $request->validate([
            'maintenance_content' => 'nullable|string',
            'maintenance_duration_value' => 'required|integer|min:1',
            'maintenance_duration_unit' => 'required|in:hour,minute,second',
        ]);

        $setting = Setting::instance();
        $setting->update([
            'maintenance_content' => $request->maintenance_content,
            'maintenance_duration_value' => $request->maintenance_duration_value,
            'maintenance_duration_unit' => $request->maintenance_duration_unit,
        ]);

        return back()->with('success', 'Cập nhật nội dung bảo trì thành công!');
    }

    function activate(Request $request)
    {
        $setting = Setting::instance();
        $setting->update([
            'maintenance_content' => $request->maintenance_content,
            'maintenance_duration_value' => $request->maintenance_duration_value,
            'maintenance_duration_unit' => $request->maintenance_duration_unit,
            'maintenance_active' => true,
            'maintenance_start' => now(),
        ]);

        return back()->with('activate_maintenance', true);
    }

    function deactivate()
    {
        $setting = Setting::instance();
        $setting->update([
            'maintenance_active' => false,
            'maintenance_start' => null,
        ]);

        return back()->with('success', 'Đã tắt chế độ bảo trì!');
    }
}