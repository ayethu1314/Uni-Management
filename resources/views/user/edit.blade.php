@extends('index')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header py-3"style="color:#b580b5ff;">
            <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Edit User</h3>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('users.update',$user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- ===== LEFT SIDE ===== --}}
                    <div class="col-md-6">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter name"value="{{ old('name', $user->name) }}">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email"value="{{ old('email', $user->email) }}">
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password">
                        </div>

                        <!-- Role -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role" id="role" class="form-select">
                                <option value="">Select Role</option>
                                <option value="admin"{{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="teacher"{{ old('role', $user->role) == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                <option value="student"{{ old('role', $user->role) == 'student' ? 'selected' : '' }}>Student</option>
                            </select>
                        </div>

                        <!-- Department -->
                        <div class="mb-3" id="departmentBox">
                            <label class="form-label fw-semibold">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}"{{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Academic -->
                        <div class="mb-3" id="academicBox">
                            <label class="form-label fw-semibold">Academic Year</label>
                            <select name="academic_id" class="form-select">
                                <option value="">Select Academic</option>
                                @foreach($academics as $academic)
                                    <option value="{{ $academic->id }}" {{ old('academic_id', $user->academic_id) == $academic->id ? 'selected' : '' }}>{{ $academic->name }}-{{$academic->semester}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- ===== RIGHT SIDE ===== --}}
                    <div class="col-md-6">

                        <!-- Roll No -->
                        <div class="mb-3" id="rollBox">
                            <label class="form-label fw-semibold">Roll No.</label>
                            <input type="text" name="roll_no" class="form-control" placeholder="Enter roll number"value="{{ old('roll_no', $user->roll_no) }}">
                        </div>

                        <!-- Father Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Father Name</label>
                            <input type="text" name="father_name" class="form-control" placeholder="Enter father name"value="{{ old('father_name', $user->father_name) }}">
                        </div>

                        <!-- Gender -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="male"{{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other"{{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- NRC -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">NRC</label>
                            <input type="text" name="nrc" class="form-control" placeholder="Enter NRC number"value="{{ old('nrc', $user->nrc) }}">
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number"value="{{ old('phone', $user->phone) }}">
                        </div>

                        <!-- Age -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Age</label>
                            <input type="number" name="age" class="form-control" placeholder="Enter age"value="{{ old('age', $user->age) }}">
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Enter address">{{ old('address' ,$user->address) }}</textarea>
                        </div>

                        <!-- Profile Image -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Profile Image</label>
                            <input type="file" name="profile_image" class="form-control">
                            @if($user->profile_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$user->profile_image) }}" alt="Profile" class="rounded-circle" width="80" height="80">
                                </div>
                            @endif

                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i> Update User
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>


<style>
    body {
        background: #f4f7fa;
        font-family: 'Poppins', sans-serif;
    }
    /* .card {
        transition: transform 0.2s ease-in-out;
    }
    .card:hover {
        transform: scale(1.01);
    } */
    .form-control, .form-select {
        border-radius: 8px;
    }
    .btn {
        border-radius: 8px;
    }
</style>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const roleSelect = document.getElementById('role');
        const rollBox = document.getElementById('rollBox');
        const academicBox = document.getElementById('academicBox');
        const departmentBox = document.getElementById('departmentBox');

        function toggleFields() {
            const role = roleSelect.value;

            if (role === 'student') {
                rollBox.style.display = 'block';
                academicBox.style.display = 'block';
                departmentBox.style.display = 'block';
            } else  {
                rollBox.style.display = 'none';
                academicBox.style.display = 'none';
                departmentBox.style.display = 'block'; 
            } 
        }

       
        roleSelect.addEventListener('change', toggleFields);

        
        toggleFields();
    });
</script>

@endsection
