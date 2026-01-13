@extends('index')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header py-3"style="color:#b580b5ff;">
            <h3 class="mb-0"><i class="bi bi-person-plus-fill"></i> Create User</h3>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- ===== LEFT SIDE ===== --}}
                    <div class="col-md-6">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter name">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email">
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
                                <option value="admin">Admin</option>
                                <option value="teacher">Teacher</option>
                                <option value="student">Student</option>
                            </select>
                        </div>

                        <!-- Department -->
                        <div class="mb-3" id="departmentBox">
                            <label class="form-label fw-semibold">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Academic -->
                        <div class="mb-3" id="academicBox">
                            <label class="form-label fw-semibold">Academic Year</label>
                            <select name="academic_id" class="form-select">
                                <option value="">Select Academic</option>
                                @foreach($academics as $academic)
                                    <option value="{{ $academic->id }}">{{ $academic->name }}-{{$academic->semester}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- ===== RIGHT SIDE ===== --}}
                    <div class="col-md-6">

                        <!-- Roll No -->
                        <div class="mb-3" id="rollBox">
                            <label class="form-label fw-semibold">Roll No.</label>
                            <input type="text" name="roll_no" class="form-control" placeholder="Enter roll number">
                        </div>

                        <!-- Father Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Father Name</label>
                            <input type="text" name="father_name" class="form-control" placeholder="Enter father name">
                        </div>

                        <!-- Gender -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- NRC -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">NRC</label>
                            <input type="text" name="nrc" class="form-control" placeholder="Enter NRC number">
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
                        </div>

                        <!-- Age -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Age</label>
                            <input type="number" name="age" class="form-control" placeholder="Enter age">
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Enter address"></textarea>
                        </div>

                        <!-- Profile Image -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Profile Image</label>
                            <input type="file" name="profile_image" class="form-control">
                            
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i> Create User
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
                departmentBox.style.display = 'block'; // Teacher still has department
            } 
        }

        // Run when the dropdown changes
        roleSelect.addEventListener('change', toggleFields);

        
        toggleFields();
    });
</script>

@endsection
