<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\classroom as room;

class classroom extends Controller
{
    function index(Request $request){
         $query = room::with('facility')->withCount('devices');
         $schoolId = $request->school_id;
         $branchId = null;
         if ($schoolId) {
          $query->where('school_id', $schoolId);
          $facility = \App\Models\facility::find($schoolId);
          $branchId = $facility ? $facility->branch_id : null;
        }
        $room = $query->orderBy('floor','asc')->get();
       return view('room', compact('room', 'schoolId', 'branchId'));
    }

    function create(Request $request){
        $schoolId = $request->school_id;
        return view('room-create', compact('schoolId'));
    }

    function store(Request $request){
        $request->validate([
            'room_name' => 'required|string|max:255',
            'room_code' => 'required|string|max:255',
            'floor' => 'required|integer',
            'school_id' => 'required|integer',
        ]);

        room::create([
            'room_name' => $request->room_name,
            'room_code' => $request->room_code,
            'floor' => $request->floor,
            'school_id' => $request->school_id,
        ]);

        return redirect()->route('room.index', ['school_id' => $request->school_id])->with('success', 'Tạo phòng thành công!');
    }

    function edit($id){
        $room = room::findOrFail($id);
        return view('room-edit', compact('room'));
    }

    function update(Request $request, $id){
        $room = room::findOrFail($id);
        $request->validate([
            'room_name' => 'required|string|max:255',
            'room_code' => 'required|string|max:255',
            'floor' => 'required|integer',
        ]);

        $room->update([
            'room_name' => $request->room_name,
            'room_code' => $request->room_code,
            'floor' => $request->floor,
        ]);

        return redirect()->route('room.index', ['school_id' => $room->school_id])->with('success', 'Cập nhật phòng thành công!');
    }

    function destroy($id){
        $room = room::findOrFail($id);
        $schoolId = $room->school_id;
        $room->delete();
        return redirect()->route('room.index', ['school_id' => $schoolId])->with('success', 'Xóa phòng thành công!');
    }
}