<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreDepartmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateDepartmentRequest;

use App\Models\Department;

class DepartmentController extends Controller
{

public function index(Request $request)
{
    $search = $request->input('department_search');

    $query = Department::query();

    if ($search) {
        $columns = Schema::getColumnListing('departments'); // local columns
        $query->where(function($q) use ($columns, $search) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$search}%");
            }
        });
    }


    $department = $query->paginate(3);
    $department->appends($request->only('department_search', 'alphabet'));

    return view('department.index', compact('department'));
}



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        return view('department.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDepartmentRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDepartmentRequest $request)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $department = new Department();
        $department->name = $request->name;
        $department->content = $request->content;
        $department->save();
        return redirect()->route('departments.index')->with('success','New Department Successfully Saved!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\department  $department
     * @return \Illuminate\Http\Response
     */
    public function show(Department $Department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\department  $department
     * @return \Illuminate\Http\Response
     */
    public function edit(Department $department)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        return view('department.edit',compact('department'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDepartmentRequest  $request
     * @param  \App\Models\Department  $department     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDepartmentRequest $request, Department $department)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $department->name = $request->name;
        $department->content = $request->content;
        $department->update();
        return redirect()->route('departments.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\department  $department
     * @return \Illuminate\Http\Response
     */
    public function destroy(Department $department)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $department->delete();
        return back();
    }
}
