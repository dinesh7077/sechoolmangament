<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'sub_category_name',
        'content',
        'video_title',
        'video_url',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function moreCourses()
    {
        return $this->hasMany(More_course::class, 'courses_id');
    }
   

    // public function moreCourses()
    // {
    //     return $this->hasMany(MoreCourse::class, 'foreign_key', 'local_key'); // Define the foreign and local keys
    // }
}


