<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\department;
use App\Models\academic;
use Illuminate\Support\Facades\Storage;

class AssignmentApiController extends Controller
{
    public function assignments(){
        $assignments = Assignment::all();
        return $assignments;
    }
    public function assignmentDetail($id){
        $assignment = Assignment::findOrFail($id);
        return $assignment;
    }
    public function assignmentDelete($id){
        $assignment = Assignment::findOrFail($id);
        if($assignment){
            $assignment->delete();
        }
    }
    public function assignmentUpdate($id,Request $request){
        $assignment = Assignment::findOrFail($id);
        $assignment->department_id = $request->department_id;
        $assignment->academic_id = $request->academic_id;
        $assignment->name = $request->name;
        $assignment->deadline = $request->deadline;
         if ($request->hasFile('file')) {

        if ($assignment->file && Storage::disk('public')->exists($assignment->file)) {
            Storage::disk('public')->delete($assignment->file);
        }

        $path = $request->file('file')->store('assignments', 'public');
        $assignment->file = $path;
    }
        $assignment->save();
        return response()->json([
        'message' => 'Assignment updated successfully',
        'data' => $assignment
        ]);
    }
    public function assignmentCreate(Request $request){
        $assignment = new Assignment();
        $assignment->department_id = $request->department_id;
        $assignment->academic_id = $request->academic_id;
        $assignment->name = $request->name;
        $assignment->deadline = $request->deadline;
        if ($request->hasFile('file')) {
        $path = $request->file('file')->store('assignments', 'public');
        $assignment->file = $path;
    }
        $assignment->save();
        return response()->json([
        'message' => 'Assignment created successfully',
        'data' => $assignment
        ]);
    }
}
