@extends('index')
@section('content')

<div class="container">
    @error('name')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header" style="color:#b580b5ff;"><h3>Academic Information</h3></div>
                <div class="card-body">
                    <form action="{{ route('academics.store') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" id="name">
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="text" name="semester" class="form-control" id="semester">
                        </div>
                         <button class="btn btn-primary">Create</button>
                         <button type="reset" class="btn btn-secondary">Cancel</button>


                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <script>
    function showAlert() {
        alert("Academic Year successfully Saved!");
        return true; 
    }
</script> --}}
@endsection