<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Http\Resources\DepartmentResource;

class DepartmentApiController extends Controller
{
    public function departments(){
        //  
        $departments = Department::all()
        ->filter(fn($department) => $department->id % 2 == 0) // Even only
        ->values(); // re-index
 
    return DepartmentResource::collection($departments);
    }
    public function departmentDetail($id){
        $department = Department::findOrFail($id);
         return new DepartmentResource($department);
    }
    public function departmentDelete($id){
        $department = Department::findOrFail($id);
        if($department){
            $department->delete();
        }
    }
    public function departmentUpdate($id,Request $request){

        // return $request;

        $department = Department::findOrFail($id);
        $request->validate([
            'name'=> 'required|string',
            'content'=> 'nullable|string',
        ]);
        $department->update($request->all());

    }
    public function departmentCreate(Request $request){
        $request->validate([
            'name' => 'required|string',
            'content'=> 'nullable|string',
        ]);
        $department = new Department();
        $department->name = $request->name;
        $department->content = $request->content;
        $department->save();
        return response()->json([
        'message' => 'Department created successfully',
        'data' => $department
        ]);
    }
}
