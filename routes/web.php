<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('main', function () {
//     return view('welcome');
// });


//User 
Route::get('admin-login', [UserController::class, 'index'])->name('admin-login');
Route::post('customLogin', [UserController::class, 'customLogin'])->name('customLogin');


// Route::group(['middleware' => 'auth'], function () {
    Route::middleware(['web', 'auth:web'])->group(function () {

    //Dashbord
    Route::get('dashbord', [DashbordController::class, 'index'])->name('dashbord');

    //logout
    Route::get('admin-logout', [UserController::class, 'Logout'])->name('admin-logout');

    // Change Password
    Route::get('change_password', [UserController::class, 'ChangePassword'])->name('change_password');
    Route::post('new-password', [UserController::class, 'NewPassword'])->name('new-password');


    //Category
    Route::resource('category', CategoryController::class);
    // Route::get('category_edit/{id}',[CategoryController::class,'edit'])->name('category_edit');
// Route::post('category_update', [CategoryController::class, 'update'])->name('category_update');


    //Course
    Route::resource('course', CourseController::class);


    //testimonials
    Route::resource('testimonials', TestimonialController::class);

    // Enquiry
    Route::get('view-enquiry', [EnquiryController::class, 'viewenquiry'])->name('view-enquiry');
    Route::post('delete-enquiry/{id}', [EnquiryController::class, 'delete'])->name('delete-enquiry');


    // Students 
    Route::get('students',[StudentController::class,'student_index'])->name('student.index');
    Route::delete('student/delete/{id}', [StudentController::class, 'delete'])->name('delete-students');


});



Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('about_us', [HomeController::class, 'about_us'])->name('about_us');

Route::get('contact_us', [HomeController::class, 'contact_us'])->name('contact_us');

// Route::get('our_courses', [HomeController::class, 'our_courses'])->name('our_courses');

Route::get('courses/{category_id}/{sub_category_name}', [HomeController::class, 'our_courses'])->name('more_courses');

// Route::get('course_datels/sub_category_name/{id}', [HomeController::class, 'our_courses'])->name('more_courses');

Route::post('enquiry', [HomeController::class, 'enquiry'])->name('enquiry');



//login Student
Route::get('student-login', [StudentController::class, 'login'])->name('student.login');
Route::post('student-costom-login', [StudentController::class, 'costom_login_student'])->name('student.costom_login');

// Ragistration New Student
Route::get('student-ragistraion', [StudentController::class, 'ragister'])->name('student.ragister');
Route::post('student-costomragistration', [StudentController::class, 'costomragistration'])->name('student.costom_ragistration');

// Route::middleware(['student'])->group(function () {
    Route::middleware(['web', 'auth:student'])->group(function () {
    // change Password
    Route::get('student-change-password', [StudentController::class, 'change_password'])->name('student.change_password');
    Route::post('/student/change-password', [StudentController::class, 'changePassword'])->name('student.change_password.post');

    // Logout
    Route::get('/student/logout', [StudentController::class, 'logout'])->name('student.logout');
});