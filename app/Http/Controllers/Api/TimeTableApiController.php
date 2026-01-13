<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TimeTable;
use App\Models\department;
use App\Models\academic;
use Facade\FlareClient\Time\Time;
use Illuminate\Http\Request;

class TimeTableApiController extends Controller
{
    public function timetables(){
        $timetables = TimeTable::all();
        return $timetables;
    }
    public function timetableDetail($id){
        $timetable = TimeTable::findOrFail($id);
        return $timetable;
    }
    public function timetableDelete($id){
        $timetable = TimeTable::findOrFail($id);
        if($timetable){
         $timetable->delete();
        }
    }
    public function timetableUpdate($id,Request $request){
        $timetable = TimeTable::findOrFail($id);
        $timetable->department_id=$request->department_id;
        $timetable->academic_id=$request->academic_id;
        $timetable->starttime=$request->starttime;
        $timetable->endtime=$request->endtime;
        $timetable->day=$request->day;
        $timetable->teacher=$request->teacher;
        $timetable->update();
        return response()->json([
        'message' => 'Time Table updated successfully',
        'data' => $timetable
        ]);
    }
    public function timetableCreate(Request $request){
         $timetable = new TimeTable();
        $timetable->department_id=$request->department_id;
        $timetable->academic_id=$request->academic_id;
        $timetable->starttime=$request->starttime;
        $timetable->endtime=$request->endtime;
        $timetable->day=$request->day;
        $timetable->teacher=$request->teacher;
        $timetable->save();
        return response()->json([
        'message' => 'Time Table created successfully',
        'data' => $timetable
        ]);
    }
}
