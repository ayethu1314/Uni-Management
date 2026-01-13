<?php

use App\Http\Controllers\Api\AcademicApiController;
use App\Http\Controllers\Api\AssignmentApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\DepartmentApiController;
use App\Http\Controllers\Api\EventApiController;
use App\Http\Controllers\Api\TimeTableApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/register',[AuthApiController::class,'register']);
Route::post('/login',[AuthApiController::class,'login']);

Route::get('users',[UserApiController::class,'users']);
Route::post('users',[UserApiController::class,'userCreate']);
Route::get('users/{id}',[UserApiController::class,'userDetail']);
Route::delete('users/{id}',[UserApiController::class,'userDelete']);
Route::patch('users/{id}/update',[UserApiController::class,'userUpdate']);



Route::middleware('auth:sanctum')->group(function(){
    Route::get('departments',[DepartmentApiController::class,'departments']);
    Route::post('departments',[DepartmentApiController::class,'departmentCreate']);
    Route::get('departments/{id}',[DepartmentApiController::class,'departmentDetail']);
    Route::delete('departments/{id}',[DepartmentApiController::class,'departmentDelete']);
    Route::put('departments/{id}/update',[DepartmentApiController::class,'departmentUpdate']);
    Route::post('/logout',[AuthApiController::class,'logout']);// logout ka login lote htrr tae condition mhr pl work mel so auth:sanctum mhr htae trr

});

Route::get('academics',[AcademicApiController::class,'academics']);
Route::post('academics',[AcademicApiController::class,'academicCreate']);
Route::get('academics/{id}',[AcademicApiController::class,'academicDetail']);
Route::delete('academics/{id}',[AcademicApiController::class,'academicDelete']);
Route::put('academics/{id}/update',[AcademicApiController::class,'academicUpdate']);

Route::get('time_tables',[TimeTableApiController::class,'timetables']);
Route::post('time_tables',[TimeTableApiController::class,'timetableCreate']);
Route::get('time_tables/{id}',[TimeTableApiController::class,'timetableDetail']);
Route::delete('time_tables/{id}',[TimeTableApiController::class,'timetableDelete']);
Route::patch('time_tables/{id}/update',[TimeTableApiController::class,'timetableUpdate']);

Route::get('assignments',[AssignmentApiController::class,'assignments']);
Route::post('assignments',[AssignmentApiController::class,'assignmentCreate']);
Route::get('assignments/{id}',[AssignmentApiController::class,'assignmentDetail']);
Route::delete('assignments/{id}',[AssignmentApiController::class,'assignmentDelete']);
Route::post('assignments/{id}/update',[AssignmentApiController::class,'assignmentUpdate']);

Route::get('events',[EventApiController::class,'events']);
Route::post('events',[EventApiController::class,'eventCreate']);
Route::get('events/{id}',[EventApiController::class,'eventDetail']);
Route::delete('events/{id}',[EventApiController::class,'eventDelete']);
Route::post('events/{id}/update',[EventApiController::class,'eventUpdate']);