<?php
use App\Models\Category;
use App\Models\Course;
use App\Models\Testimonialn;




if(!function_exists('get_category')){
    function get_category(){
        $category = Category::where('status','Active')->get();
        return $category;
    }
}


if(!function_exists('courses')){
    function courses($category_id){
        $courses=Course::where('status','Active')->where('category_id',$category_id)->get();
        return $courses;
    }

}

if(!function_exists('testimonials')){
    function testimonials(){
        $testimonials=Testimonialn::where('status','Active')->get();
        return $testimonials;
    }

}

function getYoutubeVideoId($url) {
    // Define a regular expression pattern to match the video ID
    $pattern = '/(?<=v=|\/videos\/|embed\/|youtu.be\/|\/v\/|\/e\/|watch\?v=|\/embed\/)[^#\&\?]*/';

    // Use preg_match to find the video ID in the URL
    preg_match($pattern, $url, $matches);

    // Check if a match was found
    if (isset($matches[0])) {
        return $matches[0];
    } else {
        // If no match was found, return null or an error message
        return null;
    }
}