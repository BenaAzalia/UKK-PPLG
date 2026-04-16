<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pengaduan Aspirasi Siswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                            primary: '#355872',
                            secondary: '#7AAACE',
                            accent: '#9CD5FF',
                            background: '#F7F8F0'
                        }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-gray-900 antialiased font-sans">
    <div class="flex min-h-screen overflow-hidden">
        @auth
            <!-- Sidebar -->
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-accent transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
                <div class="flex flex-col h-full">
                    <!-- Brand -->
                    <div class="h-16 flex items-center px-6 border-b border-accent">
                        <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-tight text-gray-900">
                            Aspirasi <span class="text-primary">Siswa</span>
                        </a>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-600 hover:bg-secondary/10 hover:text-primary' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            Dashboard
                        </a>

                        <a href="{{ route('aspirasi.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('aspirasi.*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-600 hover:bg-secondary/10 hover:text-primary' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            Aspirasi
                        </a>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('kategori.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('kategori.*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-600 hover:bg-secondary/10 hover:text-primary' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                                Kategori
                            </a>
                        @endif
                    </nav>

                    <!-- User Section -->
                    <div class="p-4 border-t border-accent bg-gray-50/50">
                        <div class="flex items-center px-4 py-2 mb-4">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate capitalize">{{ auth()->user()->role }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-2 text-sm font-medium text-red-600 rounded-xl hover:bg-red-50 transition-all duration-200">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Overlay -->
            <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm hidden md:hidden"></div>
        @endauth

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen {{ Auth::check() ? 'md:ml-64' : '' }}">
            <!-- Topbar -->
            <header class="h-16 bg-white/80 backdrop-blur-md border-b border-accent sticky top-0 z-40 px-4 md:px-8 flex items-center justify-between">
                <div class="flex items-center">
                    @auth
                        <button id="mobile-toggle" class="p-2 mr-4 text-gray-600 rounded-lg md:hidden hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    @endauth
                    <h1 class="text-lg font-bold text-gray-800">@yield('title')</h1>
                </div>

                @guest
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-primary transition-all">Login</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-bold text-white bg-primary rounded-xl shadow-md shadow-primary/20 hover:bg-secondary transition-all">Register</a>
                    </div>
                @endguest
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 md:p-8">
                @if(session('success'))
                    <div class="max-w-4xl mx-auto mb-6 flex items-center p-4 bg-green-50 border border-green-100 rounded-2xl shadow-sm animate-fade-in-down" role="alert">
                        <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-green-100 text-green-600 rounded-full mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="max-w-4xl mx-auto mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl shadow-sm animate-fade-in-down" role="alert">
                        <div class="flex items-center mb-2">
                            <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-red-100 text-red-600 rounded-full mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-red-800">Terdapat beberapa kesalahan:</p>
                        </div>
                        <ul class="ml-11 list-disc list-inside text-sm text-red-700 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-6 px-8 text-center text-sm text-gray-500 border-t border-accent bg-white/50 mt-auto">
                &copy; {{ date('Y') }} Aspirasi Siswa. All rights reserved.
            </footer>
        </div>
    </div>

    @auth
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mobileToggle = document.getElementById('mobile-toggle');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        mobileToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    </script>
    @endauth

    <style>
        @keyframes fade-in-down {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down {
            animation: fade-in-down 0.3s ease-out;
        }
    </style>
</body>
</html>