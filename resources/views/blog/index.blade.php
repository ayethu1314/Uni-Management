@extends('index')
@section('content')

<div class="container my-4" style="max-width: 900px;">
    
    {{-- 🌟 Page Title --}}
    <div class="text-center mb-4" >
        <h2 class="fw-bold"style="color: #b580b5ff;" >
            <i class="fa-solid fa-comments me-2"></i> Discussion Board
        </h2>
        <p class="text-muted mb-0">Share your thoughts and connect with others!</p>
    </div>

    {{-- 📝 Create New Post --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body d-flex align-items-start">
            <img src="{{ Auth::user()->profile_image 
                        ? asset('storage/' . Auth::user()->profile_image) 
                        : asset('dist/assets/img/user2-160x160.jpg') }}"
                 class="rounded-circle me-3"
                 width="40" height="40"
                 title="Your Profile"
                 onclick="window.location.href='{{ route('users.show', Auth::user()->id) }}'"
                 style="cursor:pointer;">
            <form action="{{ route('blogs.store') }}" method="POST" class="flex-grow-1">
                @csrf
                <textarea name="content" class="form-control border-0 bg-light rounded-3 shadow-sm" 
                          rows="3" placeholder="What's on your mind, {{ Auth::user()->name }}?" required></textarea>
                <div class="text-end mt-2">
                    <button class="btn btn-primary px-4 rounded-pill">
                        <i class="bi bi-send-fill me-1"></i> Post
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 📢 Posts Feed --}}
    @foreach($blogs as $blog)
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body pb-2">
            {{-- Post Header --}}
            <div class="d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    @if(Auth::id() == $blog->user_id)
                        {{-- If the logged-in user owns this post → link to their profile --}}
                        <a href="{{ route('users.show', Auth::user()->id) }}">
                            <img src="{{ $blog->user->profile_image 
                                        ? asset('storage/' . $blog->user->profile_image) 
                                        : asset('dist/assets/img/user2-160x160.jpg') }}"
                                 class="rounded-circle me-2"
                                 width="40" height="40"
                                 title="View your profile">
                        </a>
                    @else
                        {{-- Other user (non-clickable) --}}
                        <img src="{{ $blog->user->profile_image 
                                    ? asset('storage/' . $blog->user->profile_image) 
                                    : asset('dist/assets/img/user2-160x160.jpg') }}"
                             class="rounded-circle me-2"
                             width="40" height="40"
                             title="{{ $blog->user->name }}">
                    @endif

                    <div>
                        <div class="d-flex align-items-center">
                            <strong>{{ $blog->user->name }}</strong>
                            <span class="badge ms-2 text-white text-capitalize" 
                                style="background-color: #b580b5ff;">
                                {{ $blog->user->role }}
                            </span>
                        </div>
                        <small class="text-muted">{{ $blog->created_at->diffForHumans() }}</small>
                    </div>
                </div>

                {{-- Post Menu --}}
                <div>
                    @if(Auth::user()->role == 'admin' || Auth::id() == $blog->user_id)
                        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#editPostModal{{ $blog->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onclick="return confirm('Delete this post?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Post Content --}}
            <div class="mt-3 ms-1" style="white-space: pre-line;">{{ $blog->content }}</div>
        </div>

        {{-- Post Actions --}}
        <div class="px-3 pb-2 border-top pt-2 text-muted small d-flex justify-content-around">
            <button class="btn btn-sm text-secondary"><i class="bi bi-hand-thumbs-up"></i> Like</button>
            <button class="btn btn-sm text-secondary"><i class="bi bi-chat"></i> Comment</button>
        </div>

        {{-- Comments Section --}}
        <div class="bg-light p-3 border-top rounded-bottom">
            @foreach($blog->comments as $comment)
            <div class="d-flex mb-2">
                <img src="{{ $comment->user->profile_image 
                            ? asset('storage/' . $comment->user->profile_image) 
                            : asset('dist/assets/img/user2-160x160.jpg') }}"
                     class="rounded-circle me-2" width="35" height="35">
                <div class="bg-white rounded-3 p-2 flex-grow-1 shadow-sm">
                    <strong>{{ $comment->user->name }}</strong>
                    <p class="mb-1 small">{{ $comment->comment }}</p>
                    <div class="text-muted small d-flex justify-content-between">
                        <span>{{ $comment->created_at->diffForHumans() }}</span>
                        @if(Auth::user()->role == 'admin' || Auth::id() == $comment->user_id)
                            <div>
                                <button class="btn btn-sm btn-outline-warning btn-sm py-0 px-1" data-bs-toggle="modal" data-bs-target="#editCommentModal{{ $comment->id }}"><i class="bi bi-pencil"></i></button>
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline" onclick="return confirm('Delete comment?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger btn-sm py-0 px-1"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Comment Edit Modal --}}
            <div class="modal fade" id="editCommentModal{{ $comment->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header bg-warning text-white">
                                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Comment</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <textarea name="comment" class="form-control" rows="3" required>{{ $comment->comment }}</textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-sm btn-outline-success"><i class="bi bi-check-circle"></i> Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Add New Comment --}}
            <form action="{{ route('comments.store') }}" method="POST" class="d-flex mt-3">
                @csrf
                <input type="hidden" name="blog_id" value="{{ $blog->id }}">
                <img src="{{ Auth::user()->profile_image 
                            ? asset('storage/' . Auth::user()->profile_image) 
                            : asset('dist/assets/img/user2-160x160.jpg') }}"
                     class="rounded-circle me-2" width="35" height="35">
                <input type="text" name="comment" class="form-control rounded-pill shadow-sm" placeholder="Write a comment..." required>
            </form>
        </div>
    </div>

    {{-- Post Edit Modal --}}
    <div class="modal fade" id="editPostModal{{ $blog->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('blogs.update', $blog->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Post</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <textarea name="content" class="form-control" rows="4" required>{{ $blog->content }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-outline-success"><i class="bi bi-check-circle"></i> Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection
