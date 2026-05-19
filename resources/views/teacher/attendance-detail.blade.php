<x-layout-dashboard :kelas="$kelas">

    @php
        $students = [
            [
                'name' => 'Alex Johnson',
                'time' => '07:12',
                'status' => 'Hadir',
                'note' => '-',
            ],
            [
                'name' => 'Budi Santoso',
                'time' => null,
                'status' => 'Izin',
                'note' => 'Surat dokter terlampir',
            ],
            [
                'name' => 'Maria Garcia',
                'time' => '07:15',
                'status' => 'Hadir',
                'note' => '-',
            ],
            [
                'name' => 'Siti Aminah',
                'time' => '07:20',
                'status' => 'Hadir',
                'note' => '-',
            ],
            [
                'name' => 'Rico Verhoeven',
                'time' => null,
                'status' => 'Alfa',
                'note' => '-',
            ],
        ];

        $total = count($students);
        $hadir = collect($students)->where('status', 'Hadir')->count();
        $izin = collect($students)->where('status', 'Izin')->count();
        $alfa = collect($students)->where('status', 'Alfa')->count();
    @endphp

    <div class="p-6 md:p-8">

       <!-- Header -->
<div class="flex flex-col gap-5 mb-8">

    <!-- Top -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <!-- Left -->
        <div class="flex items-start gap-3">

            <a href="{{ url()->previous() }}"
                class="min-w-[42px] h-[42px] rounded-xl bg-gray-100 hover:bg-gray-200 transition-all flex items-center justify-center">

                <i class="fa-solid fa-arrow-left text-gray-600"></i>

            </a>

            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 leading-tight">
                    Detail Kehadiran
                </h1>

                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Pertemuan 1 • Pengenalan Laravel
                </p>
            </div>

        </div>

        <!-- Button -->
        <button
            class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-2xl font-semibold text-sm transition-all shadow-lg shadow-blue-100 flex items-center justify-center gap-2">

            <i class="fa-solid fa-download"></i>
            Rekap

        </button>

    </div>

    <!-- Info Card -->
    <div
        class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 w-full sm:w-fit">

        <div
            class="min-w-[42px] h-[42px] rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">

            <i class="fa-solid fa-calendar-days"></i>

        </div>

        <div>
            <p class="text-xs text-gray-400">
                Tanggal
            </p>

            <p class="text-sm font-bold text-gray-700">
                19 Mei 2026
            </p>
        </div>

    </div>

</div>

<!-- Statistik -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">

    <div class="bg-white border border-gray-100 rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-sm">
        <p class="text-[10px] sm:text-xs uppercase tracking-widest text-gray-400 font-bold mb-2">
            Total
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">
            {{ $total }}
        </h2>
    </div>

    <div class="bg-green-50 border border-green-100 rounded-2xl sm:rounded-3xl p-4 sm:p-5">
        <p class="text-[10px] sm:text-xs uppercase tracking-widest text-green-500 font-bold mb-2">
            Hadir
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-green-600">
            {{ $hadir }}
        </h2>
    </div>

    <div class="bg-blue-50 border border-blue-100 rounded-2xl sm:rounded-3xl p-4 sm:p-5">
        <p class="text-[10px] sm:text-xs uppercase tracking-widest text-blue-500 font-bold mb-2">
            Izin
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-blue-600">
            {{ $izin }}
        </h2>
    </div>

    <div class="bg-red-50 border border-red-100 rounded-2xl sm:rounded-3xl p-4 sm:p-5">
        <p class="text-[10px] sm:text-xs uppercase tracking-widest text-red-500 font-bold mb-2">
            Alfa
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-red-600">
            {{ $alfa }}
        </h2>
    </div>

</div>

<!-- Table -->
<div class="bg-white border border-gray-100 rounded-2xl sm:rounded-3xl overflow-hidden shadow-sm">

    <!-- Header Table -->
    <div
        class="px-4 sm:px-6 py-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">

        <div>
            <h2 class="text-base sm:text-lg font-bold text-gray-800">
                Daftar Kehadiran Siswa
            </h2>

            <p class="text-xs sm:text-sm text-gray-400 mt-1">
                Detail presensi siswa pada pertemuan ini.
            </p>
        </div>

        <!-- Search -->
        <div class="relative w-full lg:w-72">

            <input type="text"
                placeholder="Cari siswa..."
                class="w-full pl-11 pr-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none text-sm">

            <i
                class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>

        </div>

    </div>

    <!-- Mobile Card -->
    <div class="block lg:hidden divide-y divide-gray-100">

        @foreach ($students as $student)

            <div class="p-4">

                <div class="flex items-start gap-3">

                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ $student['name'] }}"
                        class="w-12 h-12 rounded-2xl bg-blue-50 border border-blue-100">

                    <div class="flex-1 min-w-0">

                        <div class="flex items-start justify-between gap-2">

                            <div>
                                <h3 class="font-bold text-gray-800 text-sm">
                                    {{ $student['name'] }}
                                </h3>

                                <p class="text-xs text-gray-400 mt-1">
                                    Jam Masuk:
                                    {{ $student['time'] ?? '-' }}
                                </p>
                            </div>

                            @if ($student['status'] == 'Hadir')
                                <span
                                    class="px-3 py-1 rounded-xl bg-green-100 text-green-700 text-[10px] font-bold">
                                    Hadir
                                </span>
                            @elseif ($student['status'] == 'Izin')
                                <span
                                    class="px-3 py-1 rounded-xl bg-blue-100 text-blue-700 text-[10px] font-bold">
                                    Izin
                                </span>
                            @else
                                <span
                                    class="px-3 py-1 rounded-xl bg-red-100 text-red-700 text-[10px] font-bold">
                                    Alfa
                                </span>
                            @endif

                        </div>

                        <div class="mt-3">

                            <p class="text-[11px] text-gray-400 uppercase tracking-wider mb-1">
                                Keterangan
                            </p>

                            <p class="text-sm text-gray-600 italic">
                                {{ $student['note'] }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    <!-- Desktop Table -->
    <div class="hidden lg:block overflow-x-auto">

        <table class="w-full">

            <thead>
                <tr
                    class="bg-gray-50 text-left text-xs uppercase tracking-widest text-gray-400 border-b border-gray-100">

                    <th class="px-6 py-4">
                        Nama Siswa
                    </th>

                    <th class="px-6 py-4">
                        Jam Masuk
                    </th>

                    <th class="px-6 py-4">
                        Keterangan
                    </th>

                    <th class="px-6 py-4 text-center">
                        Status
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-50">

                @foreach ($students as $student)

                    <tr class="hover:bg-gray-50/70 transition-all">

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-4">

                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ $student['name'] }}"
                                    class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100">

                                <div>
                                    <h3 class="font-bold text-gray-800">
                                        {{ $student['name'] }}
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Siswa Aktif
                                    </p>
                                </div>

                            </div>

                        </td>

                        <td class="px-6 py-5">
                            <span
                                class="px-3 py-1.5 rounded-xl bg-gray-100 text-gray-700 text-sm font-semibold">

                                {{ $student['time'] ?? '-' }}

                            </span>
                        </td>

                        <td class="px-6 py-5 text-sm text-gray-500 italic">
                            {{ $student['note'] }}
                        </td>

                        <td class="px-6 py-5">

                            <div class="flex justify-center">

                                @if ($student['status'] == 'Hadir')
                                    <span
                                        class="px-4 py-2 rounded-2xl bg-green-100 text-green-700 text-xs font-bold">
                                        Hadir
                                    </span>
                                @elseif ($student['status'] == 'Izin')
                                    <span
                                        class="px-4 py-2 rounded-2xl bg-blue-100 text-blue-700 text-xs font-bold">
                                        Izin
                                    </span>
                                @else
                                    <span
                                        class="px-4 py-2 rounded-2xl bg-red-100 text-red-700 text-xs font-bold">
                                        Alfa
                                    </span>
                                @endif

                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>
    </div>

</x-layout-dashboard>