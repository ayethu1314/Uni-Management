@extends('index')
@section('content')
<div class="container mt-4">
    <h3>Edit Comment</h3>
    <form action="{{ route('comments.update', $comment->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="comment" value="{{ $comment->comment }}" class="form-control" required>
        <a href="{{ route('blogs.index') }}" class="btn btn-primary mt-3">Update</a>
    </form>
</div>
@endsection
