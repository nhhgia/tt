<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\branch;

class branchs extends Controller
{
    function get(){
        $branches = branch::withCount('facility')->get();
      return view('branch', compact('branches'));
    }

    function create(){
        return view('branch-create');
    }

    function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        $exists = branch::where('name', $request->name)->exists();
        if($exists){
            return back()->withErrors(['name' => 'Tên chi nhánh đã tồn tại, vui lòng chọn tên khác.'])->withInput();
        }

        branch::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return redirect()->route('branch.index')->with('success', 'Tạo chi nhánh thành công!');
    }

    function edit($id){
        $branch = branch::findOrFail($id);
        return view('branch-edit', compact('branch'));
    }

    function update(Request $request, $id){
        $branch = branch::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        $exists = branch::where('name', $request->name)->where('id', '!=', $id)->exists();
        if($exists){
            return back()->withErrors(['name' => 'Tên chi nhánh đã tồn tại, vui lòng chọn tên khác.'])->withInput();
        }

        $branch->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return redirect()->route('branch.index')->with('success', 'Cập nhật chi nhánh thành công!');
    }

    function destroy($id){
        $branch = branch::findOrFail($id);
        $branch->delete();
        return redirect()->route('branch.index')->with('success', 'Xóa chi nhánh thành công!');
    }
}