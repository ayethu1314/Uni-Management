<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreAcademicRequest;
use App\Http\Requests\UpdateAcademicRequest;

class AcademicController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index(Request $request)
{
    $search = $request->input('academic_search');

    $query = Academic::query();

    if ($search) {
        $columns = Schema::getColumnListing('academics'); 
        $query->where(function($q) use ($columns, $search) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', "%{$search}%");
            }
        });
    }

    $academic = $query->paginate(3); 
    $academic->appends($request->only('academic_search'));

    return view('academic.index', compact('academic'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(Auth::user()->role !== 'admin' && Auth::user()->role !== 'teacher') {
            abort(403); 
        }
        return view('academic.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAcademicRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAcademicRequest $request)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $academic = new Academic();
        $academic->name = $request->name;
        $academic->semester = $request->semester;
        $academic->save();
        return redirect()->route('academics.index')->with('success','New Academic Year Successfully Saved!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\academic  $academic
     * @return \Illuminate\Http\Response
     */
    public function show(academic $academic)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\academic  $academic
     * @return \Illuminate\Http\Response
     */
    public function edit(Academic $academic)
    {
         if(Auth::user()->role ==='student') {
            abort(403); 
        }
        return view('academic.edit',compact('academic'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAcademicRequest  $request
     * @param  \App\Models\academic  $academic
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAcademicRequest $request, Academic $academic)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $academic->name = $request->name;
        $academic->semester = $request->semester;
        $academic->update();
        return redirect()->route('academics.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Academic  $academic
     * @return \Illuminate\Http\Response
     */
    public function destroy(Academic $academic)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $academic->delete();
        return back();
    }
}
