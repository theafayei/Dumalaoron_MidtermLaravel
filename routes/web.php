<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassroomController;

Route::get('/', function () {
    return redirect()->route('teachers.index');
});

Route::resource('students', TeacherController::class)->only(['index']);
Route::resource('courses', SubjectController::class)->only(['index']);
Route::resource('courses', ClassroomController::class)->only(['index']);
