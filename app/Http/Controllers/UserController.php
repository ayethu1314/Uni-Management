<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use App\Models\Academic;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{

    public function index(Request $request)
{
    $search = $request->input('users_search');

    $query = User::with(['department', 'academic']); 

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('role', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('age', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%")
              ->orWhere('roll_no', 'like', "%{$search}%")
              ->orWhere('father_name', 'like', "%{$search}%")
              ->orWhere('nrc', 'like', "%{$search}%")
              ->orWhere('gender', 'like', "%{$search}%")
              ->orWhereHas('department', function($q2) use ($search) {
                  $q2->where('name', 'like', "%{$search}%");
              })
              ->orWhereHas('academic', function($q3) use ($search) {
                  $q3->where('name', 'like', "%{$search}%");
              });
        });
    }

    $users = $query->paginate(3);
    $users->appends($request->only('users_search')); 
    return view('user.index', compact('users')); 
}


    public function create()
    {
        if(Auth::user()->role !== 'admin') {
            abort(403); 
        }

        $departments = Department::all();
        $academics = Academic::all();
        return view('user.create', compact('departments', 'academics'));
    }

    public function store(Request $request)
    {
         if(Auth::user()->role !== 'admin') {
            abort(403);
        }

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

        User::create([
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

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

  
    public function edit(User $user)
    {
       
        
        if(Auth::user()->role !== 'admin') {
            abort(403); 
        }

        $departments = Department::all();
        $academics = Academic::all();
        return view('user.edit', compact('user', 'departments', 'academics'));
    }

 
    public function update(Request $request, User $user)
    {
        if(Auth::user()->role !== 'admin') {
            abort(403); 
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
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

       
        if ($request->hasFile('profile_image')) {
            $user->profile_image = $request->file('profile_image')->store('profile_images', 'public');
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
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
        ]);

        return redirect()->route('users.index')->with('success', 'User updated!');
    }

    public function destroy(User $user)
    {
        if($user->role === 'admin'){
            return back()->with('error','You cannot delete the main admin account!!!');
        }
        if (!Auth::user()->role === 'admin') {
            abort(403);
        }

        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
        }

        $user->delete();
        return back()->with('success', 'User deleted!');
    }
   public function show(User $user)
{
    $user->load(['department', 'academic']); 
    return view('user.show', compact('user'));
}
}
