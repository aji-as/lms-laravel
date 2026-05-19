<x-layout>
<main class="relative min-h-screen bg-[#fcfdfe] overflow-x-hidden pb-12 selection:bg-indigo-100 selection:text-indigo-700">
    
    <!-- DYNAMIC CSS GRAPHICS (Animated Mesh Background) -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <!-- Blue Blob -->
        <div class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] rounded-full bg-gradient-to-br from-blue-500/20 to-indigo-600/20 blur-[120px] animate-blob"></div>
        <!-- Purple Blob -->
        <div class="absolute bottom-[5%] left-[-10%] w-[600px] h-[600px] rounded-full bg-gradient-to-tr from-purple-400/10 to-pink-500/10 blur-[100px] animate-blob animation-delay-2000"></div>
        <!-- Amber/Cyan Accent -->
        <div class="absolute top-[30%] left-[15%] w-[300px] h-[300px] rounded-full bg-cyan-400/10 blur-[80px] animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative z-10 p-5 md:p-10 lg:p-16 max-w-[1600px] mx-auto">
        
        <!-- Welcome Header -->
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div class="animate-fade-in-down">
                <div class="flex items-center gap-2 mb-2">
                    <span class="h-1 w-8 bg-blue-600 rounded-full"></span>
                    <span class="text-xs font-black text-blue-500 uppercase tracking-[0.3em]">Selamat datang</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                    Halo, <span class=" bg-clip-text text-blue-600">{{ucwords(Auth::user()->name)}}</span> 
                </h1>
                <p class="text-slate-500 mt-2 text-lg font-medium">Siap untuk melanjutkan progres belajar hari ini?</p>
            </div>
        
        </header>

        <!-- Stats Grid -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <!-- Card 1: Kelas Dibuat -->
            <div class="group relative overflow-hidden bg-slate-900 rounded-3xl p-10 shadow-2xl shadow-indigo-900/20 transition-all duration-500 hover:-translate-y-2">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-all duration-700"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <h2 class="text-6xl font-black text-white mb-2 tracking-tighter">12</h2>
                        <p class="text-blue-600 font-bold uppercase tracking-widest text-xs">Kelas Yang Kamu Buat</p>
                    </div>
                    <div class="w-20 h-20 bg-white/5 backdrop-blur-2xl rounded-[2rem] flex items-center justify-center border border-white/10 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-layer-group text-4xl text-blue-600"></i>
                    </div>
                </div>
                <div class="mt-8 flex items-center gap-2 text-emerald-400 text-sm font-bold">
                    <i class="fa-solid fa-arrow-up"></i>
                    <span>2 kelas baru bulan ini</span>
                </div>
            </div>

            <!-- Card 2: Kelas Diikuti -->
            <div class="group relative overflow-hidden bg-white rounded-3xl p-10 shadow-xl shadow-slate-200/60 border border-slate-100 transition-all duration-500 hover:-translate-y-2">
                <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl group-hover:bg-blue-500/10 transition-all duration-700"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <h2 class="text-6xl font-black text-slate-900 mb-2 tracking-tighter">08</h2>
                        <p class="text-blue-600 font-bold uppercase tracking-widest text-xs">Kelas Yang Diikuti</p>
                    </div>
                    <div class="w-20 h-20 bg-blue-50 rounded-[2rem] flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-book-open-reader text-4xl text-blue-600"></i>
                    </div>
                </div>
                <div class="mt-8 flex items-center gap-2 text-slate-400 text-sm font-medium">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Terakhir aktif 4 jam yang lalu</span>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- 4 Terakhir Diakses -->
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                            <i class="fa-solid fa-bolt text-white"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Terakhir Diakses</h3>
                    </div>
                    <button class="text-sm font-bold text-blue-500 hover:underline">Explore More</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Dummy Kelas 1 -->
                    <div class="group bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <span class="px-3 py-1 bg-indigo-50 text-blue-500 text-[10px] font-black uppercase rounded-lg tracking-widest">Web Development</span>
                            <button class="text-slate-300 hover:text-slate-600"><i class="fa-solid fa-ellipsis"></i></button>
                        </div>
                        <h4 class="text-xl font-extrabold text-slate-800 mb-2 leading-snug group-hover:text-indigo-600 transition-colors">Mastering Laravel 11 & Inertia.js</h4>
                        <p class="text-sm text-slate-500 mb-6 font-medium">32 Materi • 12 Jam Belajar</p>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between text-[10px] font-black uppercase tracking-tighter">
                                <span class="text-slate-400">Progres Belajar</span>
                                <span class="text-indigo-600">85%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-indigo-500 to-blue-500 h-full rounded-full w-[85%] transition-all duration-1000"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Dummy Kelas 2 -->
                    <div class="group bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <span class="px-3 py-1 bg-purple-50 text-purple-600 text-[10px] font-black uppercase rounded-lg tracking-widest">UI/UX Design</span>
                            <button class="text-slate-300 hover:text-slate-600"><i class="fa-solid fa-ellipsis"></i></button>
                        </div>
                        <h4 class="text-xl font-extrabold text-slate-800 mb-2 leading-snug group-hover:text-purple-600 transition-colors">Advanced Figma Design System</h4>
                        <p class="text-sm text-slate-500 mb-6 font-medium">18 Materi • 5 Jam Belajar</p>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between text-[10px] font-black uppercase tracking-tighter">
                                <span class="text-slate-400">Progres Belajar</span>
                                <span class="text-purple-600">40%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-full rounded-full w-[40%] transition-all duration-1000"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Dummy Kelas 3 -->
                    <div class="group bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase rounded-lg tracking-widest">Data Science</span>
                            <button class="text-slate-300 hover:text-slate-600"><i class="fa-solid fa-ellipsis"></i></button>
                        </div>
                        <h4 class="text-xl font-extrabold text-slate-800 mb-2 leading-snug group-hover:text-emerald-600 transition-colors">Python for Machine Learning</h4>
                        <p class="text-sm text-slate-500 mb-6 font-medium">45 Materi • 20 Jam Belajar</p>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between text-[10px] font-black uppercase tracking-tighter">
                                <span class="text-slate-400">Progres Belajar</span>
                                <span class="text-emerald-600">12%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-full rounded-full w-[12%] transition-all duration-1000"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Dummy Kelas 4 -->
                    <div class="group bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <span class="px-3 py-1 bg-amber-50 text-amber-600 text-[10px] font-black uppercase rounded-lg tracking-widest">Marketing</span>
                            <button class="text-slate-300 hover:text-slate-600"><i class="fa-solid fa-ellipsis"></i></button>
                        </div>
                        <h4 class="text-xl font-extrabold text-slate-800 mb-2 leading-snug group-hover:text-amber-600 transition-colors">Social Media Strategy 2024</h4>
                        <p class="text-sm text-slate-500 mb-6 font-medium">10 Materi • 3 Jam Belajar</p>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between text-[10px] font-black uppercase tracking-tighter">
                                <span class="text-slate-400">Progres Belajar</span>
                                <span class="text-emerald-500">Completed</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full w-full transition-all duration-1000"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl p-9 border border-slate-100 shadow-2xl shadow-slate-200/50">
                    <h3 class="text-2xl font-black text-slate-900 mb-10 tracking-tight">Aktivitas Terbaru</h3>
                    
                    <div class="space-y-10 relative before:absolute before:inset-0 before:left-[21px] before:w-[2px] before:bg-slate-100">
                        <!-- Activity 1 -->
                        <div class="relative flex gap-5 animate-fade-in-right">
                            <div class="relative z-10 w-11 h-11 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-100 shrink-0">
                                <i class="fa-solid fa-cloud-arrow-up text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[13px] font-bold text-slate-800 leading-tight">Materi Baru Diunggah</p>
                                <p class="text-[12px] text-slate-500 mt-1 leading-relaxed">Anda mengunggah <span class="text-indigo-600 font-bold">"Setup Environment"</span> ke kelas Laravel 11.</p>
                                <span class="text-[9px] font-black text-slate-300 uppercase mt-2 block tracking-widest">2 Menit Lalu</span>
                            </div>
                        </div>

                        <!-- Activity 2 -->
                        <div class="relative flex gap-5 animate-fade-in-right delay-100">
                            <div class="relative z-10 w-11 h-11 rounded-2xl bg-emerald-500 flex items-center justify-center shadow-lg shadow-emerald-100 shrink-0">
                                <i class="fa-solid fa-check-double text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[13px] font-bold text-slate-800 leading-tight">Tugas Berhasil Dinilai</p>
                                <p class="text-[12px] text-slate-500 mt-1 leading-relaxed">15 siswa telah menerima nilai untuk <span class="text-emerald-600 font-bold">"Tugas UX Research"</span>.</p>
                                <span class="text-[9px] font-black text-slate-300 uppercase mt-2 block tracking-widest">45 Menit Lalu</span>
                            </div>
                        </div>

                        <!-- Activity 3 -->
                        <div class="relative flex gap-5 animate-fade-in-right delay-200">
                            <div class="relative z-10 w-11 h-11 rounded-2xl bg-amber-500 flex items-center justify-center shadow-lg shadow-amber-100 shrink-0">
                                <i class="fa-solid fa-message text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[13px] font-bold text-slate-800 leading-tight">Diskusi Baru</p>
                                <p class="text-[12px] text-slate-500 mt-1 leading-relaxed"><span class="font-bold">Budi Pratama</span> bertanya pada topik "Konfigurasi Database".</p>
                                <span class="text-[9px] font-black text-slate-300 uppercase mt-2 block tracking-widest">3 Jam Lalu</span>
                            </div>
                        </div>
                    </div>

                    <button class="w-full mt-12 py-4 bg-slate-50 text-slate-400 hover:bg-slate-900 hover:text-white rounded-[1.5rem] font-black text-[10px] uppercase tracking-[0.2em] transition-all duration-300">
                        Lihat Seluruh Riwayat
                    </button>
                </div>
            </div>

        </div>
    </div>
</main>

<style>
    /* Custom Keyframes for Animations */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(40px, -60px) scale(1.1); }
        66% { transform: translate(-30px, 30px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes fade-in-right {
        0% { opacity: 0; transform: translateX(-20px); }
        100% { opacity: 1; transform: translateX(0); }
    }

    .animate-blob { animation: blob 10s infinite; }
    .animate-fade-in-down { animation: fade-in-down 0.8s ease-out forwards; }
    .animate-fade-in-right { animation: fade-in-right 0.6s ease-out forwards; }
    
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-4000 { animation-delay: 4s; }
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
</style>
</main>
</x-layout>