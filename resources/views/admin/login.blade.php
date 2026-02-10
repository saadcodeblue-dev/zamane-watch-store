<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZAMANÉ Admin | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#f2b90d',
                        'background-dark': '#0a0a0a',
                        'surface-dark': '#141414',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes slow-rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-slow-rotate {
            animation: slow-rotate 120s linear infinite;
        }
    </style>
</head>
<body class="bg-background-dark text-white font-sans flex items-center justify-center min-h-screen overflow-hidden">
    <!-- Global Background -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden opacity-[0.05]">
        <div class="absolute inset-[-20%] flex items-center justify-center">
            <div class="relative w-[80vw] h-[80vw] max-w-[1200px] max-h-[1200px] animate-slow-rotate">
                <div class="absolute inset-0 bg-primary/20 blur-[180px] rounded-full scale-110"></div>
                <img src="/brand-bg.png" class="w-full h-full object-contain contrast-125 brightness-110" alt="">
            </div>
        </div>
    </div>
    <div class="bg-surface-dark border border-white/10 p-8 rounded-3xl w-full max-w-md shadow-2xl relative z-10">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold tracking-[0.3em] text-white uppercase">ZAMANÉ</h1>
            <p class="text-primary text-[10px] uppercase tracking-[0.6em] mt-3 font-bold">ZAMANÉ Exhibition Portal</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
            @csrf
            <div class="space-y-2">
                <label class="text-[10px] uppercase font-bold tracking-widest text-white/30 ml-1">Email Identifier</label>
                <input type="email" name="email" class="w-full bg-white/5 border border-white/10 rounded-xl px-5 py-4 text-white focus:border-primary outline-none transition-all" value="admin@zamane.com">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] uppercase font-bold tracking-widest text-white/30 ml-1">Archive Key (Password)</label>
                <input type="password" name="password" class="w-full bg-white/5 border border-white/10 rounded-xl px-5 py-4 text-white focus:border-primary outline-none transition-all" value="admin123">
            </div>

            @if($errors->any())
                <p class="text-red-500 text-xs">{{ $errors->first() }}</p>
            @endif

            <button type="submit" class="w-full bg-primary text-black font-bold py-5 rounded-xl uppercase tracking-widest text-xs hover:bg-white transition-all shadow-xl shadow-primary/10">
                Access Vault
            </button>
        </form>

        <p class="text-white/20 text-[10px] text-center mt-12 uppercase tracking-[0.3em]">Encrypted Session Management</p>
    </div>
</body>
</html>
