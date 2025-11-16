<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class More_course extends Model
{
    use HasFactory;
    protected $fillable=[
        'courses_id',
        'video_title',
        'video_url',
       
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
