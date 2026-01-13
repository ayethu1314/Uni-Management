@extends('index')
@section('content')
 
<div class="container">
    <div class="row">
        <div class="col-md-8">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Assignment Information</div>
                <div class="card-body">
                    <form action="{{ route('assignments.update',$assignment->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="col-md-12">
                                 <label class="form-label">Department</label>
                                <select class="form-select mb-3" name="department_id">
                                    <option selected>Select Department</option>
                                        @foreach($department as $department)
                                    <option value="{{ $department->id }}"{{ $department->id == $assignment->department_id ? 'selected':'' }}>{{ $department->name }}</option>
                                        @endforeach
                                </select>
                                 <label class="form-label">Academic Year</label>
                                <select class="form-select mb-3" name="academic_id" aria-label="Default select">
                                    <option selected>Select Academic Year</option>
                                        @foreach($academic as $academic)
                                    <option value="{{ $academic->id }}"{{ $academic->id == $assignment->academic_id ? 'selected':'' }}>{{ $academic->name }}</option>
                                        @endforeach
                                </select>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Assignment Name</label>
                                    <input type="text" name="name" class="form-control" id="name" value="{{ $assignment->name }}">
                                </div>
                                <div class="mb-3">
                                    <label for="deadline" class="form-label">Deadline</label>
                                    <input type="date" name="deadline" class="form-control" id="deadline" value="{{ $assignment->deadline }}">
                                </div>
                                <div class="mb-3">
                                        <label class="form-label">Current File</label><br>
                                        @if($assignment->file)
                                            <div class="border p-2 rounded bg-light">
                                                <strong>📁 {{ basename($assignment->file) }}</strong><br>
                                                
                                            </div>
                                        @else
                                            <span class="text-muted">No file uploaded yet</span>
                                        @endif
                                </div>
                                 <div class="mb-3">
                                    <label for="file" class="form-label">Replace File (optional)</label>
                                    <input type="file" name="file" class="form-control" id="file">
                                    <small class="text-muted">Leave empty if you don’t want to change the file.</small>
                                </div>
                            </div>
 
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('assignments.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
 
@endsection