@extends('index')
@section('content')
 
<div class="container">
    <div class="row">
        <div class="col-md-8">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Event Information</div>
                <div class="card-body">
                    <form action="{{ route('events.update',$event->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="col-md-12">
                                 <label class="form-label">Department</label>
                                <select class="form-select mb-3" name="department_id">
                                    <option selected>Select Department</option>
                                        @foreach($department as $department)
                                    <option value="{{ $department->id }}"{{ $department->id == $event->department_id ? 'selected':'' }}>{{ $department->name }}</option>
                                        @endforeach
                                </select>
                                 <label class="form-label">Academic Year</label>
                                <select class="form-select mb-3" name="academic_id" aria-label="Default select">
                                    <option selected>Select Academic Year</option>
                                        @foreach($academic as $academic)
                                    <option value="{{ $academic->id }}"{{ $academic->id == $event->academic_id ? 'selected':'' }}>{{ $academic->name }}</option>
                                        @endforeach
                                </select>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Event Name</label>
                                    <input type="text" name="name" class="form-control" id="name" value="{{ $event->name }}">
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id="description" rows="4" >{{ old('description',$event->description) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control" id="date" value="{{ old('date', $event->date->format('Y-m-d')) }}">
                                </div>
                                <div class="mb-3">
                                    <label for="location" class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control" id="location" value="{{ $event->location }}">
                                </div>
                                <div class="mb-3">
                                    <label for="event_image" class="form-label">Current Event Image</label>
                                    <p><img src="{{ $event->event_image ? asset('storage/events/'.$event->event_image) : asset('images/default-event.jpg') }}" 
                                        alt="Event Image"  width="80" height="80"></p>
                                    {{-- <img src="" alt="Event event_image" width="200"> --}}
                                    <input type="file" name="event_image" class="form-control" id="event_image"  >
                                </div>
                            </div>
 
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('events.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
 
@endsection