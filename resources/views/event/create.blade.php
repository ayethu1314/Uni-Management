@extends('index')
@section('content')
 
<div class="container">
    <div class="row">
        <div class="col-md-8">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Event Information</div>
                <div class="card-body">
                    <form action="{{ route('events.store') }}" method="post">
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
                                    <label for="name" class="form-label">Event Name</label>
                                    <input type="text" name="name" class="form-control" id="name">
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id="description" rows="4" placeholder="Enter event details here...."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control" id="date">
                                </div>
                                <div class="mb-3">
                                    <label for="location" class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control" id="location">
                                </div>
                                <div class="mb-3">
                                    <label for="event_image" class="form-label">Event Image</label>
                                    <input type="file" name="event_image" class="form-control" id="event_image">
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
        alert("event Successfully Saved!");
        return true; 
    }
</script> --}}
@endsection