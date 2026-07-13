<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\facility;

class facilities extends Controller
{
    function get(Request $request)
    {
        $query = facility::withCount('room');
        $branchName = '';

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
            $branch = \App\Models\branch::find($request->branch_id);
            $branchName = $branch ? $branch->name : '';
        }

        $facy = $query->get();
        $branchId = $request->branch_id;
        return view('facilities', compact('facy', 'branchId', 'branchName'));
    }

    function create(Request $request)
    {
        $branchId = $request->branch_id;
        return view('facility-create', compact('branchId'));
    }

    function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'branch_id' => 'required|integer',
        ]);

        $exists = facility::where('name', $request->name)
            ->where('branch_id', $request->branch_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Tên cơ sở đã tồn tại trong chi nhánh này, vui lòng chọn tên khác.'])->withInput();
        }

        facility::create([
            'name' => $request->name,
            'address' => $request->address,
            'branch_id' => $request->branch_id,
        ]);

        return redirect()->route('facility.index', ['branch_id' => $request->branch_id])->with('success', 'Tạo cơ sở thành công!');
    }

    function edit($id){
        $facility = facility::findOrFail($id);
        return view('facility-edit', compact('facility'));
    }

    function update(Request $request, $id){
        $facility = facility::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $exists = facility::where('name', $request->name)
            ->where('branch_id', $facility->branch_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Tên cơ sở đã tồn tại trong chi nhánh này, vui lòng chọn tên khác.'])->withInput();
        }

        $facility->update([
            'name' => $request->name,
            'address' => $request->address,
        ]);

        return redirect()->route('facility.index', ['branch_id' => $facility->branch_id])->with('success', 'Cập nhật cơ sở thành công!');
    }

    function destroy($id){
        $facility = facility::findOrFail($id);
        $branchId = $facility->branch_id;
        $facility->delete();
        return redirect()->route('facility.index', ['branch_id' => $branchId])->with('success', 'Xóa cơ sở thành công!');
    }
}