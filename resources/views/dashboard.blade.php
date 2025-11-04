@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan Data Sistem')

@section('styles')
<style>
    /* Dashboard Styles */
    .dashboard-grid {
        display: grid;
        gap: 25px;
    }

    /* Welcome Card with Gradient */
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 40px;
        color: white;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .welcome-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .welcome-card::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .welcome-text h2 {
        font-size: 32px;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .welcome-text p {
        font-size: 16px;
        opacity: 0.95;
        margin-bottom: 20px;
    }

    .welcome-badges {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .welcome-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .welcome-illustration {
        font-size: 120px;
        opacity: 0.9;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--card-color-1), var(--card-color-2));
    }

    .stat-card.purple {
        --card-color-1: #667eea;
        --card-color-2: #764ba2;
    }

    .stat-card.blue {
        --card-color-1: #4facfe;
        --card-color-2: #00f2fe;
    }

    .stat-card.green {
        --card-color-1: #43e97b;
        --card-color-2: #38f9d7;
    }

    .stat-card.orange {
        --card-color-1: #fa709a;
        --card-color-2: #fee140;
    }

    .stat-card.red {
        --card-color-1: #ff6b6b;
        --card-color-2: #ee5a6f;
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        background: linear-gradient(135deg, var(--card-color-1), var(--card-color-2));
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    .stat-trend {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    .stat-value {
        font-size: 36px;
        font-weight: 800;
        color: #2c3e50;
        margin-bottom: 5px;
        background: linear-gradient(135deg, var(--card-color-1), var(--card-color-2));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-label {
        font-size: 13px;
        color: #7f8c8d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Content Grid */
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }

    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Modern Card */
    .modern-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .modern-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f3f5;
    }

    .card-title {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    /* Schedule Table */
    .schedule-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .schedule-table thead th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 12px 15px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        color: #5a6c7d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .schedule-table thead th:first-child {
        border-radius: 10px 0 0 10px;
    }

    .schedule-table thead th:last-child {
        border-radius: 0 10px 10px 0;
    }

    .schedule-table tbody tr {
        background: white;
        transition: all 0.3s ease;
    }

    .schedule-table tbody tr:hover {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        transform: scale(1.02);
    }

    .schedule-table tbody td {
        padding: 18px 15px;
        border: none;
        font-size: 13px;
    }

    .time-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .course-title {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 4px;
        font-size: 14px;
    }

    .course-code {
        font-size: 11px;
        color: #7f8c8d;
        font-weight: 600;
    }

    /* Chart Card */
    .chart-card {
        background: linear-gradient(135deg, #f8f9fa 0%, white 100%);
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .chart-container {
        height: 250px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        gap: 8px;
        padding: 20px 10px;
        background: white;
        border-radius: 12px;
    }

    .chart-bar {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        max-width: 60px;
    }

    .bar {
        width: 100%;
        background: linear-gradient(to top, #667eea, #764ba2);
        border-radius: 8px 8px 0 0;
        transition: all 0.3s ease;
        position: relative;
        box-shadow: 0 -4px 15px rgba(102, 126, 234, 0.3);
    }

    .bar:hover {
        background: linear-gradient(to top, #764ba2, #667eea);
        transform: scaleY(1.05);
    }

    .bar-value {
        position: absolute;
        top: -30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 13px;
        font-weight: 800;
        color: #667eea;
        background: white;
        padding: 4px 10px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .bar-label {
        font-size: 11px;
        color: #5a6c7d;
        font-weight: 700;
        text-transform: uppercase;
    }

    /* Quick Stats */
    .quick-stats-grid {
        display: grid;
        gap: 15px;
    }

    .quick-stat-item {
        background: linear-gradient(135deg, white 0%, #f8f9fa 100%);
        padding: 20px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-left: 4px solid;
        transition: all 0.3s ease;
    }

    .quick-stat-item:nth-child(1) { border-left-color: #667eea; }
    .quick-stat-item:nth-child(2) { border-left-color: #43e97b; }
    .quick-stat-item:nth-child(3) { border-left-color: #fa709a; }

    .quick-stat-item:hover {
        transform: translateX(8px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .quick-stat-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .quick-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .quick-stat-item:nth-child(2) .quick-stat-icon {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .quick-stat-item:nth-child(3) .quick-stat-icon {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    .quick-stat-label {
        font-size: 13px;
        color: #7f8c8d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .quick-stat-value {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Action Buttons */
    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 25px;
    }

    .action-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        border: none;
        cursor: pointer;
    }

    .action-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .action-btn.secondary {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        color: #2c3e50;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .action-btn.secondary:hover {
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #7f8c8d;
    }

    .empty-state-icon {
        font-size: 80px;
        margin-bottom: 20px;
        opacity: 0.5;
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .empty-state h3 {
        font-size: 20px;
        color: #5a6c7d;
        margin-bottom: 10px;
    }

    .empty-state p {
        font-size: 14px;
        color: #95a5a6;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .welcome-card {
            padding: 30px 20px;
        }

        .welcome-text h2 {
            font-size: 24px;
        }

        .welcome-illustration {
            font-size: 80px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stat-value {
            font-size: 28px;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-grid">

    <!-- Welcome Card -->
    <div class="welcome-card">
        <div class="welcome-content">
            <div class="welcome-text">
                <h2>👋 Selamat Datang, {{ $user->name }}!</h2>
                <p>{{ now()->locale('id')->translatedFormat('l, d F Y | H:i') }} WIB</p>
                <div class="welcome-badges">
                    <span class="welcome-badge">
                        <span>👤</span>
                        <span>{{ ucfirst($user->role) }}</span>
                    </span>
                    <span class="welcome-badge">
                        <span>📚</span>
                        <span>Semester Ganjil 2024/2025</span>
                    </span>
                </div>
            </div>
            <div class="welcome-illustration">
                🎓
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card purple">
            <div class="stat-header">
                <div class="stat-icon">📅</div>
                <span class="stat-trend">↑ 12%</span>
            </div>
            <div class="stat-value">{{ $totalJadwal }}</div>
            <div class="stat-label">Total Jadwal</div>
        </div>

        <div class="stat-card blue">
            <div class="stat-header">
                <div class="stat-icon">👨‍🏫</div>
                <span class="stat-trend">↑ 8%</span>
            </div>
            <div class="stat-value">{{ $totalDosen }}</div>
            <div class="stat-label">Total Dosen</div>
        </div>

        <div class="stat-card green">
            <div class="stat-header">
                <div class="stat-icon">🏢</div>
                <span class="stat-trend">→ 0%</span>
            </div>
            <div class="stat-value">{{ $totalRuang }}</div>
            <div class="stat-label">Total Ruangan</div>
        </div>

        <div class="stat-card orange">
            <div class="stat-header">
                <div class="stat-icon">📚</div>
                <span class="stat-trend">↑ 15%</span>
            </div>
            <div class="stat-value">{{ $totalMK }}</div>
            <div class="stat-label">Mata Kuliah</div>
        </div>

        @if($user->isAdmin())
        <div class="stat-card red">
            <div class="stat-header">
                <div class="stat-icon">👥</div>
                <span class="stat-trend">↑ 5%</span>
            </div>
            <div class="stat-value">{{ $totalUser }}</div>
            <div class="stat-label">Total User</div>
        </div>
        @endif
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Schedule Today -->
        <div class="modern-card">
            <div class="card-header">
                <div class="card-title">
                    <span>📆</span>
                    <span>Jadwal Hari Ini ({{ $hariIndonesia }})</span>
                </div>
                <span class="card-badge">{{ $jadwalHariIni->count() }} Kelas</span>
            </div>

            @if($jadwalHariIni->count() > 0)
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th style="width: 120px;">Waktu</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th style="width: 100px;">Ruang</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwalHariIni as $jadwal)
                    <tr>
                        <td>
                            <span class="time-badge">
                                <span>🕐</span>
                                <span>{{ date('H:i', strtotime($jadwal->shift->jam_mulai)) }}</span>
                            </span>
                        </td>
                        <td>
                            <div class="course-title">{{ $jadwal->mataKuliah->nama_mk }}</div>
                            <div class="course-code">{{ $jadwal->mataKuliah->kode_mk }} • Kelas {{ $jadwal->kelas }}</div>
                        </td>
                        <td>{{ $jadwal->dosen->nama_dosen }}</td>
                        <td><strong style="color: #667eea;">{{ $jadwal->ruang->kode_ruang }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h3>Tidak Ada Jadwal</h3>
                <p>Tidak ada jadwal perkuliahan hari ini</p>
            </div>
            @endif
        </div>

        <!-- Right Sidebar -->
        <div>
            <!-- Chart -->
            <div class="chart-card">
                <div class="card-header" style="border: none; padding-bottom: 20px;">
                    <div class="card-title">
                        <span>📊</span>
                        <span>Distribusi Jadwal</span>
                    </div>
                </div>

                <div class="chart-container">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                        @php
                            $total = $statistikHari[$hari] ?? 0;
                            $maxTotal = max($statistikHari->toArray() ?: [1]);
                            $height = $total > 0 && $maxTotal > 0 ? ($total / $maxTotal * 200) : 10;
                        @endphp
                        <div class="chart-bar">
                            <div class="bar" style="height: {{ $height }}px;">
                                @if($total > 0)
                                <span class="bar-value">{{ $total }}</span>
                                @endif
                            </div>
                            <div class="bar-label">{{ substr($hari, 0, 3) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="modern-card" style="margin-top: 25px;">
                <div class="card-header" style="border: none; padding-bottom: 20px;">
                    <div class="card-title">
                        <span>⚡</span>
                        <span>Statistik Cepat</span>
                    </div>
                </div>

                <div class="quick-stats-grid">
                    <div class="quick-stat-item">
                        <div class="quick-stat-info">
                            <div class="quick-stat-icon">🏆</div>
                            <div>
                                <div class="quick-stat-label">Dosen Teraktif</div>
                            </div>
                        </div>
                        <div class="quick-stat-value">{{ $dosenTerbanyak->first()->total ?? 0 }}</div>
                    </div>

                    <div class="quick-stat-item">
                        <div class="quick-stat-info">
                            <div class="quick-stat-icon">🏢</div>
                            <div>
                                <div class="quick-stat-label">Ruang Terpakai</div>
                            </div>
                        </div>
                        <div class="quick-stat-value">{{ $ruangTerbanyak->first()->total ?? 0 }}</div>
                    </div>

                    <div class="quick-stat-item">
                        <div class="quick-stat-info">
                            <div class="quick-stat-icon">📅</div>
                            <div>
                                <div class="quick-stat-label">Minggu Ini</div>
                            </div>
                        </div>
                        <div class="quick-stat-value">{{ $jadwalTerdekat->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="modern-card">
        <div class="card-header" style="border: none; padding-bottom: 20px;">
            <div class="card-title">
                <span>🚀</span>
                <span>Aksi Cepat</span>
            </div>
        </div>

        <div class="action-grid">
            <a href="{{ route('jadwal.index') }}" class="action-btn">
                <span>📅</span>
                <span>Lihat Semua Jadwal</span>
            </a>

            @if($user->isAdmin())
            <a href="{{ route('jadwal.create') }}" class="action-btn">
                <span>➕</span>
                <span>Tambah Jadwal Baru</span>
            </a>
            @endif

            <button class="action-btn secondary" onclick="window.print()">
                <span>🖨️</span>
                <span>Cetak Dashboard</span>
            </button>

            <a href="#" class="action-btn secondary">
                <span>📊</span>
                <span>Laporan Lengkap</span>
            </a>
        </div>
    </div>

</div>
@endsection
