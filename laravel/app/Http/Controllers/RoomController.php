<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount('students')->get();

        return response()->json($rooms);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_number' => 'required|unique:rooms,room_number',
            'floor' => 'required|integer',
            'capacity' => 'required|integer|min:1',
        ]);

        $room = Room::create($data);

        return response()->json($room, 201);
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return response()->json(['message' => 'Room deleted']);
    }
}
