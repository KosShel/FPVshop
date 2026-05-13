<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FPV Shop - High Performance Drone Parts</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-[#ededec] font-sans antialiased selection:bg-[#ff750f] selection:text-black">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="border-b border-[#ffffff10] bg-[#0a0a0a]/80 backdrop-blur-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="/" class="flex items-center gap-2 group">
                            <div class="w-8 h-8 bg-[#ff750f] rounded-sm flex items-center justify-center group-hover:rotate-45 transition-transform duration-300">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <span class="text-xl font-bold tracking-tighter uppercase italic">FPV<span class="text-[#ff750f]">Shop</span></span>
                        </a>
                    </div>

                    <div class="hidden sm:flex items-center gap-8">
                        <a href="#" class="text-sm font-medium hover:text-[#ff750f] transition-colors">Catalog</a>
                        <a href="#" class="text-sm font-medium hover:text-[#ff750f] transition-colors">Builds</a>
                        <a href="#" class="text-sm font-medium hover:text-[#ff750f] transition-colors">Community</a>
                    </div>

                    <div class="flex items-center gap-4">
                        <button class="p-2 hover:bg-[#ffffff10] rounded-full transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                        <a href="#" class="p-2 hover:bg-[#ffffff10] rounded-full transition-colors relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span class="absolute top-0 right-0 w-4 h-4 bg-[#ff750f] text-black text-[10px] font-bold flex items-center justify-center rounded-full">0</span>
                        </a>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-medium hover:text-[#ff750f]">Account</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium hover:text-[#ff750f]">Login</a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="border-t border-[#ffffff10] py-12 bg-[#050505]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-8">
                    <div class="col-span-1 sm:col-span-2">
                        <span class="text-xl font-bold tracking-tighter uppercase italic mb-4 block">FPV<span class="text-[#ff750f]">Shop</span></span>
                        <p class="text-[#a1a09a] max-w-sm text-sm">Elevate your flight experience with high-performance drone parts and community-driven builds.</p>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-widest mb-4">Shop</h4>
                        <ul class="text-sm text-[#a1a09a] space-y-2">
                            <li><a href="#" class="hover:text-white transition-colors">Motors</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Flight Controllers</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">ESCs</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Frames</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-widest mb-4">Support</h4>
                        <ul class="text-sm text-[#a1a09a] space-y-2">
                            <li><a href="#" class="hover:text-white transition-colors">Shipping</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Returns</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 pt-8 border-t border-[#ffffff05] flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-[#706f6c]">
                    <p>&copy; {{ date('Y') }} FPV Shop. All rights reserved.</p>
                    <div class="flex gap-6">
                        <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
