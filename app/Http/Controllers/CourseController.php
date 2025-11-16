<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\More_course;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('category')->get();
        return view('admin.course.view-course', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $category = Category::where('status', 'active')->get();

        $category = Category::where('status', 'Active')->get();
        return view('admin.course.add-course', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        $request->validate([
            'category_id' => 'required',
            'sub_category_name' => 'required',
            'content' => 'required',
            'video_title.*' => 'required',
            'video_url.*' => 'required',
            'status' => 'required'
        ]);

        $course = Course::create($request->only('category_id', 'sub_category_name', 'content', 'status'));


        // $title = $request->input('title');
        $video_title = $request->input('video_title');
        $video_url = $request->input('video_url');

        foreach ($video_title as $key => $videoTitle) {
            $storedata = [
                'courses_id' => $course->id,
                'video_title' => $videoTitle,
                'video_url' => $video_url[$key],
                // 'description' => $description[$key]
            ];
            More_course::create($storedata);
        }
        return redirect()->route('course.index')->with('success', 'Courses Creted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $category = Category::where('status', 'Active')->get();
        $more_course = More_course::all();
        return view('admin.course.edit-course', compact('course', 'more_course', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'category_id' => 'required',
            'sub_category_name' => 'required',
            'content' => 'required',
            'video_title.*' => 'required',
            'video_url.*' => 'required',
            'status' => 'required'
        ]);

        $course->update($request->only('category_id', 'sub_category_name', 'content', 'status'));


        $video_title = $request->input('video_title');
        $video_url = $request->input('video_url');
        $more_course_id = $request->input('more_course_id');


        foreach ($video_title as $key => $videoTitle) {
            // dd($videoTitle);
            if (isset($more_course_id[$key])) {
                // dd('hii');

                $more_course_filter = array_filter($more_course_id);
                // dd($more_course_filter);
                More_course::whereNotIn('id', $more_course_filter)->delete();

                More_course::where('id', $more_course_id[$key])->update([
                    "video_title" => $videoTitle,
                    "video_url" => $video_url[$key],
                    // "description" => $description[$key],
                    "courses_id" => $course->id
                ]);
            } else {
                More_course::create([
                    "courses_id" => $course->id,
                    "video_title" => $videoTitle,
                    "video_url" => $video_url[$key],
                    // "description" => $description[$key]
                ]);
            }
        }
        return redirect()->route('course.index')->with('success', 'Courses Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::find($id);
       if($course){
        $course->moreCourses()->delete();
        $course->delete();
       }
        return redirect()->route('course.index')->with('success', 'Courses Deleted successfully.');
    }
}
