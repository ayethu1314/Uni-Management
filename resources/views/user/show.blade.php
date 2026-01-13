@extends('index')
@section('content')

<div class="container mt-5">
    <div class="card shadow-lg border-0" style="border-radius: 1rem;">
        <div class="row g-0">
            
            {{-- LEFT COLUMN: PROFILE SECTION --}}
            <div class="col-md-4 text-center text-white d-flex flex-column align-items-center justify-content-center p-4" 
                 style="background-color: #b580b5ff; border-top-left-radius: 1rem; border-bottom-left-radius: 1rem;">
                
                @php
                    $profileImg = $user->profile_image
                        ? asset('storage/' . $user->profile_image)
                        : asset('dist/assets/img/user2-160x160.jpg');
                @endphp

                <img src="{{ $profileImg }}" 
                     class="rounded-circle border border-white mb-3" 
                     width="130" height="130" 
                     style="object-fit: cover;">

                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="mb-2">{{ $user->email }}</p>

                {{-- Role & Gender Badges --}}
                <div class="mb-3">
                    <span class="badge bg-light text-dark me-1">{{ ucfirst($user->role) }}</span>
                    <span class="badge bg-light text-dark">{{ ucfirst($user->gender ?? 'N/A') }}</span>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('users.index') }}" class="btn btn-outline-light btn-sm px-3">Back</a>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-light btn-sm px-3">Edit</a>
                    @endif
                </div>
            </div>

            {{-- RIGHT COLUMN: DETAILS SECTION --}}
            <div class="col-md-8 p-4">
                <h5 class="fw-bold text-secondary mb-3">
                    <i class="bi bi-person-lines-fill me-2"></i> User Information
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-building me-2 text-primary"></i><strong>Department:</strong> {{ $user->department?->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-calendar me-2 text-primary"></i><strong>Academic Year:</strong> {{ $user->academic?->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-telephone me-2 text-primary"></i><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-hash me-2 text-primary"></i><strong>Roll No.:</strong> {{ $user->roll_no ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-person me-2 text-primary"></i><strong>Father Name:</strong> {{ $user->father_name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-credit-card me-2 text-primary"></i><strong>NRC:</strong> {{ $user->nrc ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-geo-alt me-2 text-primary"></i><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-hourglass-split me-2 text-primary"></i><strong>Age:</strong> {{ $user->age ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-clock me-2 text-primary"></i><strong>Created At:</strong> {{ $user->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <p><i class="bi bi-clock-history me-2 text-primary"></i><strong>Updated At:</strong> {{ $user->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <hr>

            </div>
        </div>
    </div>
</div>

@endsection
