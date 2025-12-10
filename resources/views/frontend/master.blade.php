<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/2be167a4b7.js" crossorigin="anonymous"></script>

    <style>
        .nav-solid {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="flex flex-col min-h-screen">

        <!-- Top Bar -->
        <div class="sticky top-0 z-50">
            <div class="flex flex-row bg-[#0F3076] h-10 items-center justify-between px-10">
                <div class="flex flex-row gap-6 text-sm">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-white"></i>
                        <p class="font-semibold text-white">01-5912727</p>
                    </div>

                    <div class="h-5 w-[1px] bg-white/40"></div>

                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-mobile-screen-button text-white"></i>
                        <p class="font-semibold text-white">+977-9765341484</p>
                    </div>

                    <div class="h-5 w-[1px] bg-white/40"></div>

                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-white"></i>
                        <p class="font-semibold text-white">info@achsnepaledu.np</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 bg-white rounded-full px-3 py-1 w-64">
                    <i class="fa-solid fa-magnifying-glass text-gray-600 text-sm"></i>
                    <input type="text" placeholder="Search..." class="w-full text-sm focus:outline-none">
                </div>
            </div>

            <!-- Main Navbar -->
            <nav class="flex flex-row justify-between items-center bg-white py-3 shadow-md px-10">
                <!-- Logo -->
                <div>
                    <img src="{{ asset('images/clzlogo.webp') }}" alt="my website logo" class="w-26 h-20">
                </div>

                <!-- Nav Items -->
                <ul class="flex gap-10 items-center">
                    <li class="font-semibold text-xl cursor-pointer">Home</li>

                    <!-- Our Courses -->
                    <li class="relative group font-semibold text-xl cursor-pointer">
                        <div class="flex items-center">
                            Our Courses
                            <i class="fa-solid fa-caret-down ml-2"></i>
                        </div>

                        <ul class="absolute left-0 mt-2 bg-white shadow-lg rounded-lg w-44 opacity-0 
                            invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Bsc.CSIT</li>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">BCA</li>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">BBM</li>
                        </ul>
                    </li>

                    <!-- Events -->
                    <li class="relative group font-semibold text-xl cursor-pointer">
                        <div class="flex items-center">
                            Events
                            <i class="fa-solid fa-caret-down ml-2"></i>
                        </div>

                        <ul class="absolute left-0 mt-2 bg-white shadow-lg rounded-lg w-40 
                            opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Orientation program</li>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Cultural fiesta</li>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Farewell program</li>
                        </ul>
                    </li>

                    <li class="font-semibold text-xl cursor-pointer">Blog</li>
                    <li class="font-semibold text-xl cursor-pointer">Contact Us</li>
                </ul>

                <!-- Buttons -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}"
                        class="px-6 py-2 text-white font-semibold bg-blue-500 hover:bg-blue-600 rounded-xl">
                        Log In
                    </a>

                    <a href=""
                        class="px-6 py-2 font-semibold text-blue-500 border border-blue-500 hover:bg-blue-50 rounded-xl flex items-center gap-2">
                        Explore <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-[#0F3076] text-white">
            <div class="flex flex-row p-10 justify-between">
                <img src="{{ asset(path: 'images/clzlogo.webp') }}" alt="my website logo" class="w-26 h-20">
                <div class="">
                    <ul class="flex flex-row gap-10">
                        <li>
                            <h4>Our Program</h4>
                            <ul>
                                <li>B.Sc.CSIT</li>
                                <li>BCA</li>
                                <li>BBM</li>
                                <li>BBS</li>
                            </ul>
                        </li>
                        <li>
                            <h4>Contact Us</h4>
                            <ul class="">
                                <li class="flex items-center">
                                    <i class="fa-solid fa-phone text-white mr-2"></i>
                                    <p class="font-semibold text-white">01-5912727</p>
                                </li>
                                <li class="flex items-center">
                                    <i class="fa-solid fa-mobile-screen-button text-white mr-2"></i>
                                    <p class="font-semibold text-white">+977-9765341484</p>
                                </li>
                                <li class="flex items-center">
                                    <i class="fa-solid fa-envelope text-white mr-2"></i>
                                    <p class="font-semibold text-white">info@achsnepaledu.np</p>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </footer>

    </div>
</body>

</html>