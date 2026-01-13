<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\department;
use App\Models\academic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\UpdateAssignmentRequest;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{

public function index(Request $request)
{
   $search = $request->input('assignment_search');

    $query = Assignment::query();

    if ($search) {
        $columns = Schema::getColumnListing('assignments');

        $query->where(function($q) use ($columns, $search) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$search}%");
            }

            $q->orWhereHas('department', function($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            });

            $q->orWhereHas('academic', function($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            });
        });
    }


    $assignment = $query->paginate(3);
    $assignment->appends($request->only('assignment_search'));

    return view('assignment.index', compact('assignment'));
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
        $department = Department::all();
        $academic = Academic::all();
        return view('assignment.create',compact('department','academic'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAssignmentRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAssignmentRequest $request)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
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
        return redirect()->route('assignments.index')->with('success', 'New Assignment Successfully Saved!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\Response
     */
    public function show(Assignment $assignment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\Response
     */
    public function edit(Assignment $assignment)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $department = Department::all();
        $academic = Academic::all();
        return view('assignment.edit',compact('assignment','department','academic'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAssignmentRequest  $request
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAssignmentRequest $request, Assignment $assignment)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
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
        return redirect()->route('assignments.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Assignment $assignment)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        if ($assignment->file && Storage::disk('public')->exists($assignment->file)) {
        Storage::disk('public')->delete($assignment->file);
    }
        
        $assignment->delete();
        return back();
    }
    public function viewFile(Assignment $assignment)
{
    if (!$assignment->file || !Storage::disk('public')->exists($assignment->file)) {
        return redirect()->back()->with('error', 'File not found.');
    }

    return response()->file(storage_path('app/public/' . $assignment->file));
}
}
