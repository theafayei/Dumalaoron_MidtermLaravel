<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $courses = Teacher::with('subject')->get();
        return view('teachers.index', compact('teachers'));
    }

}
