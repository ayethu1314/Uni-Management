@extends('index')
@section('content')
 
<div class="container">
    <div class="row">
        <div class="col-md-4">
           
            <div class="card">
                <div class="card-header" style="font-size: 30px;color:#b580b5ff;">Department Information</div>
                <div class="card-body">
                    <form action="{{ route('departments.update',$department->id) }}" method="post">
                            @csrf
                            @method('PUT')
                           
                            
                                <div class="mb-3">
                                    <label for="department" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" id="department" value="{{ $department->name }}">
                                </div>
                                <div class="mb-3">
                                    <label for="department" class="form-label">Content</label>
                                    <input type="text" name="content" class="form-control" id="department" value="{{ $department->content }}">
                                </div>
                               
                             
                            
 
                            <button type="submit" class="btn btn-primary">Update</button>
                             <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
 
@endsection