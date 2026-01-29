<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamAttemptController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\UserController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/about', [HomeController::class, 'about'])->name('about-us');
Route::get('/all-courses', [HomeController::class, 'all_categories'])->name('all-categories');

Route::get('courses/category/{slug}',[HomeController::class, 'courses_show'])->name('courses.show');
Route::get('courses/category/{slug}/ajax', [HomeController::class, 'courses_ajax'])->name('courses.ajax');

Route::get('user_login',[UserController::class, 'index'])->name('user_login');
Route::post('user_register',[UserController::class, 'user_register'])->name('user_register');


Route::get('quiz/start/{slug}',[QuizController::class, 'start_quiz'])->name('quiz.start');
// exam submit
Route::post('/exam/submit', [ExamAttemptController::class, 'submit'])->name('exam.submit');
Route::post('/exam/retest', [ExamAttemptController::class, 'retest'])->name('exam.retest');
// result / history dekhne ke liye
Route::get('/exam/result/{id}', [ExamAttemptController::class, 'result'])->name('exam.result');
 

Route::group(['middleware' => ['auth', 'role:admin']], function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin_dashboard'])->name('dashboard');
    Route::get('admin/courses',[CourseController::class, 'index'])->name('admin-course-index');
    Route::get('admin/create/course',[CourseController::class, 'create'])->name('admin-create-course');
    Route::post('admin/courses/store',[CourseController::class, 'store'])->name('admin-courses-store');
    Route::get('/admin/course/{slug}', [CourseController::class, 'detail'])->name('admin.course.show');
    Route::get('/admin/course/edit/{id}', [CourseController::class, 'edit'])->name('admin.course.edit');
    Route::get('admin/create',[CourseController::class, 'create'])->name('admin-create-index');


    //category
    Route::get('admin/category',[CategoryController::class, 'index'])->name('admin-course-category');
    Route::get('admin/course/category/create',[CategoryController::class, 'create'])->name('admin-course-category-create');
    Route::post('admin/course/category/store',[CategoryController::class, 'store'])->name('admin-course-category-store');
    Route::get('/admin/course/category/edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');


    Route::get('admin/question',[QuestionController::class, 'index'])->name('admin-question-index');
    Route::get('admin/question/get',[QuestionController::class, 'get'])->name('admin-question-get');
    Route::get('admin/question/create',[QuestionController::class, 'create'])->name('admin-question-create');
    Route::get('admin/question/edit/{id}',[QuestionController::class, 'edit'])->name('admin-question-edit');
    Route::get('admin/question/destroy/{id}',[QuestionController::class, 'destroy'])->name('admin-question-destroy');
    Route::post('admin/quiz/store',[QuestionController::class, 'storeUpdate'])->name('admin-question-store');


});

Route::group(['middleware' => ['auth', 'role:user']], function () {
    Route::get('/user/dashboard', [DashboardController::class, 'user_dashboard'])
        ->name('user-dashboard');
});
