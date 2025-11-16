<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{

    public function student_index()
    {
        $students = Student::all();
        return view('admin.students', compact('students'));
    }


    public function login()
    {
        return view('frontend.login_student');
    }

    public function costom_login_student(Request $request)
    {
        $request->validate([
            'email' => 'required|exists:students',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('student')->attempt($credentials)) {
            $student = Auth::guard('student')->user();

            session()->put('USER_LOGIN', true);
            session()->put('USER_ID', $student->id);
            session()->put('USER_EMAIL', $student->email);
            session()->put('USER_NAME', $student->name);

            return redirect()->intended(route('home'))->with('success', 'Student login successfully');

        } else {
            return redirect()->back()->with(['error' => 'Invalid Student datels. Please try again.']);
        }

    }





    public function ragister()
    {
        return view('frontend.ragistreation_student');
    }


    public function costomragistration(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:students',
            'phone' => 'required',
            'password' => 'required',
            'confirm_password' => 'required|same:password'
        ]);
        $createData = [
            "name" => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => hash::make($request->input('password')),
            'confirm_password' => hash::make($request->input('confirm_password')),
        ];
        Student::create($createData);
        return redirect()->route('student.login');
    }

    public function change_password()
    {
        return view('frontend.change_password_student');
    }


    public function changePassword(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required|same:new_password',
        ]);

        $user = Student::find(session('USER_ID'));

        if (!$user || !Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Incorrect current password');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('home')->with('success', 'Password changed successfully');
    }


    public function logout()
    {
        // dd('hi');
        Session::flush();
        // Auth::logout();
        Auth::guard('student')->logout();

        return redirect()->route('home')->with('success', 'Student logged out successfully');
    }



    public function delete($id){
        $student=Student::find($id);
        $student->delete();
        return redirect()->route('student.index')->with('success','Student Data Deleted successfully');
    }
}
