<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/2be167a4b7.js" crossorigin="anonymous"></script>
</head>
<body class="min-h-screen bg-gray-100">
    <div class="flex min-h-screen">

        @php
            $isAcademicActive = request()->routeIs('courses.*') || request()->routeIs('subjects.*');
            $isExamActive = request()->routeIs('exams.*') || request()->routeIs('results.*');
        @endphp

        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-72 bg-[#0F3076] text-white flex flex-col space-y-6 p-4 transition-all duration-300">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <img src="{{ asset('images/New Project.png') }}" alt="Logo" class="w-20 h-20">
                <h1 class="font-semibold text-4xl text-[#C52633]">ACHS</h1>
            </div>

            <hr class="border-gray-500">

            <!-- NAVIGATION -->
            <nav class="flex flex-col space-y-1">

                <a href="{{ route('dashboard') }}" class="p-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">
                    <i class="fa-solid fa-house mr-2"></i>Dashboard
                </a>

                <a href="{{ route('students.index') }}" class="p-3 rounded-xl {{ request()->routeIs('students.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">
                    <i class="fa-solid fa-user-graduate mr-2"></i>Students
                </a>

                <a href="{{ route('teachers.index') }}" class="p-3 rounded-xl {{ request()->routeIs('teachers.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">
                    <i class="fa-solid fa-chalkboard-user mr-2"></i>Teachers
                </a>

                <!-- Academic Dropdown -->
                <div class="relative">
                    <button class="dropdown-btn w-full flex items-center justify-between p-3 rounded-xl hover:bg-[#284381]">
                        <span><i class="fa-solid fa-building-columns mr-2"></i>Academic</span>
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                    <div class="dropdown-container flex flex-col ml-4 mt-1 {{ $isAcademicActive ? '' : 'hidden' }}">
                        <a href="{{ route('courses.index') }}" class="p-2 rounded-xl {{ request()->routeIs('courses.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">Courses</a>
                        <a href="{{ route('subjects.index') }}" class="p-2 rounded-xl {{ request()->routeIs('subjects.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">Subjects</a>
                    </div>
                </div>

                <a href="{{ route('enrollments.index') }}" class="p-3 rounded-xl {{ request()->routeIs('enrollments.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">
                    <i class="fa-solid fa-user-plus mr-2"></i>Enrollments
                </a>

                <!-- Exams Dropdown -->
                <div class="relative">
                    <button class="dropdown-btn w-full flex items-center justify-between p-3 rounded-xl hover:bg-[#284381]">
                        <span><i class="fa-solid fa-chart-line mr-2"></i>Exams & Results</span>
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                    <div class="dropdown-container flex flex-col ml-4 mt-1 {{ $isExamActive ? '' : 'hidden' }}">
                        <a href="{{ route('exams.index') }}" class="p-2 rounded-xl {{ request()->routeIs('exams.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">Exams</a>
                        <a href="{{ route('results.index') }}" class="p-2 rounded-xl {{ request()->routeIs('results.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">Results</a>
                    </div>
                </div>

                <!-- User Management -->
                <a href="{{ route('users.index') }}" class="p-3 rounded-xl {{ request()->routeIs('users.*') ? 'bg-[#284381]' : 'hover:bg-[#284381]' }}">
                    <i class="fa-solid fa-users mr-2"></i>User Management
                </a>

                <a href="#" class="p-3 rounded-xl hover:bg-[#284381]">
                    <i class="fa-solid fa-file-lines mr-2"></i>Reports
                </a>
                <a href="#" class="p-3 rounded-xl hover:bg-[#284381]">
                    <i class="fa-solid fa-gear mr-2"></i>Settings
                </a>

            </nav>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" class="mt-auto">
                @csrf
                <button type="submit" class="w-full bg-[#A22424] py-2 rounded-md hover:bg-[#7A1A1A] flex justify-center items-center">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>Logout
                </button>
            </form>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 overflow-auto">
            @yield('content')
        </main>

    </div>

    <script>
        // Dropdown functionality
        document.querySelectorAll('.dropdown-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const container = btn.nextElementSibling;
                container.classList.toggle('hidden');
            });
        });
    </script>
</body>
</html>
