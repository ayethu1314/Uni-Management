@extends('index')
@section('content')
<div class="container mt-4">
    <h3>Edit Post</h3>
    <form action="{{ route('blogs.update', $blog->id) }}" method="POST">
        @csrf
        @method('PUT')
        <textarea name="content" class="form-control" rows="4" required>{{ $blog->content }}</textarea>
        <a href="{{ route('blogs.index') }}" class="btn btn-primary mt-3">Update</a>
    </form>
</div>
@endsection
