@extends('index')
@section('content')

<div class="container">
    @if(session('success'))
        <div id="success-message" class="alert alert-success">{{ session('success') }}</div>
    @endif
     @if(session('error'))
        <div id="error-message" class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card" >

                <!-- Card Header -->
                <div class="card-header d-flex justify-content-between align-items-center"style="color:#b580b5ff">
                    <h3 class="flex-grow-1"><i class="bi bi-people-fill me-2"></i>User List</h3>

                    <!-- Search -->
                    <form method="GET" action="{{ route('users.index') }}" class="d-flex mb-2 mb-md-0">
                        <input type="text" name="users_search" class="form-control me-2"
                               placeholder="Search..." value="{{ request('users_search') }}"
                               oninput="if(this.value.trim() === '') { this.form.submit(); }">
                    </form>

                   
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('users.create') }}" class="btn btn-success ">Add User</a>
                    @endif
                </div>

                
                <div class="card-body table-responsive">
                    <table class="table table-hover" style="width:100%;">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Profile</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Department</th>
                                <th class="text-nowarp">Academic Year</th>
                                <th>Phone</th>
                                <th>Age</th>
                                <th>Address</th>
                                <th>Roll No.</th>
                                <th class="text-nowrap">Father Name</th>
                                <th>NRC</th>
                                <th>Password</th>
                                <th>Gender</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($users as $info)
                                <tr>
                                    <!-- Profile Image -->
                                    <td>
                                        @if($info->profile_image)
                                            <img src="{{ asset('storage/'.$info->profile_image) }}" 
                                                 alt="Profile" class="rounded-circle" width="50" height="50">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>

                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $info->name }}</td>
                                    <td>{{ $info->email }}</td>
                                    <td>{{ ucfirst($info->role) }}</td>
                                    <td>{{ $info->department?->name ?? 'Deleted' }}</td>
                                    <td class="text-nowrap">
                                        @if($info->role === 'student')
                                            {{ $info->academic?->name ?? 'Deleted' }}- {{ $info->academic?->semester ?? 'Deleted' }}
                                        @endif
                                    </td>
                                    <td>{{ $info->phone }}</td>
                                    <td>{{ $info->age }}</td>
                                    <td>{{ $info->address }}</td>
                                    <td>{{ $info->roll_no }}</td>
                                    <td>{{ $info->father_name }}</td>
                                    <td>{{ $info->nrc }}</td>
                                    <td>{{ Str::limit($info->password, 10, '...') }}</td>
                                    <td>{{ $info->gender }}</td>

                                   
                                    <td class="text-nowrap">
                                        @if(Auth::user()->role === 'admin')
                                            <a href="{{ route('users.edit', $info->id) }}" class="btn btn-warning btn-sm text-white mb-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                                    <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
                                                </svg>
                                            </a>

                                            <form action="{{ route('users.destroy', $info->id) }}" method="POST" class="d-inline-block"
                                                  onsubmit="return confirm('Are you sure to delete?');">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger btn-sm text-white">
                                                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                                </svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">No Actions</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end me-2">
                    {{ $users->links('pagination::bootstrap-4') }}
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Success message fade out -->
<script>
    setTimeout(function() {
        let msg = document.getElementById('success-message');
        if (msg) {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }
    }, 3000);
    setTimeout(function() {
        let msg = document.getElementById('error-message');
        if (msg) {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }
    }, 3000);
</script>

@endsection
