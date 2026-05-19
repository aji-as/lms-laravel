<x-layout>
<x-alert-succes></x-alert-succes>
<x-alert-failed></x-alert-failed>
<main class="relative min-h-screen bg-[#fcfdfe] overflow-x-hidden pb-24 selection:bg-indigo-100 selection:text-indigo-700">
    
    <!-- DYNAMIC CSS GRAPHICS -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-5%] left-[-5%] w-[400px] h-[400px] rounded-2xl bg-gradient-to-br from-indigo-400/10 to-blue-500/10 blur-[100px] animate-blob"></div>
        <div class="absolute bottom-[10%] right-[-5%] w-[500px] h-[500px] rounded-2xl bg-gradient-to-tr from-blue-400/10 to-purple-500/10 blur-[120px] animate-blob animation-delay-2000"></div>
    </div>

    <div class="relative z-10 p-5 md:p-10 lg:p-16 max-w-[1600px] mx-auto">
        
        <!-- Header Section -->
        <header class="flex flex-col gap-8 mb-12 animate-fade-in-down">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="h-1.5 w-10 bg-blue-600 rounded-2xl"></span>
                    <span class="text-xs font-black text-blue-600 uppercase tracking-[0.3em]">Student Portal</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                    Kelas yang <span class="bg-clip-text text-blue-600">kamu ikuti</span>
                </h1>
                <p class="text-slate-500 mt-2 text-lg font-medium">Akses materi dan tugas dari kelas yang telah kamu masuki.</p>
            </div>

            <!-- Search & Action Bar -->
            <div class="flex md:flex-row items-center gap-4 w-full">
                <div class="relative w-full md:flex-1 group">
                    <i class="fa-solid fa-search absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600"></i>
                    <input type="text" placeholder="Cari kelas saya..." 
                        class="w-full bg-white/60 backdrop-blur-xl border border-slate-200 rounded-2xl pl-14 pr-6 py-4 text-base focus:outline-none focus:ring-4 focus:ring-indigo-600/5 focus:border-indigo-600 transition-all shadow-sm">
                </div>
                
                <button id="btnGabung" class="md:w-auto bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-indigo-200 hover:bg-blue-700 hover:-translate-y-1 active:scale-95 transition-all flex items-center justify-center gap-3">
                    <i class="fa-solid fa-right-to-bracket text-lg hidden md:flex"></i>
                    <span>Gabung <span class="hidden sm:inline">Kelas</span></span>
                </button>
            </div>
        </header>

         <!-- Class Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse ($followClass as $class)
                @if($class->teacher_id != Auth::user()->id)
                    <div class="group bg-slate-200 rounded-3xl border border-slate-200/60 shadow-xl hover:shadow-[0_30px_60px_-15px_rgba(37,99,235,0.15)] hover:-translate-y-3 transition-all duration-500 flex flex-col h-full overflow-hidden">
                        <!-- Header Card dengan Gradient -->
                        <div class="relative h-40 {{ $class->warna ?? 'bg-blue-600' }} overflow-hidden">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors"></div>
                            <div class="absolute inset-0 opacity-30" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
                            
                            <div class="relative z-10 p-8 flex flex-col justify-between h-full">
                                <div class="flex justify-between items-start">
                                    <span class="px-3 py-1 bg-white/20 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-widest rounded-lg border border-white/30">
                                        {{ $class->name }}
                                    </span>
                                    <div class="text-white/80 group-hover:text-white transition-colors">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </div>
                                </div>
                                <h3 class="text-white font-extrabold text-2xl leading-tight line-clamp-2 tracking-tight group-hover:scale-[1.02] transition-transform origin-left">
                                    {{ $class->description }}
                                </h3>
                            </div>
                        </div>
                        
                        <!-- Body Card -->
                        <div class="p-8 flex flex-col flex-1 bg-white">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border border-slate-200 flex items-center justify-center text-blue-600 font-black shadow-inner text-lg">
                                    {{ strtoupper(collect(explode(' ', $class->teacher->name))->map(fn($n) => $n[0])->take(2)->implode('')) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-base font-bold text-slate-800 truncate">{{ $class->teacher->name ?? 'Pengajar' }}</p>
                                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-widest mt-0.5">Pengajar</p>
                                </div>
                            </div>
                            
                            <div class="mt-auto flex items-center justify-between pt-6 border-t border-slate-100">
                                <div class="flex items-center gap-2 text-slate-500 bg-slate-50 px-3 py-1.5 rounded-full">
                                    <i class="fa-solid fa-user-group text-[10px]"></i>
                                    <span class="text-xs font-bold">{{$class->anggota_kelas_count }} Siswa</span>
                                </div>
                                <a href="#" class="group/btn flex items-center gap-2 text-blue-600 text-sm font-bold uppercase tracking-wider">
                                    <span>Buka</span>
                                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center group-hover/btn:bg-blue-600 group-hover/btn:text-white transition-all">
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <!-- Empty State tetap sama namun dengan sentuhan warna blue-600 -->
                <div class="col-span-full py-32 flex flex-col items-center justify-center text-center">
                    <div class="w-32 h-32 bg-blue-50 rounded-[2.5rem] flex items-center justify-center mb-8 border-2 border-dashed border-blue-200 animate-pulse">
                        <i class="fa-solid fa-book-open text-5xl text-blue-300"></i>
                    </div>
                    <h3 class="text-3xl font-black text-slate-900 tracking-tight">Belum Ada Kelas</h3>
                    <p class="text-slate-500 font-medium mt-3 max-w-sm">Anda belum terdaftar di kelas manapun. Masukkan kode kelas untuk memulai belajar.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Gabung Kelas -->
    <div id="modalGabungKelas" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4 opacity-0 pointer-events-none transition-all duration-500">
        <div id="modalContent" class="bg-white rounded-3xl w-full max-w-md shadow-2xl p-8 md:p-10 transform scale-90 opacity-0 transition-all duration-500">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-black text-slate-900 tracking-tight">Gabung Kelas</h3>
                <button id="btnTutupModal" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-400 hover:text-red-500 transition-all">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form id="formGabungKelas" class="space-y-6" action="{{ route('myclass.join') }}" method="POST">
                @csrf
                
                <div class="space-y-3">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Kode Kelas</label>
                    <div class="relative">
                        <i class="fa-solid fa-key absolute left-5 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="text" name="code" id="inputKodeKelas" required 
                            placeholder="Contoh: XH92K1"
                            class="w-full outline-none bg-slate-50 border-2 border-slate-100 rounded-2xl pl-12 pr-6 py-5 text-lg font-bold text-slate-800 placeholder:font-normal focus:bg-white focus:ring-4 focus:ring-indigo-600/5 focus:border-indigo-600 transition-all uppercase">
                    </div>
                    <p class="text-[10px] text-slate-400 leading-relaxed px-1">
                        * Mintalah kode kelas kepada gurumu untuk dapat bergabung ke dalam kelas.
                    </p>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-600 py-5 rounded-2xl font-black text-xs uppercase tracking-widest text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all active:scale-95">
                        Gabung Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<style>
    @keyframes blob {
        0% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0, 0) scale(1); }
    }
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-blob { animation: blob 10s infinite; }
    .animate-fade-in-down { animation: fade-in-down 0.8s ease-out; }
    .animation-delay-2000 { animation-delay: 2s; }
</style>

<script>
    const btnGabung = document.getElementById('btnGabung');
    const modalWrapper = document.getElementById('modalGabungKelas');
    const modalContent = document.getElementById('modalContent');
    const btnTutup = document.getElementById('btnTutupModal');
    const form = document.getElementById('formGabungKelas');

    const toggleModal = (show) => {
        if(show) {
            modalWrapper.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-90', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        } else {
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-90', 'opacity-0');
            setTimeout(() => {
                modalWrapper.classList.add('opacity-0', 'pointer-events-none');
                form.reset();
            }, 300);
        }
    };

    btnGabung.addEventListener('click', () => toggleModal(true));
    btnTutup.addEventListener('click', () => toggleModal(false));
    modalWrapper.addEventListener('click', (e) => { if(e.target === modalWrapper) toggleModal(false); });

    // Handle input auto-uppercase
    const inputKode = document.getElementById('inputKodeKelas');
    inputKode.addEventListener('input', (e) => {
        e.target.value = e.target.value.toUpperCase();
    });
</script>
</x-layout>