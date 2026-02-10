<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZAMANÉ Admin | Exhibition Vault</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#f2b90d',
                        'background-dark': '#0a0a0a',
                        'surface-dark': '#161616',
                        'border-dark': '#2a2a2a'
                    },
                    fontFamily: {
                        sans: ['Space Grotesk', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            animation: reveal 0.8s ease forwards;
        }
        @keyframes reveal {
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slow-rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-slow-rotate {
            animation: slow-rotate 120s linear infinite;
        }
    </style>
</head>
<body class="bg-background-dark text-white font-sans antialiased selection:bg-primary selection:text-black overflow-x-hidden">
    <!-- Global Background -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden opacity-[0.05]">
        <div class="absolute inset-[-20%] flex items-center justify-center transition-transform duration-1000 ease-out parallax-bg">
            <div class="relative w-[80vw] h-[80vw] max-w-[1200px] max-h-[1200px] animate-slow-rotate">
                <div class="absolute inset-0 bg-primary/20 blur-[180px] rounded-full scale-110"></div>
                <img src="/brand-bg.png" class="w-full h-full object-contain contrast-125 brightness-110" alt="">
            </div>
        </div>
    </div>
    <div class="flex min-h-screen relative" x-data="{ sidebarOpen: false }">
        <!-- Mobile Header -->
        <div class="lg:hidden fixed top-0 w-full z-40 bg-background-dark/80 backdrop-blur-md border-b border-white/5 p-4 flex items-center justify-between">
            <a href="{{ route('admin.index') }}" class="flex items-center gap-4">
                <div class="flex flex-col">
                    <span class="text-sm font-bold tracking-[0.2em] text-white">ZAMANÉ</span>
                    <span class="text-[8px] uppercase tracking-[0.4em] text-primary font-bold">Atelier</span>
                </div>
            </a>
            <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="p-2 text-white/60 hover:text-white">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-80 border-r border-white/5 bg-background-dark/95 backdrop-blur-xl flex flex-col fixed h-screen z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
            <div class="p-10 border-b border-white/5 flex justify-between items-start">
                <div>
                    <a href="{{ route('admin.index') }}" class="flex items-center gap-4">
                        <div class="flex flex-col">
                            <h1 class="text-2xl font-bold tracking-[0.2em] text-white uppercase leading-none">ZAMANÉ</h1>
                            <span class="text-[10px] uppercase font-bold tracking-[0.4em] text-primary mt-2">Production Vault</span>
                        </div>
                    </a>
                </div>
                <button onclick="document.getElementById('sidebar').classList.add('-translate-x-full')" class="lg:hidden text-white/40 hover:text-white">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <nav class="flex-1 p-8 space-y-3 overflow-y-auto">
                {{-- Nav links --}}
                <a href="{{ route('admin.index') }}" class="w-full flex items-center gap-4 px-6 py-4 rounded-xl transition-all {{ request()->routeIs('admin.index') ? 'bg-primary text-black font-bold shadow-lg shadow-primary/20' : 'text-white/40 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <span class="text-xs uppercase tracking-[0.2em] font-bold">Inventory</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="w-full flex items-center gap-4 px-6 py-4 rounded-xl transition-all {{ request()->routeIs('admin.orders') ? 'bg-primary text-black font-bold shadow-lg shadow-primary/20' : 'text-white/40 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">orders</span>
                    <span class="text-xs uppercase tracking-[0.2em] font-bold">Orders</span>
                </a>
                <a href="{{ route('admin.contacts') }}" class="w-full flex items-center gap-4 px-6 py-4 rounded-xl transition-all {{ request()->routeIs('admin.contacts') ? 'bg-primary text-black font-bold shadow-lg shadow-primary/20' : 'text-white/40 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">mail</span>
                    <span class="text-xs uppercase tracking-[0.2em] font-bold">Concierge Inbox</span>
                </a>
                <a href="{{ route('admin.analytics') }}" class="w-full flex items-center gap-4 px-6 py-4 rounded-xl text-white/40 hover:text-white hover:bg-white/5 transition-all group {{ request()->routeIs('admin.analytics') ? 'text-primary bg-white/5' : '' }}">
                    <span class="material-symbols-outlined text-sm group-hover:scale-110 transition-transform">insights</span>
                    <span class="text-[10px] uppercase font-bold tracking-[0.3em]">Analytics</span>
                </a>
            </nav>

            <div class="p-8 border-t border-white/5">
                <div class="flex items-center gap-4 p-5 bg-white/5 rounded-2xl border border-white/10">
                    <div class="size-10 rounded-full bg-gradient-to-tr from-primary to-yellow-600 flex items-center justify-center font-bold text-black text-xs">SH</div>
                    <div class="flex-1">
                        <p class="text-[10px] font-bold text-white uppercase tracking-widest">Saad Hasan</p>
                        <p class="text-[8px] text-white/40 uppercase tracking-[0.3em] mt-1 font-bold">Global Curator</p>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-sm">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main -->
        <main class="flex-1 lg:ml-80 p-6 lg:p-16 overflow-y-auto no-scrollbar pt-20 lg:pt-16">
            @yield('content')
        </main>
    </div>
    <script>
        window.addEventListener('scroll', () => {
            const scroll = window.pageYOffset;
            const bg = document.querySelector('.parallax-bg');
            if (bg) {
                bg.style.transform = `translateY(${scroll * 0.05}px)`;
            }
        });
    </script>
</body>
</html>
