@props(['kelas'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#00AEEF', // RuangGuru Blue
                        secondary: '#E6F7FF',
                        danger: '#FF4D4F',
                        info: '#1890FF',
                        warning: '#FAAD14',
                        success: '#52C41A',
                        dark: '#1F1F1F'
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d9d9d9; border-radius: 10px; }
        
        @media (max-width: 1024px) {
            .sidebar-closed { transform: translateX(-100%); }
            .sidebar-open { transform: translateX(0); }
        }

        /* RuangKelas smooth card style */
        .rk-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #F0F0F0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }
        .rk-card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body class="bg-[#F4F7FE] text-gray-700 font-sans h-screen flex overflow-hidden">

   <x-dashboard-sidebar :kelas="$kelas" />

    <!-- RIGHT SIDE: HEADER + CONTENT -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        <x-header></x-header>
        <!-- MAIN SCROLLABLE CONTENT -->
        <div class="flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar">
            {{ $slot }}
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar && sidebar.classList.contains('sidebar-closed')) {
                sidebar.classList.remove('sidebar-closed');
                sidebar.classList.add('sidebar-open');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.add('opacity-100'), 10);
            } else if (sidebar) {
                sidebar.classList.add('sidebar-closed');
                sidebar.classList.remove('sidebar-open');
                overlay.classList.remove('opacity-100');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }
    </script>
</body>
</html>
