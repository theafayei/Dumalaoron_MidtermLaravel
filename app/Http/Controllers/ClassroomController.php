<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;

class ClassroomController extends Controller
{
    public function index()
    {
        $courses = Classroom::with('teacher')->get();
        return view('classrooms.index', compact('classrooms'));
    }
}
