<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UniManagement')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            background: #f4f7fa;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            
        }

        
        .navbar {
            background: #b580b5ff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1050;
           
        }

        .navbar-brand {
            font-weight: 700;
            color: white !important;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            font-size: 1.6rem;
            color: #fff;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover {
            opacity: 0.85;
        }

        .user-avatar {
            border: 2px solid #fff;
            object-fit: cover;
            transition: 0.3s ease;
        }

        .user-avatar:hover {
            transform: scale(1.05);
        }

        /* Sidebar */
        .sidebar {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.08);
            height: 100vh;
            position: fixed;
            padding-top: 2rem;
            width: 230px;
            top: 70px;
        }

        .sidebar .nav-link {
            color: #333 !important;
            border-radius: 10px;
            margin-bottom: 8px;
            padding: 10px 15px;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: #b580b5ff;
            color: #fff !important;
            font-weight: 600;
        }

        main {
            margin-left: 250px;
            padding: 2rem;
            padding-top: 50px;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border: none;
            
        }

        footer {
            text-align: center;
            padding: 20px 0;
            font-size: 0.9rem;
            color: #777;
            transition: color 0.3s ease;
        }

        /* Dark Mode */
        body.dark {
            background: #1e1e2e;
            color: #f1f1f1;
        }

        body.dark .navbar {
            background: #2a2a3b;
        }

        body.dark .sidebar {
            background: #2a2a3b;
            box-shadow: 0 0 10px rgba(255,255,255,0.05);
        }

        body.dark .sidebar .nav-link {
            color: #ddd !important;
        }

        body.dark .sidebar .nav-link.active,
        body.dark .sidebar .nav-link:hover {
            background: #b580b5ff;
            color: #fff !important;
        }

        body.dark main {
            background: #1e1e2e;
        }

        body.dark .card {
            background: #2a2a3b;
            color:#b580b5ff;
        }

        .toggle-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 1.3rem;
            margin-right: 15px;
            transition: color 0.3s ease;
        }

        .toggle-btn:hover {
            color: #ffe57f;
        }

        .logout-form {
            display: inline;
        }

        .logout-btn {
            background: transparent;
            border: none;
            color: white;
            font-weight: 500;
            margin-left: 15px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            opacity: 0.8;
            text-decoration: underline;
        }
    </style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg py-3">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="#">
            <i class="bi bi-mortarboard-fill"></i> UniManagement
        </a>

        <div class="ms-auto d-flex align-items-center">
            <button id="themeToggle" class="toggle-btn" title="Toggle Dark/Light Mode">
                <i class="bi bi-moon-stars-fill"></i>
            </button>

            <a href="{{ route('users.show', Auth::user()->id) }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ Auth::user()->profile_image 
                            ? asset('storage/' . Auth::user()->profile_image) 
                            : asset('dist/assets/img/user2-160x160.jpg') }}"
                     alt="Profile"
                     class="rounded-circle user-avatar me-2"
                     width="45" height="45">
                <div class="d-flex flex-column">
                    <span class="text-white fw-semibold">{{ Auth::user()->name }}</span>
                    <small class="text-white-50">{{ ucfirst(Auth::user()->role) }}</small>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="logout-form ms-3">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar p-3">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill me-2"></i> Users
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                <i class="bi bi-buildings-fill"></i> Departments
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('academics.index') }}" class="nav-link {{ request()->routeIs('academics.*') ? 'active' : '' }}">
                <i class="bi bi-calendar2 me-2"></i> Academic Years
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('time_tables.index') }}" class="nav-link {{ request()->routeIs('time_tables.*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Time Table
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('assignments.index') }}" class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-medical-fill"></i> Assignments</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('events.index') }}" class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-heart-fill"></i> Events</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('blogs.index') }}" class="nav-link {{ request()->routeIs('blogs.*') ? 'active' : '' }}">
                <i class="fa-solid fa-comments me-2"></i> Discussion Bord
            </a>
        </li>
    </ul>
</div>

<!-- Main Content -->
<main>
    @yield('content')
</main>

<footer>
   
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const toggleBtn = document.getElementById('themeToggle');
    const body = document.body;

    // Load saved theme
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        body.classList.add('dark');
        toggleBtn.innerHTML = '<i class="bi bi-sun-fill"></i>';
    }

    toggleBtn.addEventListener('click', () => {
        const isDark = body.classList.toggle('dark');
        toggleBtn.innerHTML = isDark 
            ? '<i class="bi bi-sun-fill"></i>' 
            : '<i class="bi bi-moon-stars-fill"></i>';
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
</script>

</body>
</html>
