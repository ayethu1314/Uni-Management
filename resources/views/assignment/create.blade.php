@extends('index')
@section('content')
 
<div class="container">
    @error('name')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
    <div class="row">
        <div class="col-md-8">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Assignment Information</div>
                <div class="card-body">
                    <form action="{{ route('assignments.store') }}" method="post" enctype="multipart/form-data">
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
                                    <label for="name" class="form-label">Assignment Name</label>
                                    <input type="text" name="name" class="form-control" id="name">
                                </div>
                                <div class="mb-3">
                                    <label for="deadline" class="form-label">Deadline</label>
                                    <input type="date" name="deadline" class="form-control" id="deadline">
                                </div>
                                <div class="mb-3">
                                    <label for="file" class="form-label">Assignment File</label>
                                    <input type="file" name="file" class="form-control" id="file">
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
        alert("Assignment Successfully Saved!");
        return true; 
    }
</script> --}}
@endsection