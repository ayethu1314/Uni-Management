<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserApiController extends Controller
{
    public function users(){
        $users = User::all();
        return $users;
    }
    public function userDetail($id){
        $user = User::findOrFail($id);
        return $user;
    }
    public function userDelete($id){
        $users = User::findOrFail($id);
        if($users){
            $users->delete();
        }
    }
    public function userUpdate($id,Request $request){
        // return $request;
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role' => 'sometimes|in:student,teacher,admin',
            'department_id' => 'nullable|exists:departments,id',
            'academic_id' => 'nullable|exists:academics,id',
            'roll_no' => 'nullable|string|max:50',
            'father_name' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'nrc' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'age' => 'nullable|integer|min:1|max:120',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $user->update($request->all());
        return response()->json([
        'message' => 'User updated successfully',
        'data' => $user
        ]);
    }
    public function userCreate (Request $request){

         $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:student,teacher,admin',
            'department_id' => 'nullable|exists:departments,id',
            'academic_id' => 'nullable|exists:academics,id',
            'roll_no' => 'nullable|string|max:50',
            'father_name' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'nrc' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'age' => 'nullable|integer|min:1|max:120',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
         $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // hashed password
            'role' => $request->role,
            'department_id' => $request->department_id,
            'academic_id' => $request->academic_id,
            'roll_no' => $request->roll_no,
            'father_name' => $request->father_name,
            'gender' => $request->gender,
            'nrc' => $request->nrc,
            'phone' => $request->phone,
            'age' => $request->age,
            'address' => $request->address,
            'profile_image' => $imagePath,
        ]);
        return response()->json([
        'message' => 'User created successfully',
        'data' => $user
        ]);
    }
}
