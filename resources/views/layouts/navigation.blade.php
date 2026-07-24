<nav x-data="{ open: false }" class="bg-slate-900 border-b border-slate-800">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
             <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center font-black text-white text-lg shadow-lg shadow-indigo-500/30">
        MS
    </div>
    <span class="text-xl font-extrabold tracking-wider text-white">
        GAME<span class="text-indigo-500">STORE</span>
    </span>
</a>

                <!-- Navigation Links -->
                <!-- Navigation Links -->
            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-slate-300 hover:text-white">
                    {{ __('Dashboard') }}
                </x-nav-link>
            
                <!-- Menu Khusus User -->
                <x-nav-link :href="route('katalog.index')" :active="request()->routeIs('katalog.*')" class="text-slate-300 hover:text-white">
                    {{ __('Game') }}
                </x-nav-link>

                <x-nav-link :href="route('orders.myOrders')" :active="request()->routeIs('orders.myOrders')" class="text-slate-300 hover:text-white">
                    {{ __('Pesanan Saya') }}
                </x-nav-link>

                <!-- Menu Khusus Admin (Otomatis tampil hanya jika role Admin) -->
               <!-- Menu Khusus Admin (Tampil Hanya Jika Role Admin) -->
@if (auth()->user()->role === 'admin')
    <x-nav-link :href="route('admin.games.index')" :active="request()->routeIs('admin.games.index')" class="text-slate-300 hover:text-white">
        {{ __('⚙️ Kelola Game') }}
    </x-nav-link>

    <!-- SHORTCUT TAMBAH GAME BARU -->
    <x-nav-link :href="route('admin.games.create')" :active="request()->routeIs('admin.games.create')" class="text-blue-400 hover:text-blue-300 font-bold">
        {{ __('➕ Tambah Game') }}
    </x-nav-link>

    <x-nav-link :href="route('admin.packages.index')" :active="request()->routeIs('admin.packages.*')" class="text-slate-300 hover:text-white">
        {{ __('💎 Kelola Paket') }}
    </x-nav-link>

    <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" class="text-slate-300 hover:text-white">
        {{ __('🛒 Transaksi') }}
    </x-nav-link>
@endif
            </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
    <x-slot name="trigger">
        <button class="inline-flex items-center gap-2.5 px-3 py-1.5 bg-gray-900 hover:bg-gray-800 text-gray-200 text-sm font-medium rounded-full border border-gray-800 shadow-inner focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition duration-200">
            
            <!-- Avatar Inisial Nama (Bentuk Bulat Semurna) -->
            <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-indigo-600 to-violet-500 text-white font-bold text-xs flex items-center justify-center uppercase shadow-sm">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>

            <!-- Nama User -->
            <span class="text-xs tracking-wide font-semibold">{{ Auth::user()->name }}</span>

            <!-- Icon Panah / Chevron Down -->
            <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
    </x-slot>

    <x-slot name="content">
        <!-- Card Menu Dropdown yang Muncul Saat Diklik -->
        <div class="mt-2 py-1.5 bg-gray-900 border border-gray-800/80 rounded-2xl shadow-2xl backdrop-blur-md">
            
            <!-- Header Ringkas Nama & Email di Dalam Dropdown -->
            <div class="px-4 py-2 border-b border-gray-800/60 mb-1">
                <p class="text-xs font-semibold text-gray-200 truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-gray-500 truncate">{{ Auth::user()->email }}</p>
            </div>

            <!-- Link Profile -->
            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 text-xs text-gray-300 hover:bg-indigo-600/10 hover:text-indigo-400 transition rounded-lg mx-1 px-3 py-2">
                <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                {{ __('Profile') }}
            </x-dropdown-link>

            <!-- Link Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center gap-2 text-xs text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition rounded-lg mx-1 px-3 py-2">
                    <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    {{ __('Log Out') }}
                </x-dropdown-link>
            </form>
        </div>
    </x-slot>
</x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
