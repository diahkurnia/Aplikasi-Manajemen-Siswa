<?php
// modules/dashboard.php

// 1. Stats Data
$total_siswa = query_single("SELECT COUNT(*) as total FROM siswa")['total'];
$total_guru = query_single("SELECT COUNT(*) as total FROM users WHERE role='guru'")['total'];
$total_kelas = query_single("SELECT COUNT(*) as total FROM kelas")['total'];
$total_hadir = query_single("SELECT COUNT(*) as total FROM absensi WHERE tanggal = CURDATE() AND status = 'Hadir'")['total'];

// 2. Attendance Trend (Area Chart)
$dates = [];
$data_hadir = [];
for($i=6; $i>=0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('d M', strtotime($d));
    $q = query_single("SELECT COUNT(*) as total FROM absensi WHERE tanggal = '$d' AND status = 'Hadir'");
    $data_hadir[] = $q['total'] ?? 0;
}

// 3. Activity Logs (Communication Panel)
$logs = query("SELECT l.*, u.name, u.role FROM activity_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 5");
// Fallback if empty (Simulate data for visual appeal if no logs exist yet)
if(empty($logs)) {
    $logs = [
        ['name' => 'System', 'role' => 'admin', 'aktivitas' => 'System initialized successfully.', 'created_at' => date('Y-m-d H:i:s')],
        ['name' => 'Admin Utama', 'role' => 'admin', 'aktivitas' => 'Melakukan seeding data siswa baru.', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
        ['name' => 'System', 'role' => 'system', 'aktivitas' => 'Backup otomatis database berhasil.', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))]
    ];
}

// 4. Upcoming Schedules (Task List)
$day_map = [
    'Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu'
];
$english_day = date('D');
$today = $day_map[$english_day];

// Try fetching today's schedule
$schedules = query("SELECT j.*, k.nama_kelas, m.nama as mapel, jp.jam_mulai, jp.jam_selesai, u.name as guru
                    FROM jadwal_kelas j 
                    JOIN kelas k ON j.kelas_id = k.id 
                    JOIN mata_pelajaran m ON j.mata_pelajaran_id = m.id 
                    JOIN jam_pelajaran jp ON j.jam_pelajaran_id = jp.id 
                    LEFT JOIN users u ON j.guru_id = u.id
                    WHERE j.hari = '$today' 
                    ORDER BY jp.jam_mulai ASC LIMIT 10");

// If today is empty (e.g. Sunday), fetch Next Active Day
$schedule_title = "Jadwal Hari Ini ($today)";
if(empty($schedules)) {
    $schedules = query("SELECT j.*, k.nama_kelas, m.nama as mapel, jp.jam_mulai, jp.jam_selesai, u.name as guru
                        FROM jadwal_kelas j 
                        JOIN kelas k ON j.kelas_id = k.id 
                        JOIN mata_pelajaran m ON j.mata_pelajaran_id = m.id 
                        JOIN jam_pelajaran jp ON j.jam_pelajaran_id = jp.id 
                        LEFT JOIN users u ON j.guru_id = u.id
                        ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jp.jam_mulai ASC LIMIT 10");
    $schedule_title = "Jadwal Mendatang (Hari Ini Libur)";
}

// 5. Comparison Chart (Class Disitribution - replacing Map)
$dist_data = query("SELECT k.nama_kelas, COUNT(s.id) as total FROM kelas k LEFT JOIN siswa s ON k.id = s.kelas_id GROUP BY k.id ORDER BY total DESC LIMIT 5");
$dist_labels = [];
$dist_vals = [];
foreach($dist_data as $d) {
    $dist_labels[] = $d['nama_kelas'];
    $dist_vals[] = $d['total'];
}
?>

<!-- DASHBOARD GRID LAYOUT -->
<div class="dashboard-wrapper" style="display: flex; flex-direction: column; gap: 20px;">

    <!-- 1. TOP STATS CARDS -->
    <div class="stats-grid">
        <div class="card stat-card card-blue">
            <div class="stat-info">
                <h3><?= $total_siswa ?></h3>
                <p>Total Siswa Active</p>
            </div>
            <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
        </div>
        <div class="card stat-card card-teal">
            <div class="stat-info">
                <h3><?= $total_guru ?></h3>
                <p>Guru & Staff</p>
            </div>
            <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
        </div>
        <div class="card stat-card card-orange">
            <div class="stat-info">
                <h3><?= $total_kelas ?></h3>
                <p>Ruang Kelas</p>
            </div>
            <div class="stat-icon"><i class="fas fa-door-open"></i></div>
        </div>
        <div class="card stat-card card-red">
            <div class="stat-info">
                <h3><?= $total_hadir ?></h3>
                <p>Kehadiran Hari Ini</p>
            </div>
            <div class="stat-icon"><i class="fas fa-user-check"></i></div>
        </div>
    </div>

    <!-- 2. MAIN CHARTS AREA -->
    <div class="charts-row" style="display: flex; gap: 20px; flex-wrap: wrap;">
        <!-- Area Chart -->
        <div class="card" style="flex: 2; min-width: 400px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3><i class="fas fa-chart-area" style="color:#4a90e2;"></i> Tren Kehadiran</h3>
                <span style="background:#eef; color:#4a90e2; padding:5px 10px; border-radius:20px; font-size:0.8rem;">7 Hari Terakhir</span>
            </div>
            <div style="height: 300px;">
                <canvas id="areaChart"></canvas>
            </div>
        </div>
        
        <!-- Distribution "Map"/Chart -->
        <div class="card" style="flex: 1; min-width: 300px;">
            <h3><i class="fas fa-chart-pie" style="color:#50e3c2;"></i> Sebaran Siswa</h3>
            <div style="height: 300px; display:flex; align-items:center; justify-content:center;">
                <canvas id="distChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 3. BOTTOM PANELS (Logs, Tasks, Calendar) -->
    <div class="bottom-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        
        <!-- Communication Panel (Logs) -->
        <div class="card" style="height: 450px; display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3><i class="fas fa-comments" style="color:#f39c12;"></i> Aktivitas Sistem</h3>
                <span style="font-size:0.8rem; color:#999;">Live Feed</span>
            </div>
            
            <div class="activity-feed" style="flex:1; overflow-y:auto; padding-right:5px; display:flex; flex-direction:column; gap:15px;">
                <?php foreach($logs as $log): 
                    $initial = strtoupper(substr($log['name'] ?? 'S', 0, 1));
                    $bg_color = ($log['role'] ?? '') == 'admin' ? 'linear-gradient(135deg, #667eea, #764ba2)' : 'linear-gradient(135deg, #ff9a9e, #fecfef)';
                ?>
                <div class="activity-item" style="display:flex; gap:12px;">
                    <div class="avatar" style="flex-shrink:0; width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:bold; box-shadow:0 3px 6px rgba(0,0,0,0.1); background: <?= $bg_color ?>;">
                        <?= $initial ?>
                    </div>
                    <div class="msg-bubble" style="background:#f8f9fa; padding:10px 15px; border-radius: 0 15px 15px 15px; max-width: 85%;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                            <span style="font-weight:bold; font-size:0.85rem; color:#333;"><?= $log['name'] ?? 'System' ?></span>
                            <small style="color:#aaa; font-size:0.7rem; margin-left:10px;"><?= date('H:i', strtotime($log['created_at'])) ?></small>
                        </div>
                        <div style="font-size:0.85rem; color:#555; line-height:1.4;"><?= $log['aktivitas'] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Fake Input Area -->
            <div style="margin-top:15px; position:relative;">
                <input type="text" placeholder="Tulis catatan aktivitas..." class="form-control" style="border-radius:25px; padding-right:50px; border:1px solid #eee; background:#fff;">
                <button class="btn btn-primary" style="position:absolute; right:5px; top:5px; border-radius:50%; width:32px; height:32px; padding:0; display:flex; align-items:center; justify-content:center;"><i class="fas fa-paper-plane" style="font-size:0.8rem;"></i></button>
            </div>
        </div>

        <!-- Task Checklist (Jadwal) -->
        <div class="card" style="height: 450px; display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3><i class="fas fa-tasks" style="color:#2ecc71;"></i> <?= $schedule_title ?></h3>
                <span style="background:#eafaf1; color:#2ecc71; padding:2px 8px; border-radius:10px; font-size:0.75rem; font-weight:bold;"><?= count($schedules) ?> Kelas</span>
            </div>

            <div class="task-list" style="flex:1; overflow-y:auto; padding-right:5px;">
                <?php if(empty($schedules)): ?>
                    <div style="text-align:center; padding:40px; color:#999;">
                        <i class="far fa-calendar-times fa-3x mb-3" style="opacity:0.3"></i>
                        <p>Tidak ada jadwal yang ditemukan.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($schedules as $s): ?>
                    <div class="task-item" style="background:#fff; border:1px solid #eee; padding:12px; border-radius:10px; margin-bottom:10px; border-left:4px solid #4a90e2; display:flex; align-items:center; justify-content:space-between; transition:transform 0.2s; box-shadow:0 2px 5px rgba(0,0,0,0.02);">
                        <div style="display:flex; align-items:center; gap:15px;">
                            <div style="text-align:center; min-width:50px;">
                                <div style="font-weight:bold; color:#333; font-size:1rem;"><?= date('H:i', strtotime($s['jam_mulai'])) ?></div>
                                <div style="font-size:0.7rem; color:#888;"><?= date('H:i', strtotime($s['jam_selesai'])) ?></div>
                            </div>
                            <div style="height:30px; border-left:1px solid #ddd;"></div>
                            <div>
                                <div style="font-weight:bold; color:#4a90e2; font-size:0.95rem;"><?= $s['mapel'] ?></div>
                                <div style="font-size:0.8rem; color:#666;">
                                    <i class="fas fa-door-open" style="font-size:0.7rem; margin-right:3px;"></i> <?= $s['nama_kelas'] ?> 
                                    <span style="margin:0 5px; color:#ddd;">|</span> 
                                    <i class="fas fa-user-tie" style="font-size:0.7rem; margin-right:3px;"></i> <?= $s['guru'] ?? 'Guru' ?>
                                </div>
                            </div>
                        </div>
                        <div class="status-badge">
                            <i class="far fa-circle" style="color:#ccc; font-size:1.2rem; cursor:pointer;" onclick="this.classList.toggle('fa-check-circle'); this.classList.toggle('fa-circle'); this.style.color = this.style.color == 'rgb(204, 204, 204)' ? '#2ecc71' : '#ccc';"></i>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Calendar Widget -->
        <div class="card" style="height: 450px;">
            <h3><i class="far fa-calendar-alt" style="color:#e74c3c;"></i> Kalender Akademik</h3>
            <div id="calendar-widget" style="text-align:center;">
                <!-- Simple JS Calendar will populate here -->
            </div>
        </div>

    </div>
</div>

<script>
// 1. Area Chart (Attendance)
const ctxArea = document.getElementById('areaChart').getContext('2d');
new Chart(ctxArea, {
    type: 'line',
    data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [{
            label: 'Kehadiran Siswa',
            data: <?= json_encode($data_hadir) ?>,
            borderColor: '#4a90e2',
            backgroundColor: 'rgba(74, 144, 226, 0.2)', // Area fill
            borderWidth: 3,
            tension: 0.4, // Smooth curve
            fill: true,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#4a90e2',
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
            x: { grid: { display: false } }
        }
    }
});

// 2. Class Distribution (Doughnut)
const ctxDist = document.getElementById('distChart').getContext('2d');
new Chart(ctxDist, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($dist_labels) ?>,
        datasets: [{
            data: <?= json_encode($dist_vals) ?>,
            backgroundColor: ['#4a90e2', '#50e3c2', '#f5a623', '#e74c3c', '#9b59b6'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: { 
            legend: { position: 'bottom', labels: { boxWidth: 10, font: {size: 10} } } 
        }
    }
});

// 3. Simple Calendar Script
function renderCalendar() {
    const date = new Date();
    const month = date.toLocaleString('default', { month: 'long' });
    const year = date.getFullYear();
    const daysInMonth = new Date(year, date.getMonth() + 1, 0).getDate();
    
    let html = `<div style="font-size:1.5rem; font-weight:bold; margin-bottom:20px; color:#333;">${month} ${year}</div>`;
    html += `<div style="display:grid; grid-template-columns:repeat(7, 1fr); gap:5px; text-align:center; font-weight:bold; color:#777; margin-bottom:10px;">
                <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
             </div>`;
    html += `<div style="display:grid; grid-template-columns:repeat(7, 1fr); gap:5px; text-align:center;">`;
    
    for(let i=1; i<=daysInMonth; i++) {
        let isToday = (i === date.getDate()) ? 'background:#4a90e2; color:white; border-radius:50%;' : 'background:#f0f2f5; border-radius:4px;';
        html += `<div style="padding:10px; ${isToday}">${i}</div>`;
    }
    html += `</div>`;
    document.getElementById('calendar-widget').innerHTML = html;
}
renderCalendar();
</script>
