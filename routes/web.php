<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TimeTableController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});
Route::resource('departments',DepartmentController::class);
Route::resource('academics',AcademicController::class);
Route::resource('users',UserController::class);


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware(['auth'])->group(function () {
Route::resource('departments',DepartmentController::class);
Route::resource('academics',AcademicController::class);
Route::resource('users',UserController::class);
Route::resource('time_tables',TimeTableController::class);
Route::resource('events',EventController::class);
Route::resource('assignments',AssignmentController::class);
Route::get('assignments/view/{assignment}', [AssignmentController::class, 'viewFile'])->name('assignments.file');
Route::resource('blogs',BlogController::class);
Route::resource('comments',CommentController::class);
});