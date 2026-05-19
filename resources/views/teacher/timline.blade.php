<x-layout-dashboard :kelas="$kelas" >
    <!-- MAIN CONTENT AREA -->
    <div class="px-4 md:px-8 pb-8 mt-4 mb-4">
        
        <!-- Welcome Banner (Responsive Padding & Layout) -->
        <div class="bg-secondary rounded-3xl p-6 md:p-8 flex flex-col md:flex-row justify-between items-center relative overflow-hidden mb-8 gap-4">
            <div class="z-10 text-center md:text-left">
                <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">Welcome back, Diane!</h3>
                <p class="text-gray-600 text-sm">You have completed <span class="font-bold text-primary">60%</span> of your goal this week!</p>
            </div>
            <div class="md:absolute md:right-10 md:bottom-0 w-24 h-24 md:w-40 md:h-40 bg-blue-200 rounded-full md:rounded-t-full opacity-50 flex items-center justify-center">
                <i class="fa-solid fa-book-reader text-3xl md:text-5xl text-primary"></i>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Column - Takes 7/12 width on desktop -->
            <div class="lg:col-span-7 space-y-8">
                <!-- Analisis Nilai (Grade Analysis) -->
                <div class="bg-white rounded-3xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h4 class="font-bold text-gray-800">Analisis Nilai</h4>
                            <p class="text-[10px] text-gray-400">Rata-rata performa siswa minggu ini</p>
                        </div>
                        <select class="text-xs bg-gray-50 border-none outline-none font-bold text-gray-500 rounded-lg px-2 py-1">
                            <option>Tugas 1</option>
                            <option>Tugas 2</option>
                            <option>Ujian Tengah Semester</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="bg-blue-50/50 p-4 rounded-2xl text-center">
                            <p class="text-[10px] font-bold text-primary uppercase mb-1">Tertinggi</p>
                            <p class="text-xl font-bold text-gray-800">98</p>
                        </div>
                        <div class="bg-green-50/50 p-4 rounded-2xl text-center">
                            <p class="text-[10px] font-bold text-success uppercase mb-1">Rata-rata</p>
                            <p class="text-xl font-bold text-gray-800">84</p>
                        </div>
                        <div class="bg-red-50/50 p-4 rounded-2xl text-center">
                            <p class="text-[10px] font-bold text-danger uppercase mb-1">Terendah</p>
                            <p class="text-xl font-bold text-gray-800">65</p>
                        </div>
                    </div>
                    <!-- Mini Chart Placeholder for Grades -->
                    <div class="h-32 flex items-end gap-2 px-2">
                        <?php 
                        $grades = [40, 65, 80, 75, 90, 85, 95, 88, 70, 60, 85, 98];
                        foreach($grades as $g): 
                        ?>
                            <div class="flex-1 bg-primary/10 rounded-t-md hover:bg-primary/30 transition-all cursor-pointer relative group" style="height: <?php echo $g; ?>%">
                                <div class="absolute bottom-full mb-1 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-[8px] px-1 rounded opacity-0 group-hover:opacity-100 transition-opacity"><?php echo $g; ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex justify-between mt-2 text-[8px] font-bold text-gray-300 uppercase px-1">
                        <span>Siswa 1</span>
                        <span>Siswa 12</span>
                    </div>
                </div>

                <!-- Daftar Hadir (Attendance List) -->
                <div class="bg-white rounded-3xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-bold text-gray-800">Daftar Hadir Hari Ini</h4>
                        <button class="text-xs text-primary font-bold hover:underline">Lihat Semua</button>
                    </div>
                    <div class="space-y-4">
                        <?php 
                        $attendance = [
                            ['name' => 'Alex Johnson', 'time' => '07:15', 'status' => 'Hadir'],
                            ['name' => 'Maria Garcia', 'time' => '07:20', 'status' => 'Hadir'],
                            ['name' => 'Budi Santoso', 'time' => '-', 'status' => 'Izin'],
                            ['name' => 'Siti Aminah', 'time' => '07:25', 'status' => 'Hadir'],
                        ];
                        foreach($attendance as $a):
                        ?>
                        <div class="flex items-center justify-between p-3 rounded-2xl border border-gray-50 hover:bg-gray-50 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-primary font-bold text-[10px]">
                                    <?php echo substr($a['name'], 0, 1); ?>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-800"><?php echo $a['name']; ?></p>
                                    <p class="text-[10px] text-gray-400"><?php echo $a['status'] === 'Hadir' ? 'Masuk pukul ' . $a['time'] : 'Keterangan: ' . $a['status']; ?></p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold <?php echo $a['status'] === 'Hadir' ? 'text-success bg-success/10' : 'text-warning bg-warning/10'; ?> px-2 py-1 rounded-lg">
                                <?php echo $a['status']; ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column - Takes 5/12 width on desktop -->
            <div class="lg:col-span-5 space-y-8">
                <!-- Learning Activity Card -->
                <div class="bg-white rounded-3xl p-6 shadow-sm">
                    <h4 class="font-bold text-gray-800 mb-6 text-sm">Learning Activity</h4>
                    <div class="h-40 flex items-end justify-between gap-1">
                        <!-- Example Bars (Responsive Width) -->
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full max-w-[12px] bg-primary/20 rounded-t-full h-24 relative overflow-hidden">
                                <div class="absolute bottom-0 w-full bg-primary h-3/5"></div>
                            </div>
                            <span class="text-[10px] text-gray-400 uppercase">M</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full max-w-[12px] bg-primary/20 rounded-t-full h-24 relative overflow-hidden">
                                <div class="absolute bottom-0 w-full bg-primary h-5/6"></div>
                            </div>
                            <span class="text-[10px] text-gray-400 uppercase">T</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full max-w-[12px] bg-primary/20 rounded-t-full h-24 relative overflow-hidden">
                                <div class="absolute bottom-0 w-full bg-primary h-2/5"></div>
                            </div>
                            <span class="text-[10px] text-gray-400 uppercase">W</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full max-w-[12px] bg-primary/20 rounded-t-full h-24 relative overflow-hidden">
                                <div class="absolute bottom-0 w-full bg-primary h-4/5"></div>
                            </div>
                            <span class="text-[10px] text-gray-400 uppercase">T</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full max-w-[12px] bg-primary/20 rounded-t-full h-24 relative overflow-hidden">
                                <div class="absolute bottom-0 w-full bg-primary h-full"></div>
                            </div>
                            <span class="text-[10px] text-gray-400 uppercase">F</span>
                        </div>
                    </div>
                </div>

                <!-- Attendance -->
                <div class="bg-white rounded-3xl p-6 shadow-sm">
                    <h4 class="font-bold text-gray-800 mb-6 text-sm">Study Group</h4>
                    <div class="flex flex-wrap justify-center gap-4">
                        <img src="https://i.pravatar.cc/150?u=1" class="w-10 h-10 rounded-full ring-2 ring-blue-50">
                        <img src="https://i.pravatar.cc/150?u=2" class="w-10 h-10 rounded-full ring-2 ring-red-50">
                        <img src="https://i.pravatar.cc/150?u=3" class="w-10 h-10 rounded-full ring-2 ring-green-50">
                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-400">+12</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-layout-dashboard  >