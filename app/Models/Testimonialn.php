<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonialn extends Model
{
    use HasFactory;

protected $fillable = [
    "name",
    "designation",
    "file",
    "testimonials_content",
    "status"
];
}
