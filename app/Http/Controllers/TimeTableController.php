<?php

namespace App\Http\Controllers;

use App\Models\TimeTable;
use App\Models\department;
use App\Models\academic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTimeTableRequest;
use App\Http\Requests\UpdateTimeTableRequest;


class TimeTableController extends Controller
{
    public function index(Request $request)
    {
       $search = $request->input('timetable_search');

       $query = TimeTable::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('day', 'like', "%{$search}%")
                ->orWhere('teacher', 'like', "%{$search}%");

                $q->orWhere('starttime', 'like', "%{$search}%")
                ->orWhere('endtime', 'like', "%{$search}%");

                $q->orWhereHas('department', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                });

                $q->orWhereHas('academic', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                });
                });
            }

        $timeTable = $query->paginate(3);
        $timeTable->appends($request->only('timetable_search'));
        return view('timetable.index', compact('timeTable'));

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
        return view('timetable.create',compact('department','academic'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTimeTableRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTimeTableRequest $request)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $timeTable = new TimeTable();
        $timeTable->department_id=$request->department_id;
        $timeTable->academic_id=$request->academic_id;
        $timeTable->starttime=$request->starttime;
        $timeTable->endtime=$request->endtime;
        $timeTable->day=$request->day;
        $timeTable->teacher=$request->teacher;
        $timeTable->save();
        return redirect()->route('time_tables.index')->with('success','New Time Table Successfully Saved!!');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TimeTable  $timeTable
     * @return \Illuminate\Http\Response
     */
    public function show(TimeTable $timeTable)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TimeTable  $timeTable
     * @return \Illuminate\Http\Response
     */
    public function edit(TimeTable $timeTable)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $department = Department::all();
        $academic = Academic::all();
        return view('timetable.edit',compact('timeTable','department','academic'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTimeTableRequest  $request
     * @param  \App\Models\TimeTable  $timeTable
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTimeTableRequest $request, TimeTable $timeTable)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $timeTable->department_id=$request->department_id;
        $timeTable->academic_id=$request->academic_id;
        $timeTable->starttime=$request->starttime;
        $timeTable->endtime=$request->endtime;
        $timeTable->day=$request->day;
        $timeTable->teacher=$request->teacher;
        $timeTable->update();
        return redirect()->route('time_tables.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TimeTable  $timeTable
     * @return \Illuminate\Http\Response
     */
    public function destroy(TimeTable $timeTable)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $timeTable->delete();
        return back();
    }
}
