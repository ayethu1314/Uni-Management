<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\department;
use App\Models\academic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        {
     $search = $request->input('event_search');

    $query = Event::query();

    if ($search) {
        $columns = Schema::getColumnListing('events');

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


    $event = $query->paginate(3);
    $event->appends($request->only('event_search'));

    return view('event.index', compact('event'));
}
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
        return view('event.create',compact('department','academic'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreEventRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreEventRequest $request)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $event = new Event();
        $event->department_id = $request->department_id;
        $event->academic_id = $request->academic_id;
        $event->name = $request->name;
        $event->description = $request->description;
        $event->date = $request->date;
        $event->location = $request->location;
        if ($request->hasFile('event_image')) {
        $file = $request->file('event_image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/events', $filename);
        $event->event_image = $filename;
    }
        $event->save();
        return redirect()->route('events.index')->with('success','New Event Successfully Saved!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function edit(Event $event)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
        $department = Department::all();
        $academic = Academic::all();
        return view('event.edit',compact('event','department','academic'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateEventRequest  $request
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        if(Auth::user()->role === 'student') {
            abort(403); 
        }
         $event->department_id = $request->department_id;
        $event->academic_id = $request->academic_id;
        $event->name = $request->name;
        $event->description = $request->description;
        $event->date = $request->date;
        $event->location = $request->location;
         if ($request->hasFile('event_image')) {
        $file = $request->file('event_image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/events', $filename);
        $event->event_image = $filename;
    }

        $event->update();
        return redirect()->route('events.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
    {
         if(Auth::user()->role === 'student') {
            abort(403); 
        }
        if ($event->event_image && Storage::exists('public/events/' . $event->event_image)) {
        Storage::delete('public/events/' . $event->event_image);
    }
        $event->delete();
        return back();
    }
}
