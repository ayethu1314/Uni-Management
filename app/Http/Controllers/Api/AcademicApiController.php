<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Academic;

class AcademicApiController extends Controller
{
    public function academics(){
        $academics = Academic::all();
        return $academics;
    }
    public function academicDetail($id){
        $academic = Academic::findOrFail($id);
        return $academic;
    }
    public function academicDelete($id){
        $academic = Academic::findOrFail($id);
        if($academic){
            $academic->delete();
        }
    }
    public function academicUpdate($id,Request $request){
        $academic = Academic::findOrFail($id);
        $academic->name = $request->name;
        $academic->semester = $request->semester;
        $academic->update();
        return response()->json([
        'message' => 'Academic updated successfully',
        'data' => $academic
        ]);
    }
    public function academicCreate(Request $request){
        $academic = new Academic();
        $academic->name = $request->name;
        $academic->semester = $request->semester;
        $academic->save();
        return response()->json([
        'message' => 'Academic created successfully',
        'data' => $academic
        ]);
    }
}
