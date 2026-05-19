@php
    $role = request('role', 'guru');

    $menus = [
        'guru' => [
            [
                'label' => 'Timeline',
                'icon' => 'fa-clock-rotate-left',
                'route' => 'dashboard.teacher',
            ],
            [
                'label' => 'Daftar Hadir',
                'icon' => 'fa-clipboard-user',
                'route' => 'teacher.kehadiran',
            ],
            [
                'label' => 'Materi',
                'icon' => 'fa-book-bookmark',
                'route' => 'teacher.materi',
            ],
            [
                'label' => 'Tugas',
                'icon' => 'fa-file-signature',
                'route' => 'teacher.tugas',
            ],
            [
                'label' => 'Diskusi',
                'icon' => 'fa-message',
                'route' => 'teacher.diskusi',
            ],
            [
                'label' => 'Nilai',
                'icon' => 'fa-chart-simple',
                'route' => 'teacher.nilai',
            ],
            [
                'label' => 'Anggota Kelas',
                'icon' => 'fa-user-group',
                'route' => 'teacher.anggota-kelas',
            ],
            [
                'label' => 'Pengaturan',
                'icon' => 'fa-gear',
                'route' => 'teacher.pengaturan',
            ],
        ],
    ];

    $activeMenu = $menus[$role] ?? $menus['guru'];
@endphp
<div id="sidebarOverlay"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm z-30 hidden lg:hidden"
     onclick="toggleSidebar()">
</div>

<aside id="sidebar"
    class="fixed lg:static inset-y-0 left-0 w-64 bg-white flex flex-col h-full border-r border-gray-100 z-40 transition-transform duration-300 sidebar-closed lg:translate-x-0 overflow-hidden shadow-sm">

    <div class="flex flex-col h-full">

        <!-- Brand -->
        <div class="p-6 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h1 class="text-sm font-bold">RuangKelas</h1>
                    <span class="text-[8px] text-blue-600 font-bold uppercase">
                        by Giestar
                    </span>
                </div>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-400">
                <i class="fa-solid fa-circle-xmark text-xl"></i>
            </button>
        </div>

        <!-- Menu -->
        <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
            @foreach ($activeMenu as $menu)

                @php
                    $isActive = request()->routeIs($menu['route']);
                @endphp

                <a href="{{ route($menu['route'], $kelas) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all
                    {{ $isActive
                        ? 'bg-blue-50 text-blue-600'
                        : 'text-gray-500 hover:bg-gray-50 hover:text-blue-600'
                    }}">

                    <i class="fa-solid {{ $menu['icon'] }} w-5"></i>

                    <span class="text-sm">
                        {{ $menu['label'] }}
                    </span>
                </a>

            @endforeach
        </nav>

        <!-- Action Bottom (Tombol Keluar) -->
        <div class="p-4 border-t border-gray-100">
            <a href="{{ Auth::id() === $kelas->teacher_id
                ? route('home.myclass', $kelas)
                : route('home.followclass', $kelas)
            }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-red-500 hover:bg-red-50 transition-all group"
            onclick="return confirm('Apakah Anda yakin ingin keluar dari kelas ini?')">
                <i class="fa-solid fa-right-from-bracket w-5 transition-transform group-hover:-translate-x-1"></i>
                <span class="text-sm">Keluar Kelas</span>
            </a>
        </div>

    </div>
</aside>