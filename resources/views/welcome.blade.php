<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
        <title>Aspirasi Siswa - Suarakan Ide Anda</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- Tailwind CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        },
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
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
        </style>
    </head>
    <body class="antialiased bg-background text-gray-900 overflow-x-hidden selection:bg-primary selection:text-white">
        <!-- Navigation -->
        <nav class="fixed top-0 w-full z-50 glass border-b border-accent/20">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-lg shadow-primary/20">
                         <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-gray-900 uppercase italic">Aspirasi<span class="text-primary">Siswa</span></span>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden p-2 text-gray-600 hover:text-primary transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path id="close-icon" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-secondary transition-all active:scale-95">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-primary transition-all">Login</a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-secondary transition-all active:scale-95">Register</a>
                    @endauth
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white/95 backdrop-blur-lg border-t border-accent/20 px-6 py-8 space-y-4 shadow-xl">
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full text-center px-6 py-3 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-secondary transition-all">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center py-3 text-gray-600 font-bold hover:text-primary transition-all border border-accent/50 rounded-xl">Login</a>
                    <a href="{{ route('register') }}" class="block w-full text-center px-6 py-3 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-secondary transition-all">Register</a>
                @endauth
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative pt-28 md:pt-38 pb-20 px-6">
            <div class="max-w-7xl mx-auto flex flex-col items-center text-center">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary/10 border border-primary/20 rounded-full mb-10">
                    <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">Platform Aspirasi Sekolah No. 1</span>
                </div>

                <!-- Headline -->
                <h1 class="text-4xl sm:text-5xl md:text-8xl font-extrabold tracking-tighter text-gray-900 mb-8 leading-[1.1] md:leading-[0.95]">
                    Setiap Suara <br class="hidden md:block">
                    <span class="text-primary relative inline-block italic">
                        Berharga
                        <svg class="absolute -bottom-2 left-0 w-full h-3 text-secondary/30" viewBox="0 0 100 10" preserveAspectRatio="none">
                            <path d="M0 5 Q 25 0 50 5 T 100 5" fill="none" stroke="currentColor" stroke-width="8" />
                        </svg>
                    </span>
                </h1>

                <!-- Subheadline -->
                <p class="max-w-2xl text-lg md:text-xl text-gray-500 font-medium leading-relaxed mb-12">
                    Sampaikan masukan, keluhan, dan ide kreatifmu untuk kemajuan sekolah kita bersama. Kami mendengar, kami bertindak, dan kami berubah.
                </p>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-5 w-full sm:w-auto">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-12 py-5 bg-primary text-white font-bold rounded-[2rem] shadow-2xl shadow-primary/30 hover:bg-secondary hover:-translate-y-1 transition-all text-lg active:scale-95">Buka Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="px-12 py-5 bg-primary text-white font-bold rounded-[2rem] shadow-2xl shadow-primary/30 hover:bg-secondary hover:-translate-y-1 transition-all text-lg active:scale-95">Mulai Kirim Aspirasi</a>
                        <a href="{{ route('login') }}" class="px-12 py-5 bg-white border border-accent text-gray-700 font-bold rounded-[2rem] shadow-sm hover:bg-gray-50 transition-all text-lg active:scale-95 text-center">Pantau Status</a>
                    @endauth
                </div>

                <!-- Trust Badges / Stats -->
                <div class="mt-32 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 w-full border-t border-accent/20 pt-16">
                     <div class="text-center group p-4">
                        <div class="text-4xl font-extrabold text-gray-900 mb-2 group-hover:text-primary transition-colors">500+</div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">Aspirasi Masuk</div>
                     </div>
                     <div class="text-center sm:border-l border-accent/20 group p-4">
                        <div class="text-4xl font-extrabold text-gray-900 mb-2 group-hover:text-primary transition-colors">98%</div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">Tingkat Respon</div>
                     </div>
                     <div class="text-center lg:border-l border-accent/20 group p-4 border-t sm:border-t-0 border-accent/10 sm:border-l-0 lg:border-t-0">
                        <div class="text-4xl font-extrabold text-gray-900 mb-2 group-hover:text-primary transition-colors">100%</div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">Keamanan Data</div>
                     </div>
                     <div class="text-center lg:border-l border-accent/20 group p-4 border-t lg:border-t-0 border-accent/10 sm:border-l">
                        <div class="text-4xl font-extrabold text-gray-900 mb-2 group-hover:text-primary transition-colors">24/7</div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">Sistem Berjalan</div>
                     </div>
                </div>
            </div>

            <!-- Background Decorations Container -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none -z-10">
                <div class="absolute top-40 -left-20 w-80 h-80 md:w-96 md:h-96 bg-primary/5 rounded-full blur-[80px] md:blur-[100px] animate-pulse"></div>
                <div class="absolute bottom-40 -right-20 w-80 h-80 md:w-96 md:h-96 bg-secondary/10 rounded-full blur-[80px] md:blur-[100px] animate-pulse" style="animation-delay: 1s"></div>
            </div>
        </main>
        
        <!-- Footer -->
        <footer class="py-16 border-t border-accent/20 text-center glass mt-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center justify-center gap-2 mb-6">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                         <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-extrabold tracking-tight text-gray-900">Aspirasi<span class="text-primary">Siswa</span></span>
                </div>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.3em] mb-4 text-center px-4">&copy; 2024 Platform Aspirasi Siswa. Seluruh Hak Cipta Dilindungi.</p>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="#" class="text-[10px] font-bold text-gray-400 hover:text-primary uppercase tracking-widest transition-colors">Privacy Policy</a>
                    <a href="#" class="text-[10px] font-bold text-gray-400 hover:text-primary uppercase tracking-widest transition-colors">Terms of Service</a>
                </div>
            </div>
        </footer>

        <script>
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');

            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
                menuIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });
        </script>
    </body>
</html>
