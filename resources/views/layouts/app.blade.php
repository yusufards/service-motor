<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bengkel App</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #3b82f6;
            /* Blue-500 */
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col shadow-xl z-20">
            <!-- Brand -->
            <div class="h-16 flex items-center px-6 bg-slate-950 shadow-md">
                <i class="fa-solid fa-screwdriver-wrench text-blue-500 text-xl mr-3"></i>
                <span class="text-xl font-bold tracking-wider">Bengkel<span class="text-blue-500">App</span></span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4">
                <div class="px-4 mb-2 text-xs font-semibold text-slate-500 uppercase tracking-widest">
                    Main Operations
                </div>

                <a href="{{ route('registrations.create') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-white mb-2">
                    <i class="fa-solid fa-user-plus w-6 text-center text-green-400"></i>
                    <span class="mx-3 font-medium">Register Owner</span>
                </a>

                <a href="{{ route('service-orders.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-slate-300 hover:text-white {{ request()->routeIs('service-orders.*') ? 'active text-white bg-slate-800' : '' }}">
                    <i class="fa-solid fa-clipboard-list w-6 text-center text-blue-400"></i>
                    <span class="mx-3 font-medium">Service Orders</span>
                </a>

                <div class="mt-6 px-4 mb-2 text-xs font-semibold text-slate-500 uppercase tracking-widest">
                    Data Management
                </div>

                <a href="{{ route('motors.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-slate-300 hover:text-white {{ request()->routeIs('motors.*') ? 'active text-white bg-slate-800' : '' }}">
                    <i class="fa-solid fa-database w-6 text-center text-purple-400"></i>
                    <span class="mx-3">Master Data</span>
                </a>

                <a href="{{ route('spareparts.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-slate-300 hover:text-white {{ request()->routeIs('spareparts.*') ? 'active text-white bg-slate-800' : '' }}">
                    <i class="fa-solid fa-gears w-6 text-center text-orange-400"></i>
                    <span class="mx-3">Spareparts</span>
                </a>

                <a href="{{ route('packages.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-slate-300 hover:text-white {{ request()->routeIs('packages.*') ? 'active text-white bg-slate-800' : '' }}">
                    <i class="fa-solid fa-box-open w-6 text-center text-indigo-400"></i>
                    <span class="mx-3">Packages</span>
                </a>

                <a href="{{ route('service-advisors.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-slate-300 hover:text-white {{ request()->routeIs('service-advisors.*') ? 'active text-white bg-slate-800' : '' }}">
                    <i class="fa-solid fa-user-tie w-6 text-center text-emerald-400"></i>
                    <span class="mx-3">Service Advisors</span>
                </a>

                <!-- Divider -->
                <div class="border-t border-slate-800 my-4 mx-4"></div>

                <a href="#" class="sidebar-link flex items-center px-6 py-3 text-slate-400 hover:text-white">
                    <i class="fa-solid fa-chart-pie w-6 text-center"></i>
                    <span class="mx-3">Reports (Coming Soon)</span>
                </a>
            </nav>

            <!-- User/Footer -->
            <div class="p-4 bg-slate-950">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                        A
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-white">Admin</p>
                        <p class="text-xs text-slate-400">Online</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden relative">

            <!-- Top Header -->
            <header class="bg-white shadow w-full h-16 flex items-center justify-between px-6 z-10">
                <div class="flex items-center text-slate-600">
                    <h2 class="text-lg font-semibold text-gray-800">
                        @yield('header', 'Dashboard')
                    </h2>
                </div>
                <div class="flex items-center">
                    <button class="text-slate-500 hover:text-blue-600 focus:outline-none mx-4">
                        <i class="fa-regular fa-bell text-xl"></i>
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-500 hover:text-red-500 focus:outline-none"
                            onclick="return confirm('Logout now?')">
                            <i class="fa-solid fa-right-from-bracket text-xl"></i>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Scrollable Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="container mx-auto px-6 py-8">
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-md rounded-r"
                            role="alert">
                            <div class="flex items-center">
                                <i class="fa-solid fa-check-circle mr-2 text-xl"></i>
                                <span class="font-bold">Success!</span>
                            </div>
                            <p class="ml-7">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-md rounded-r"
                            role="alert">
                            <div class="flex items-center">
                                <i class="fa-solid fa-circle-exclamation mr-2 text-xl"></i>
                                <span class="font-bold">Error!</span>
                            </div>
                            <p class="ml-7">{{ session('error') }}</p>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

</body>

</html>