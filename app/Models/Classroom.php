<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = ['room_number', 'teacher_id', 'capacity'];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class);

    }
}
