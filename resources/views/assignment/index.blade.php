@extends('index')
@section('content')

<div class="container">
    @if(session('success'))
        <div id="success-message" class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row">
        <div class="col md-12">
            <div class="card" >
                <div class="card-header d-flex justify-content-between"style="color:#b580b5ff;"><h3 class="flex-grow-1">Assignment List</h3>
                    <form method="GET" action="{{ route('assignments.index') }}" class="d-flex mb-2 mb-md-0">
                        <input type="text" name="assignment_search" class="form-control me-2" placeholder="Search..." value="{{ request('assignment_search') }}"
                        oninput="if(this.value.trim() === '') { this.form.submit(); }">
                        {{-- <button type="submit" class="btn btn-primary me-2 btn-sm">Search</button> --}}
                        {{-- <a href="{{ route('assignments.index') }}" class="btn btn-secondary me-2">Clear</a> --}}
                    </form>
                    @if(Auth::user()->role === 'admin'||Auth::user()->role === 'teacher')
                     <a href="{{ route('assignments.create') }}" class="btn btn-success">Add Assignment</a>
                     @endif
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Department</th>
                                <th scope="col" class="text-nowrap">Academic Year</th>
                                <th scope="col" class="text-nowrap">Assignment Name</th>
                                <th scope="col">Deadline</th>
                                <th scope="col" class="text-nowrap">Assignment File</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($assignment as $assign)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span style="color: {{ $assign->department?->name ? 'black' : 'red' }};">
                                        {{ $assign->department?->name ?? 'Deleted' }}
                                    </span>
                                </td>
                                <td>
                                    <span style="color: {{ $assign->academic?->name ? 'black' : 'red' }};">
                                        {{ $assign->academic?->name ?? 'Deleted' }}
                                    </span>
                                </td>
                                <td>{{ $assign->name }}</td>
                                <td>{{ $assign->deadline }}</td>
                                <td>   @if($assign->file)
                                        <div class="d-flex flex-column">
                                            <span class="mb-1">{{ basename($assign->file) }}</span>

                                            <div class="d-flex gap-2">
                                                <a href="{{ route('assignments.file', $assign->id) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                                <a href="{{ asset('storage/' . $assign->file) }}" download class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">No File</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                     <a href="{{ route('assignments.edit',$assign->id) }}" class="btn btn-warning text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                            <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('assignments.destroy',$assign->id) }}" method="post" class="d-inline-block"onsubmit="return confirm('Are you sure to delete!!!');" >
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-danger text-white">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                            </svg>

                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end me-2">
                 {{ $assignment->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    setTimeout(function() {
        let msg = document.getElementById('success-message');
        if (msg) {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }
    }, 3000);
</script>
@endsection