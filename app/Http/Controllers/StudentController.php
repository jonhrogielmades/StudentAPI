<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET all students
    public function index()
    {
        return Student::all();
    }

    // CREATE student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'course' => 'required',
        ]);

        return Student::create($request->all());
    }

    // GET single student
    public function show(Student $student)
    {
        return $student;
    }

    // UPDATE student
    public function update(Request $request, Student $student)
    {
        $student->update($request->all());
        return $student;
    }

    // DELETE student
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}