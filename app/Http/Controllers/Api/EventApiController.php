<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\department;
use App\Models\academic;

class EventApiController extends Controller
{
    public function events(){
        $events = Event::all();
        return $events;
    }
    public function eventDetail($id){
        $event = Event::findOrFail($id);
        return $event;
    }
    public function eventDelete($id){
        $event = Event::findOrFail($id);
        if($event){
            $event->delete();
        }
    }
    public function eventUpdate($id,Request $request){
        // return $request;
        $event = Event::findOrFail($id);
        $request->validate([
            'name'=> 'required|string',
            'content'=> 'nullable|string',
        ]);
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
        return response()->json([
        'message' => 'Event updated successfully',
        'data' => $event
        ]);
    }
    public function eventCreate(Request $request){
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
        return response()->json([
        'message' => 'Event created successfully',
        'data' => $event
        ]);
    }
}
