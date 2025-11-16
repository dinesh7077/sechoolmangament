<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(){
        return view('admin.User.login');
    }


    public function customLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $UserData = $request->only('email', 'password');
        if (Auth::guard('web')->attempt($UserData)) {

            return redirect()->route('dashbord')->with('success', 'User Logged In successfully.');
        }else{
            return redirect()->route('admin-login')->with('error', 'User data Invalid');
        }
  
    }

    public function ChangePassword(){
        return view('admin.User.change_password');
    }


    public function NewPassword(Request $request){
        // dd($request);
        $request->validate([
            'password'=>'required',
            'new_password'=>'required|min:3',
            'confirm_password'=>'required|same:new_password'
        ]);

        $user=Auth::user();
        // dd($user);
        if(!Hash::check($request->input('password'), $user->password)){
            return redirect()->route('change_password')->withErrors(['password' => 'The current password is incorrect.']);
        }else{
            $user->password=Hash::make($request->input('new_password'));
            $user->save();
            // dd($user);
            return redirect()->route('dashbord')->with('success', 'password updated successfully.');
        }
    }


    public function Logout() {
        Session::flush();
        // Auth::logout();
        Auth::guard('web')->logout();
  
        return redirect()->route('admin-login')->with('success', 'User Log-out successfully.');
    }
}
