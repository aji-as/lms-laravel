<x-layout-dashboard :kelas="$kelas">

    @php
        // Mock data tetap dipertahankan, namun siap diganti dengan data dinamis dari Controller
        $pertemuan = $pertemuan ?? [
            [
                'id' => 1,
                'judul' => 'Pertemuan 1',
                'tanggal' => '12 Mei 2026',
                'materi' => 'Pengenalan Laravel',
                'hadir' => 28,
                'izin' => 3,
                'alfa' => 1,
            ],
            [
                'id' => 2,
                'judul' => 'Pertemuan 2',
                'tanggal' => '14 Mei 2026',
                'materi' => 'Routing & Controller',
                'hadir' => 30,
                'izin' => 1,
                'alfa' => 1,
            ],
            [
                'id' => 3,
                'judul' => 'Pertemuan 3',
                'tanggal' => '16 Mei 2026',
                'materi' => 'Blade Template',
                'hadir' => 29,
                'izin' => 2,
                'alfa' => 1,
            ],
        ];
    @endphp

    <div class="p-6 md:p-8 max-w-7xl mx-auto">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 uppercase tracking-wider mb-1">
                    <span>Manajemen Kelas</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                    <span class="text-gray-500">{{ $kelas->nama ?? 'Detail Kelas' }}</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-black text-gray-900 tracking-tight">
                    Daftar Pertemuan
                </h1>
                <p class="text-gray-500 text-sm mt-1">
                    Pilih atau klik kartu pertemuan untuk melihat detail kehadiran siswa secara menyeluruh.
                </p>
            </div>
            
            <!-- Tambahan Tombol Aksi Opsional (Contoh: Tambah Pertemuan) -->
            <div>
                <button class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm hover:shadow transition-all active:scale-95">
                    <i class="fa-solid fa-plus text-xs"></i>
                    Pertemuan Baru
                </button>
            </div>
        </div>

        <!-- Card Grid Pertemuan -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            @forelse ($pertemuan as $item)
                <!-- Seluruh card diubah menjadi komponen interaktif -->
                <div class="group bg-white border border-gray-100 rounded-3xl p-6 shadow-sm hover:shadow-xl hover:border-blue-100 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between relative overflow-hidden">
                    
                    <!-- Dekorasi Garis Hover -->
                    <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>

                    <div>
                        <!-- Bagian Atas / Header Card -->
                        <div class="flex justify-between items-start mb-5">
                            <div>
                                <h2 class="text-lg font-bold text-gray-800 group-hover:text-blue-600 transition-colors line-clamp-1">
                                    {{ $item['judul'] }}
                                </h2>
                                <p class="text-xs font-medium text-gray-400 mt-1 flex items-center gap-1.5">
                                    <i class="fa-regular fa-calendar text-[11px]"></i>
                                    {{ $item['tanggal'] }}
                                </p>
                            </div>

                            <!-- Efek Zoom pada Icon Box saat Hover -->
                            <div class="w-11 h-11 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 transform group-hover:rotate-6">
                                <i class="fa-solid fa-book-open text-sm"></i>
                            </div>
                        </div>

                        <!-- Bagian Materi -->
                        <div class="mb-6 bg-gray-50/60 rounded-2xl p-3.5 border border-gray-100/50">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1">
                                Materi Pembelajaran
                            </p>
                            <p class="font-semibold text-sm text-gray-700 line-clamp-2">
                                {{ $item['materi'] }}
                            </p>
                        </div>

                        <!-- Bagian Statistik Kehadiran -->
                        <div class="grid grid-cols-3 gap-2.5 mb-5">
                            <!-- Hadir -->
                            <div class="bg-emerald-50/60 border border-emerald-100/50 rounded-2xl p-2.5 text-center">
                                <p class="text-emerald-600 text-[10px] font-bold uppercase tracking-wider flex items-center justify-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Hadir
                                </p>
                                <p class="text-xl font-extrabold text-emerald-700 mt-1">
                                    {{ $item['hadir'] }}
                                </p>
                            </div>

                            <!-- Izin -->
                            <div class="bg-amber-50/60 border border-amber-100/50 rounded-2xl p-2.5 text-center">
                                <p class="text-amber-600 text-[10px] font-bold uppercase tracking-wider flex items-center justify-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Izin
                                </p>
                                <p class="text-xl font-extrabold text-amber-700 mt-1">
                                    {{ $item['izin'] }}
                                </p>
                            </div>

                            <!-- Alfa (Perbaikan Bug Class Tailwind) -->
                            <div class="bg-rose-50/60 border border-rose-100/50 rounded-2xl p-2.5 text-center">
                                <p class="text-rose-600 text-[10px] font-bold uppercase tracking-wider flex items-center justify-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Alfa
                                </p>
                                <p class="text-xl font-extrabold text-rose-700 mt-1">
                                    {{ $item['alfa'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Footer / Link Detail -->
                    <div class="pt-4 border-t border-gray-100 mt-auto">
                        <a href="{{ route('teacher.detail-kehadiran', $item['id']) }}"
                            class="flex items-center justify-between w-full group/link py-1 text-xs font-bold text-blue-600 uppercase tracking-widest hover:text-blue-700 transition-colors">
                            <span>Lihat Detail Absensi</span>
                            <div class="w-6 h-6 rounded-full bg-blue-50 flex items-center justify-center group-hover/link:bg-blue-100 transition-colors">
                                <i class="fa-solid fa-arrow-right text-[10px] transform group-hover/link:translate-x-0.5 transition-transform"></i>
                            </div>
                        </a>
                    </div>

                </div>
            @empty
                <!-- Tampilan jika data pertemuan kosong -->
                <div class="col-span-full bg-gray-50 border border-dashed border-gray-200 rounded-3xl p-12 text-center">
                    <div class="w-16 h-16 bg-gray-100 text-gray-400 flex items-center justify-center rounded-2xl mx-auto mb-4">
                        <i class="fa-solid fa-calendar-xmark text-xl"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-800">Belum Ada Pertemuan</h3>
                    <p class="text-sm text-gray-500 mt-1 max-w-sm mx-auto">
                        Data pertemuan untuk kelas ini belum dibuat atau belum dimasukkan oleh sistem.
                    </p>
                </div>
            @endforelse

        </div>
    </div>

</x-layout-dashboard>