<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Chirper' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    <!-- DaisyUI & Tailwind -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.10.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js (WAJIB ADA agar tombol berfungsi) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        // Konfigurasi Tailwind agar mendukung mode gelap via class
        tailwind.config = {
            darkMode: 'class',
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body 
    x-data="{ 
        darkMode: localStorage.getItem('theme') === 'dark' 
    }" 
    x-init="
        $watch('darkMode', val => {
            localStorage.setItem('theme', val ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', val ? 'dark' : 'light');
        });
        // Inisialisasi tema saat pertama kali load
        document.documentElement.setAttribute('data-theme', darkMode ? 'dark' : 'light');
    "
    :class="{ 'dark': darkMode }"
    class="min-h-screen bg-base-200 font-sans text-base-content transition-colors duration-300"
>

    <div class="drawer">
        <input id="main-drawer" type="checkbox" class="drawer-toggle" />
        
        <div class="drawer-content flex flex-col">
            <header class="navbar bg-base-100/80 backdrop-blur-md sticky top-0 z-50 px-4 border-b border-base-300">
                <div class="flex-none">
                    <label for="main-drawer" class="btn btn-ghost flex items-center gap-2 px-3 cursor-pointer">
                        <span class="text-2xl">🐦</span>
                        <span class="text-xl font-bold tracking-tight">Chirper</span>
                    </label>
                </div>
                
                <div class="flex-1"></div>

                <!-- Tombol Switcher -->
                <div class="flex-none">
                    <button @click="darkMode = !darkMode" class="btn btn-ghost btn-circle">
                        <!-- Ikon Bulan (Tampil jika darkMode false/Light) -->
                        <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <!-- Ikon Matahari (Tampil jika darkMode true/Dark) -->
                        <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                </div>
            </header>

            <main class="p-4">
                {{ $slot }}
            </main>
        </div> 

        <!-- Sidebar -->
        <div class="drawer-side z-[60]">
            <label for="main-drawer" class="drawer-overlay"></label>
            <ul class="menu p-4 w-80 min-h-full bg-base-100 text-base-content border-r border-base-300">
                <li class="menu-title text-xs uppercase tracking-widest mb-4">Menu Utama</li>
                <li><a href="/" class="py-3 rounded-xl">Home</a></li>
                <li><a href="#" class="py-3 rounded-xl">Notifications</a></li>
                <li><a href="#" class="py-3 rounded-xl">Profile</a></li>
                <div class="divider"></div>
                <li><a class="text-error">Logout</a></li>
            </ul>
        </div>
    </div>

</body>
</html>