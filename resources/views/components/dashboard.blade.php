<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        
        <!-- Kolom Kiri: Profil Singkat -->
        <div class="md:col-span-1">
            <div class="card bg-base-100 shadow-xl border border-base-300">
                <div class="card-body items-center text-center">
                    <div class="avatar placeholder mb-2">
                        <div class="bg-primary text-primary-content rounded-full w-20">
                            <span class="text-3xl font-bold">S</span>
                        </div>
                    </div>
                    <h2 class="card-title text-base-content">Sardi</h2>
                    <p class="text-sm text-base-content/60">@msardi_cloud</p>
                    <div class="divider"></div>
                    <div class="flex justify-around w-full">
                        <div>
                            <div class="font-bold">12</div>
                            <div class="text-xs opacity-50">Chirps</div>
                        </div>
                        <div>
                            <div class="font-bold">250</div>
                            <div class="text-xs opacity-50">Followers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Tengah: Feed Utama -->
        <div class="md:col-span-2 space-y-6">
            <!-- Form Input Chirp Baru -->
            <div class="card bg-base-100 shadow-xl border border-base-300">
                <div class="card-body p-4">
                    <textarea 
                        placeholder="Apa yang Anda pikirkan hari ini?" 
                        class="textarea textarea-bordered w-full bg-base-200 focus:outline-primary border-none text-base-content"
                        rows="3"></textarea>
                    <div class="card-actions justify-end mt-2">
                        <button class="btn btn-primary btn-sm rounded-full px-6">Chirp!</button>
                    </div>
                </div>
            </div>

            <!-- List Postingan (Contoh Feed) -->
            <div class="space-y-4">
                <div class="card bg-base-100 shadow-md border border-base-300 hover:border-primary/50 transition-all">
                    <div class="card-body p-5">
                        <div class="flex gap-3">
                            <div class="avatar placeholder">
                                <div class="bg-neutral text-neutral-content rounded-full w-10">
                                    <span>U</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-bold text-base-content">User Lain</h3>
                                <p class="text-xs text-base-content/50">2 jam yang lalu</p>
                            </div>
                        </div>
                        <p class="mt-3 text-base-content">Halo Sardi! Selamat datang di aplikasi Chirper versi terbaru. Desainnya terlihat sangat elegan dengan warna biru ini.</p>
                        <div class="card-actions mt-4 gap-4">
                            <button class="btn btn-ghost btn-xs gap-2">❤️ 12</button>
                            <button class="btn btn-ghost btn-xs gap-2">💬 4</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Rekomendasi/Trending -->
        <div class="md:col-span-1">
            <div class="card bg-base-100 shadow-xl border border-base-300">
                <div class="card-body p-4">
                    <h2 class="font-bold text-lg mb-3 text-base-content">Sedang Tren</h2>
                    <div class="space-y-3">
                        <div>
                            <p class="text-primary font-medium text-sm">#LaravelCloud</p>
                            <p class="text-xs opacity-50">1.2K Chirps</p>
                        </div>
                        <div>
                            <p class="text-primary font-medium text-sm">#TailwindCSS</p>
                            <p class="text-xs opacity-50">850 Chirps</p>
                        </div>
                        <div>
                            <p class="text-primary font-medium text-sm">#AlpineJS</p>
                            <p class="text-xs opacity-50">430 Chirps</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>