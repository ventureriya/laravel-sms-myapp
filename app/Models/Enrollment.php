<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'enrollment_year',
        'status'
        // Removed: 'enrolled_date'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}