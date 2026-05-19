<!-- Overlay Hitam (Glassmorphism Effect) -->
<div id="mobileOverlay" onclick="toggleSidebar()" 
    class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[60] hidden lg:hidden transition-opacity duration-300 opacity-0"></div>

<!-- Sidebar Offcanvas -->
<aside id="mobileSidebar" 
    class="fixed inset-y-0 left-0 z-[70] w-72 bg-white shadow-2xl transform -translate-x-full transition-transform duration-500 ease-out flex flex-col lg:hidden rounded-r-[2rem]">
    
    <!-- Header Sidebar -->
    <div class="h-[72px] flex items-center px-6 border-b border-slate-50 justify-between shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-100">
                <i class="fa-solid fa-graduation-cap text-lg"></i>
            </div>
            <div>
                <h1 class="text-base font-black text-slate-900 leading-none tracking-tight">RuangKelas</h1>
                <p class="text-[8px] font-black text-blue-600 uppercase tracking-widest mt-1">Mobile Menu</p>
            </div>
        </div>
        <button onclick="toggleSidebar()" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:text-rose-500 transition-all">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>

    <!-- Navigation List -->
    <nav class="flex-1 overflow-y-auto py-6 px-4 flex flex-col gap-2">
        @php
            $mobileNav = [
                ['route' => 'home.index', 'label' => 'Beranda', 'icon' => 'fa-house'],
                ['route' => 'home.myclass', 'label' => 'Kelas Anda', 'icon' => 'fa-sitemap'],
                ['route' => 'home.followclass', 'label' => 'Kelas Diikuti', 'icon' => 'fa-chart-pie'],
                ['route' => 'home.help', 'label' => 'Bantuan', 'icon' => 'fa-circle-question'],
            ];
        @endphp

        @foreach($mobileNav as $menu)
            <a href="{{ route($menu['route']) }}" 
               class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all duration-300 group
               {{ request()->routeIs($menu['route']) 
                  ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 font-bold' 
                  : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600' }}">
                
                <div class="w-8 flex justify-center">
                    <i class="fa-solid {{ $menu['icon'] }} text-lg transition-transform group-hover:scale-110"></i>
                </div>
                <span class="text-sm font-bold tracking-wide">{{ $menu['label'] }}</span>
                
                @if(request()->routeIs($menu['route']))
                    <div class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></div>
                @endif
            </a>
        @endforeach
    </nav>

    <!-- Footer Sidebar (User Info) -->
    <div class="p-4 border-t border-slate-50">
        <div class="bg-slate-50 rounded-2xl p-4 flex items-center gap-3">
            <img src="https://api.dicebear.com/7.x/initials/svg?seed={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" 
                 class="w-10 h-10 rounded-xl shadow-sm" alt="Profile">
            <div class="min-w-0">
                <p class="text-xs font-black text-slate-800 truncate">{{ Auth::user()->name }}</p>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ Auth::user()->role ?? 'User' }}</p>
            </div>
        </div>
    </div>
</aside>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('mobileOverlay');
        
        if (sidebar.classList.contains('-translate-x-full')) {
            // Buka
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            setTimeout(() => overlay.classList.replace('opacity-0', 'opacity-100'), 10);
        } else {
            // Tutup
            sidebar.classList.add('-translate-x-full');
            overlay.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }
    }
</script>