<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('room')->get();

        return response()->json($students);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
        ]);

        $student = Student::create($data);

        return response()->json($student, 201);
    }

    public function settle(Request $request, $id)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
        ]);

        $student = Student::findOrFail($id);
        $room = Room::findOrFail($data['room_id']);

        if ($room->students()->count() >= $room->capacity) {
            return response()->json([
                'message' => 'В этой комнате больше нет свободных мест',
            ], 422);
        }

        $student->update(['room_id' => $room->id]);

        return response()->json($student->load('room'));
    }
}
