@extends('index')
@section('content')
 
<div class="container">
    <div class="row">
        <div class="col-md-8">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Time Table Information</div>
                <div class="card-body">
                    <form action="{{ route('time_tables.update',$timeTable->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="col-md-12">
                                 <label class="form-label">Department</label>
                                <select class="form-select mb-3" name="department_id">
                                    <option selected>Select Department</option>
                                        @foreach($department as $department)
                                    <option value="{{ $department->id }}"{{ $department->id == $timeTable->department_id ? 'selected':'' }}>{{ $department->name }}</option>
                                        @endforeach
                                </select>
                                 <label class="form-label">Academic Year</label>
                                <select class="form-select mb-3" name="academic_id" aria-label="Default select">
                                    <option selected>Select Academic Year</option>
                                        @foreach($academic as $academic)
                                    <option value="{{ $academic->id }}"{{ $academic->id == $timeTable->academic->id ? 'selected':'' }}>{{ $academic->name }}</option>
                                        @endforeach
                                </select>
                                <div class="mb-3">
                                    <label for="starttime" class="form-label">Start Time</label>
                                    <input type="time" name="starttime" class="form-control" id="starttime" value="{{ $timeTable->starttime }}">
                                </div>
                                </select>
                                <div class="mb-3">
                                    <label for="endtime" class="form-label">End Time</label>
                                    <input type="time" name="endtime" class="form-control" id="endtime" value="{{ $timeTable->endtime }}">
                                </div>
                                <label for="day" class="form-label">Day</label>
                                <select class="form-select mb-3" name="day">
                                    <option selected>Choose Day</option>
                                    <option value="Monday" {{ $timeTable->day =='Monday' ? 'selected':'' }}>Monday</option>
                                    <option value="Tuesday" {{ $timeTable->day =='Tuesday' ? 'selected':'' }}>Tuesday</option>
                                    <option value="Wednesday" {{ $timeTable->day =='Wednesday' ? 'selected':'' }}>Wednesday</option>
                                    <option value="Thursday" {{ $timeTable->day =='Thursday' ? 'selected':'' }}>Thursday</option>
                                    <option value="Friday" {{ $timeTable->day =='Friday' ? 'selected':'' }}>Friday</option>
                                    
                                </select>
                                <div class="mb-3">
                                    <label for="teacher" class="form-label">Teacher</label>
                                    <input type="text" name="teacher" class="form-control" id="teacher" value="{{ $timeTable->teacher }}">
                                </div>
                             
                            </div>
 
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('time_tables.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
 
@endsection