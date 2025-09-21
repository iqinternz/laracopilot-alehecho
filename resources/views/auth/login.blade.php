<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Login - Corporate Training Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .login-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center px-4">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-md rounded-2xl mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Corporate LMS</h1>
            <p class="text-xl text-white/90 mb-8">Professional Training & Compliance Platform</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <!-- Login Form -->
            <div class="bg-white/95 backdrop-blur-md rounded-3xl p-8 shadow-2xl card-hover">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-slate-800 mb-2">Welcome Back</h2>
                    <p class="text-slate-600">Sign in to access your training dashboard</p>
                </div>

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/login" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" placeholder="Enter your email">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300" placeholder="Enter your password">
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Sign In to LMS
                    </button>
                </form>
            </div>

            <!-- Demo Accounts -->
            <div class="bg-white/95 backdrop-blur-md rounded-3xl p-8 shadow-2xl">
                <h3 class="text-2xl font-bold text-slate-800 mb-6 text-center">Demo Accounts</h3>
                
                <!-- Admin Accounts -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-blue-600 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Administrator Access
                    </h4>
                    @foreach($users as $user)
                        @if($user['role'] === 'admin')
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-3 cursor-pointer hover:bg-blue-100 transition-colors duration-200" onclick="fillLogin('{{ $user['email'] }}', '{{ $user['password'] }}')">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $user['avatar'] }}" alt="{{ $user['name'] }}" class="w-10 h-10 rounded-full">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $user['name'] }}</p>
                                        <p class="text-sm text-slate-600">{{ $user['title'] }}</p>
                                        <p class="text-xs text-blue-600">{{ $user['email'] }} | {{ $user['password'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Manager Accounts -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-green-600 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Manager Access
                    </h4>
                    @foreach($users as $user)
                        @if($user['role'] === 'manager')
                            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-3 cursor-pointer hover:bg-green-100 transition-colors duration-200" onclick="fillLogin('{{ $user['email'] }}', '{{ $user['password'] }}')">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $user['avatar'] }}" alt="{{ $user['name'] }}" class="w-10 h-10 rounded-full">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $user['name'] }}</p>
                                        <p class="text-sm text-slate-600">{{ $user['title'] }} ({{ $user['team_size'] }} team members)</p>
                                        <p class="text-xs text-green-600">{{ $user['email'] }} | {{ $user['password'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- User Accounts -->
                <div>
                    <h4 class="text-lg font-semibold text-purple-600 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Employee Access
                    </h4>
                    @foreach($users as $user)
                        @if($user['role'] === 'user')
                            <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-3 cursor-pointer hover:bg-purple-100 transition-colors duration-200" onclick="fillLogin('{{ $user['email'] }}', '{{ $user['password'] }}')">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $user['avatar'] }}" alt="{{ $user['name'] }}" class="w-10 h-10 rounded-full">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $user['name'] }}</p>
                                        <p class="text-sm text-slate-600">{{ $user['title'] }} - ID: {{ $user['employee_id'] }}</p>
                                        <p class="text-xs text-purple-600">{{ $user['email'] }} | {{ $user['password'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <p class="text-sm text-amber-700">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Click any account above to auto-fill login credentials
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <p class="text-white/80 text-sm">Made with ❤️ <span class="font-semibold">LaraCopilot</span></p>
        </div>
    </div>

    <script>
        function fillLogin(email, password) {
            $('input[name="email"]').val(email);
            $('input[name="password"]').val(password);
            
            // Add visual feedback
            $('input[name="email"], input[name="password"]').addClass('ring-2 ring-blue-500 border-transparent');
            setTimeout(() => {
                $('input[name="email"], input[name="password"]').removeClass('ring-2 ring-blue-500 border-transparent');
            }, 1000);
        }

        // Add loading state to form submission
        $('form').on('submit', function() {
            const button = $(this).find('button[type="submit"]');
            button.html('<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Signing In...');
            button.prop('disabled', true);
        });
    </script>
</body>
</html>