@extends('index')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header" style="color:#b580b5ff;"><h3>Academic Information</h3></div>
                <div class="card-body">
                    <form action="{{ route('academics.update',$academic->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" id="name" value="{{ $academic->name }}">
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="text" name="semester" class="form-control" id="semester" value="{{ $academic->semester }}">
                        </div>
                         <button class="btn btn-primary">Update</button>
                         <a href="{{ route('academics.index') }}" class="btn btn-secondary">Cancel</a>
                         
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection