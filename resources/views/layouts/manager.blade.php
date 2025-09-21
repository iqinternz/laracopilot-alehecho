<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manager Dashboard') - Corporate LMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-transition { transition: all 0.3s ease; }
        .nav-link.active { background: linear-gradient(135deg, #10b981, #059669); }
        .progress-bar { transition: width 0.8s ease-in-out; }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-teal-50 min-h-screen">
    <div class="flex">
        <!-- Manager Sidebar -->
        <aside id="sidebar" class="w-64 bg-gradient-to-b from-green-800 to-teal-900 text-white min-h-screen sidebar-transition">
            <div class="p-6">
                <!-- Logo & Title -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-600 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">Manager Portal</h2>
                        <p class="text-sm text-green-200">Team Management</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="space-y-2">
                    <a href="{{ route('manager.dashboard') }}" class="nav-link flex items-center space-x-3 px-4 py-3 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('manager.team') }}" class="nav-link flex items-center space-x-3 px-4 py-3 text-green-200 hover:text-white hover:bg-green-700 rounded-lg transition-colors duration-200 {{ request()->routeIs('manager.team') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                        <span>My Team</span>
                    </a>

                    <a href="{{ route('manager.progress') }}" class="nav-link flex items-center space-x-3 px-4 py-3 text-green-200 hover:text-white hover:bg-green-700 rounded-lg transition-colors duration-200 {{ request()->routeIs('manager.progress') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Progress Reports</span>
                    </a>

                    <a href="#" onclick="alert('Assignments management coming soon!')" class="nav-link flex items-center space-x-3 px-4 py-3 text-green-200 hover:text-white hover:bg-green-700 rounded-lg transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Assignments</span>
                        <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                    </a>

                    <a href="#" onclick="alert('Compliance tracking coming soon!')" class="nav-link flex items-center space-x-3 px-4 py-3 text-green-200 hover:text-white hover:bg-green-700 rounded-lg transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>Compliance</span>
                        <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                    </a>
                </nav>
            </div>

            <!-- Back to Login Button -->
            <div class="absolute bottom-0 left-0 right-0 p-6">
                <a href="/logout" class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-slate-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200">
                            <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">@yield('page-title', 'Manager Dashboard')</h1>
                            <p class="text-slate-600">@yield('page-description', 'Manage your team training progress')</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Team Size Badge -->
                        <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                            Team: {{ session('user.team_size', 0) }} members
                        </div>

                        <!-- User Profile -->
                        <div class="flex items-center space-x-3 bg-slate-50 rounded-xl px-4 py-2">
                            <img src="{{ session('user.avatar') }}" alt="{{ session('user.name') }}" class="w-8 h-8 rounded-full">
                            <div class="text-sm">
                                <p class="font-semibold text-slate-800">{{ session('user.name') }}</p>
                                <p class="text-slate-600">{{ session('user.title') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Sidebar toggle for mobile
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('-translate-x-full');
        });

        // Animate progress bars
        $(document).ready(function() {
            $('.progress-bar').each(function() {
                const targetWidth = $(this).data('progress') + '%';
                $(this).animate({width: targetWidth}, 1000);
            });
        });
    </script>
</body>
</html>