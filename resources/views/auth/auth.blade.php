<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar | RuangKelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#00AEEF',
                        secondary: '#E6F7FF',
                        dark: '#1F1F1F'
                    }
                }
            }
        }
    </script>
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .auth-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Floating Label Logic */
        .input-group input:focus ~ label,
        .input-group input:not(:placeholder-shown) ~ label {
            transform: translateY(-20px) scale(0.85);
            color: #00AEEF;
            background-color: white;
            padding: 0 4px;
        }
        /* Hide password toggle default webkit */
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }
    </style>
</head>
<body class="bg-[#F4F7FE] font-sans min-h-screen flex items-center justify-center p-4">

    <!-- Background Decoration -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-primary/10 blur-[100px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-blue-400/10 blur-[100px]"></div>
    </div>

    <!-- Main Container -->
    <div class="w-full max-w-[1000px] flex flex-col md:flex-row glass-effect rounded-[32px] shadow-2xl shadow-blue-200/50 overflow-hidden auth-card">
        
        <!-- KIRI: Ilustrasi/Info -->
        <div class="hidden md:flex md:w-1/2 bg-primary p-12 flex-col justify-between text-white relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-primary shadow-lg">
                        <i class="fa-solid fa-graduation-cap text-xl"></i>
                    </div>
                    <h1 class="text-xl font-bold tracking-tight">RuangKelas</h1>
                </div>
                <h2 class="text-3xl font-bold leading-tight mb-4">Mulai Belajar Lebih Terstruktur.</h2>
                <p class="text-blue-50/80 text-sm leading-relaxed">
                    Kelola materi, tugas, dan diskusi kelas dalam satu platform yang terintegrasi dengan Ruangguru.
                </p>
            </div>

            <div class="absolute top-[-20%] right-[-20%] w-64 h-64 rounded-full bg-white/10"></div>
            <div class="absolute bottom-[-10%] left-[-10%] w-48 h-48 rounded-full bg-black/5"></div>

            <div class="relative z-10">
                <p class="text-xs font-medium opacity-70">© 2026 RuangKelas by RuangGuru</p>
            </div>
        </div>

        <!-- KANAN: Form Content -->
        <div class="w-full md:w-1/2 p-8 md:p-10 lg:p-14 bg-white">
            
            <!-- TOGGLE LOGIN/DAFTAR -->
            <div class="flex bg-gray-100 p-1 rounded-2xl mb-8 w-full">
                <button id="tab-login" onclick="switchTab('login')" class="flex-1 py-3 text-sm font-bold rounded-xl transition-all bg-white text-primary shadow-sm">
                    Masuk
                </button>
                <button id="tab-register" onclick="switchTab('register')" class="flex-1 py-3 text-sm font-bold rounded-xl transition-all text-gray-500">
                    Daftar
                </button>
            </div>

            <!-- LOGIN FORM -->
            <div id="form-login" class="space-y-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Selamat Datang 👋</h3>
                    <p class="text-gray-500 text-sm mt-1">Silakan masuk ke akun Anda.</p>
                </div>

                <form class="space-y-5" method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="relative input-group">
                        <input type="email" name="email" placeholder=" " class="w-full border-b-2 border-gray-200 py-3 outline-none focus:border-primary transition-all text-sm bg-transparent" required>
                        <label class="absolute left-0 top-3 text-gray-400 text-sm transition-all pointer-events-none">Email atau Nomor HP</label>
                    </div>
                     @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    
                    <div class="relative input-group">
                        <input id="pass-login" type="password" name="password" placeholder=" " class="w-full border-b-2 border-gray-200 py-3 pr-10 outline-none focus:border-primary transition-all text-sm bg-transparent" required>
                        <label class="absolute left-0 top-3 text-gray-400 text-sm transition-all pointer-events-none">Kata Sandi</label>
                        <button type="button" onclick="togglePassword('pass-login', 'eye-login')" class="absolute right-0 top-3 text-gray-400 hover:text-primary transition-colors">
                            <i id="eye-login" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end">
                        <a href="#" class="text-xs font-bold text-primary hover:underline">Lupa Kata Sandi?</a>
                    </div>
                    <button type="submit" class="w-full bg-primary text-white py-4 rounded-2xl font-bold text-sm shadow-lg shadow-blue-100 hover:bg-blue-600 transition-all transform active:scale-95">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="relative py-2">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
                    <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-2 text-gray-400 font-medium">Atau masuk dengan</span></div>
                </div>

                <button class="w-full border border-gray-200 py-3 rounded-2xl flex items-center justify-center gap-3 hover:bg-gray-50 transition-all">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-5" alt="Google">
                    <span class="text-sm font-bold text-gray-700">Google</span>
                </button>
            </div>

            <!-- REGISTER FORM -->
            <div id="form-register" class="hidden space-y-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Buat Akun Baru ✨</h3>
                    <p class="text-gray-500 text-sm mt-1">Bergabunglah dengan ribuan siswa lainnya.</p>
                </div>

                <form class="space-y-5" method="POST" action="{{ route('register.submit') }}">
                    @csrf
                    <div class="relative input-group">
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="" class="w-full border-b-2 border-gray-200 py-3 outline-none focus:border-primary transition-all text-sm bg-transparent" required>
                        <label class="absolute left-0 top-3 text-gray-400 text-sm transition-all pointer-events-none">Nama Lengkap</label>
                    </div>
                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    <div class="relative input-group">
                        <input type="email" name="email"  value="{{ old('email') }}"  placeholder=""  class="w-full border-b-2 border-gray-200 py-3 outline-none focus:border-primary transition-all text-sm bg-transparent" required>
                        <label class="absolute left-0 top-3 text-gray-400 text-sm transition-all pointer-events-none">Alamat Email</label>
                    </div>
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    <!-- Password Field -->
                    <div class="relative input-group">
                        <input id="pass-reg" type="password" name="password" placeholder="" value="{{ old('password') }}" class="w-full border-b-2 border-gray-200 py-3 pr-10 outline-none focus:border-primary transition-all text-sm bg-transparent" required>
                        <label class="absolute left-0 top-3 text-gray-400 text-sm transition-all pointer-events-none">Buat Kata Sandi</label>
                        <button type="button" onclick="togglePassword('pass-reg', 'eye-reg')" class="absolute right-0 top-3 text-gray-400 hover:text-primary transition-colors">
                            <i id="eye-reg" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    <!-- Confirm Password Field -->
                    <div class="relative input-group">
                        <input id="pass-confirm" type="password" name="password_confirmation" placeholder=" " class="w-full border-b-2 border-gray-200 py-3 pr-10 outline-none focus:border-primary transition-all text-sm bg-transparent" required>
                        <label class="absolute left-0 top-3 text-gray-400 text-sm transition-all pointer-events-none">Konfirmasi Kata Sandi</label>
                        <button type="button" onclick="togglePassword('pass-confirm', 'eye-confirm')" class="absolute right-0 top-3 text-gray-400 hover:text-primary transition-colors">
                            <i id="eye-confirm" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-[10px] text-gray-400 leading-relaxed">
                        Dengan mendaftar, Anda menyetujui <span class="text-primary font-bold cursor-pointer">Syarat & Ketentuan</span> serta <span class="text-primary font-bold cursor-pointer">Kebijakan Privasi</span> kami.
                    </p>
                    <button type="submit" class="w-full bg-primary text-white py-4 rounded-2xl font-bold text-sm shadow-lg shadow-blue-100 hover:bg-blue-600 transition-all transform active:scale-95">
                        Daftar Akun
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        // Fungsi Switch Tab Login/Daftar
        function switchTab(type) {
            const loginForm = document.getElementById('form-login');
            const registerForm = document.getElementById('form-register');
            const loginTab = document.getElementById('tab-login');
            const registerTab = document.getElementById('tab-register');

            if (type === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
                loginTab.classList.add('bg-white', 'text-primary', 'shadow-sm');
                loginTab.classList.remove('text-gray-500');
                registerTab.classList.remove('bg-white', 'text-primary', 'shadow-sm');
                registerTab.classList.add('text-gray-500');
            } else {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                registerTab.classList.add('bg-white', 'text-primary', 'shadow-sm');
                registerTab.classList.remove('text-gray-500');
                loginTab.classList.remove('bg-white', 'text-primary', 'shadow-sm');
                loginTab.classList.add('text-gray-500');
            }
        }

        // Fungsi Toggle Lihat Password
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>