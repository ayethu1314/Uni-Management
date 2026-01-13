@extends('index')
@section('content')

<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center" style="color:#b580b5ff;">
            <h3 class="mb-0">Event List</h3>

            <div class="d-flex">
                
                <form method="GET" action="{{ route('events.index') }}" class="d-flex me-2"enctype="multipart/form-data" enctype="multipart/form-data">
                    <input type="text" name="event_search" class="form-control me-2" placeholder="Search..." value="{{ request('event_search') }}"
                    oninput="if(this.value.trim() === '') { this.form.submit(); }">
                </form>
                @if(Auth::user()->role === 'admin'||Auth::user()->role === 'teacher')
                    <a href="{{ route('events.create') }}" class="btn btn-success">Add Event</a>
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                @foreach($event as $noti)
                <div class="col-sm-6 col-md-4 mb-4">
                    <!-- Inner Event Card -->
                    <div class="card h-100 shadow-sm border-0 hover-card">
                        @if($noti->event_image)
                            <img src="{{ asset('storage/events/'.$noti->event_image) }}" class="card-img-top" alt="{{ $noti->name }}">

                        @else
                            <img src="{{ asset('images/default-event.jpg') }}" class="card-img-top" alt="Default Image">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $noti->title }}</h5>
                            <p class="card-text">{{ Str::limit($noti->description, 120) }}</p>
                            <p class="mb-1"><strong>Date:</strong> {{ $noti->date ? \Carbon\Carbon::parse($noti->date)->format('d M Y') : 'N/A' }}</p>
                            <p class="mb-1"><strong>Location:</strong> {{ $noti->location ?? 'N/A' }}</p>

                           <div class="d-flex justify-content-center gap-2">
                               
                                <a href="{{ route('events.edit', $noti->id) }}" 
                                class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" 
                                title="Edit Event">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('events.destroy', $noti->id) }}" method="POST" 
                                    onsubmit="return confirm('Are you sure to delete this event?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1" title="Delete Event">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                    <!-- End Inner Event Card -->
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-end">
        {{ $event->links('pagination::bootstrap-4') }}
    </div>
</div>

<style>
.hover-card:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
</style>

@endsection
