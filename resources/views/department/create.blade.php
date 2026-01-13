@extends('index')
@section('content')
 
<div class="container">
    <div class="row">
        <div class="col-md-8">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Department Information</div>
                <div class="card-body">
                    <form action="{{ route('departments.store') }}" method="post">
                            @csrf
                       
                           
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="department" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" id="department">
                                </div>
                                <div class="mb-3">
                                    <label for="department" class="form-label">Content</label>
                                    <input type="text" name="content" class="form-control" id="department">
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
        alert("Department Successfully Saved!");
        return true; 
    }
</script> --}}
@endsection