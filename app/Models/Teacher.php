<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = ['name','email', 'subject_id'];

    public function teacher()
    {
        return $this->hasOne(Teacher::class);

    }
}
