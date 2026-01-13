@extends('index')
@section('content')
 
<div class="container">
    <div class="row">
        <div class="col-md-8">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Time Table Information</div>
                <div class="card-body">
                    <form action="{{ route('time_tables.store') }}" method="post">
                            @csrf
                            <div class="col-md-12">
                                 <label class="form-label">Department</label>
                                <select class="form-select mb-3" name="department_id">
                                    <option selected>Select Department</option>
                                        @foreach($department as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                </select>
                                 <label class="form-label">Academic Year</label>
                                <select class="form-select mb-3" name="academic_id" aria-label="Default select">
                                    <option selected>Select Academic Year</option>
                                        @foreach($academic as $academic)
                                    <option value="{{ $academic->id }}">{{ $academic->name }}</option>
                                        @endforeach
                                </select>
                                <div class="mb-3">
                                    <label for="starttime" class="form-label">Start Time</label>
                                    <input type="time" name="starttime" class="form-control" id="starttime">
                                </div>
                                </select>
                                <div class="mb-3">
                                    <label for="endtime" class="form-label">End Time</label>
                                    <input type="time" name="endtime" class="form-control" id="endtime">
                                </div>
                                <label for="day" class="form-label">Day</label>
                                <select class="form-select mb-3" name="day">
                                    <option selected>Choose Day</option>
                                    <option value="Monday">Monday</option>
                                    <option value="Tuesday">Tuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                    <option value="Saturday">Saturday</option>
                                    <option value="Sunday">Sunday</option>
                                </select>
                                <div class="mb-3">
                                    <label for="teacher" class="form-label">Teacher</label>
                                    <input type="text" name="teacher" class="form-control" id="teacher">
                                </div>
                             
                            </div>
 
                            <button type="submit" class="btn btn-primary">Create</button>
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <script>
    function showAlert() {
        alert("Time Table Successfully Saved!");
        return true; 
    }
</script>  --}}
@endsection