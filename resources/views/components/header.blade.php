<header class="bg-white border-b border-gray-100 h-18 shrink-0 z-30 sticky top-0 py-3 md:py-5">
    <div class="flex justify-between items-center h-full px-4 md:px-8 max-w-360 mx-auto">
        
        <!-- Kiri: Hamburger + Logo + Desktop Menu -->
        <div class="flex items-center gap-4 lg:gap-8 h-full">
            
            <!-- Hamburger Button (Always visible on mobile) -->
            <button 
                onclick="toggleSidebar()"
                class="lg:hidden p-2 -ml-2 text-gray-500 hover:bg-gray-50 rounded-lg transition-all"
            >
                <i class="fa-solid fa-bars-staggered text-lg"></i>
            </button>
         
            <!-- Brand Logo -->
            @if (
                    !request()->routeIs('dashboard.teacher') &&
                    !request()->routeIs('teacher.*') &&
                    !request()->routeIs('dashboard.student') &&
                    !request()->routeIs('student.*')
                )
                <div class="flex items-center gap-2 cursor-pointer">
                    <div class=" w-8 h-8  md:w-10 md:h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white shadow-md shadow-blue-100">
                        <i class="fa-solid fa-graduation-cap text-lg"></i>
                    </div>

                    <div class="hidden sm:block">
                        <h1 class="text-sm font-bold text-gray-900 leading-none tracking-tight">
                            KelasKu
                        </h1>
                        <span class="text-[8px] font-bold text-blue-600 uppercase tracking-[0.2em]">
                            by Giestar
                        </span>
                    </div>
                </div>

                <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center h-full gap-8 ml-4 md:ml-8 lg:ml-16">

                <!-- Beranda -->
                <a 
                    href="{{ route('home.index') }}"
                    class="text-sm h-full flex items-center transition-all pt-0.5
                    {{ request()->routeIs('home.index') 
                        ? 'font-bold text-blue-600 border-b-2 border-blue-600' 
                        : 'font-medium text-gray-500 hover:text-blue-600'
                    }}"
                >
                    Beranda
                </a>

                <!-- Kelas Anda -->
                <a 
                    href="{{ route('home.myclass') }}"
                    class="text-sm h-full flex items-center transition-all pt-0.5
                    {{ request()->routeIs('home.myclass') 
                        ? 'font-bold text-blue-600 border-b-2 border-blue-600' 
                        : 'font-medium text-gray-500 hover:text-blue-600'
                    }}"
                >
                    Kelas Anda
                </a>

                <!-- Kelas Diikuti -->
                <a 
                    href="{{ route('home.followclass') }}"
                    class="text-sm h-full flex items-center transition-all pt-0.5
                    {{ request()->routeIs('home.followclass') 
                        ? 'font-bold text-blue-600 border-b-2 border-blue-600' 
                        : 'font-medium text-gray-500 hover:text-blue-600'
                    }}"
                >
                    Kelas Diikuti
                </a>

                <!-- Bantuan -->
                <a 
                    href="{{ route('home.help') }}"
                    class="text-sm h-full flex items-center transition-all pt-0.5
                    {{ request()->routeIs('home.help') 
                        ? 'font-bold text-blue-600 border-b-2 border-blue-600' 
                        : 'font-medium text-gray-500 hover:text-blue-600'
                    }}"
                >
                    Bantuan
                </a>

            </nav>
            @endif
            


            
        </div>
        
        <!-- Kanan -->
        <div class="flex items-center gap-2 md:gap-4">

            <!-- Notification -->
            <button class="p-2 md:p-2.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-full transition-all relative">
                <i class="fa-regular fa-bell"></i>

                <span class="absolute top-1.5 right-1.5 md:top-2 md:right-2 w-2 h-2 bg-danger rounded-full border-2 border-white"></span>
            </button>

            <!-- Profile -->
            <div class="flex items-center gap-2 pl-2 md:pl-4 border-l border-gray-100 cursor-pointer hover:opacity-80">

                <img 
                    src="https://api.dicebear.com/7.x/initials/svg?seed={{ urlencode(Auth::user()->name) }}"
                    class="w-8 h-8 rounded-full bg-blue-500 border border-gray-100"
                >

                <div class="hidden md:block text-left">

                    <p class="text-[10px] font-bold text-gray-800 leading-none">
                        {{ Auth::user()->name }}
                    </p>
                </div>

                <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 ml-1 hidden sm:block"></i>

            </div>
        </div>
    </div>
</header>