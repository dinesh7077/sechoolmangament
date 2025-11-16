<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Course;
use App\Models\More_course;
use App\Models\Enquiry;
use Illuminate\Support\Facades\DB;
use Validator;

class HomeController extends Controller
{
    public function home()
    {

        $categories = Category::where('status', 'Active')->get();
        $courses = Course::where('status', 'Active')->get();
        $studentName = session('USER_NAME');
        // dd($studentName);
        return view('frontend.index', compact('categories', 'courses' ,'studentName'));
    }



    public function about_us()
    {
        return view('frontend.about_us');
    }

    public function contact_us()
    {
        return view('frontend.contact_us');
    }




    // public function our_courses($id) {
    //     $id = str_replace('.html', '', $id);
    //     // Fetch courses or a specific course based on $id
    //     // $course = Category::where('category_slug', $request->category_slug)->first()->id;
    //     $course = DB::table('courses')->where('sub_category_name', $id)->first();

    //     // Retrieve more courses based on the fetched course
    //     $more_course = DB::table('more_courses')->where('courses_id', $course->id)->get();

    //     // Apply getYoutubeVideoId helper function to retrieve video IDs
    //     foreach ($more_course as $item) {
    //         $item->videoId = getYoutubeVideoId($item->video_url);
    //     }

    //     // Return view with more_course and course data
    //     return view('frontend.courses', compact('more_course', 'course'));
    // }


    public function our_courses($category_id, $sub_category_name)
    {
        $sub_category_name = str_replace('.html', '', $sub_category_name);

        // Fetch courses or a specific course based on $category_id and $sub_category_name
        $course = DB::table('courses')
            // ->where('category_id', $category_id)
            ->where('sub_category_name', $sub_category_name)
            ->first();
        // dd($course); // Check the value of $course

        if ($course) {
            $more_course = DB::table('more_courses')->where('courses_id', $course->id)->get();

            foreach ($more_course as $item) {
                $item->videoId = getYoutubeVideoId($item->video_url);
            }

            return view('frontend.courses', compact('more_course', 'course'));
        } else {
            return response('Course not found', 404);
        }
    }



    public function enquiry(Request $request)
    {
        $validator = validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'message' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Please Fill the All Field', 'errors' => $validator->errors()]);
        }
        $contact = new Enquiry;
        $contact->name = $request->input('name');
        $contact->email = $request->input('email');
        $contact->phone = $request->input('phone');
        // $contact->subject = $request->input('subject');
        $contact->message = $request->input('message');
        // dd($contact);
        $contact->save();

        return response()->json(['success' => true, 'message' => 'Message sent successfully']);


    }

    // public function contact_store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'email' => 'required|email',
    //         'phone' => 'required|numeric|digits_between:10,12',
    //         'subject' => 'required',
    //         'message' => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['success' => false, 'message' => 'Please Fill the All Field', 'errors' => $validator->errors()]);
    //     }
    //     // Save the data to the database
    //     $contact = new Contact;
    //     $contact->name = $request->input('name');
    //     $contact->email = $request->input('email');
    //     $contact->phone = $request->input('phone');
    //     $contact->subject = $request->input('subject');
    //     $contact->message = $request->input('message');
    //     $contact->save();

    //     return response()->json(['success' => true, 'message' => 'Message sent successfully']);
    // }

}
