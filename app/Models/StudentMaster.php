<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentMaster extends Model
{
    protected $table = 'student_master';

    protected $fillable = [
        'nis',
        'name',
        'student_class'
    ];
}