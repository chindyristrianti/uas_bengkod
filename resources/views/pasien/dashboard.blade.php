<x-layouts.app title="Pasien Dashboard - Poliklinik">
    @push('styles')
        <style>
            :root {
                --pink-main: #f48fb1;
                --pink-soft: #fde4ec;
                --pink-dark: #ec407a;
                --white: #ffffff;
                --gray-text: #6c757d;
            }

            /* ===== Header ===== */
            .content-header h1 {
                font-weight: 700;
                color: var(--pink-dark);
            }

            /* ===== Welcome Card ===== */
            .welcome-card {
                background: linear-gradient(135deg, #fde4ec, #f8bbd0);
                border-radius: 22px;
                border: none;
                box-shadow: 0 10px 30px rgba(244, 143, 177, 0.25);
            }

            .welcome-card h3 {
                color: var(--pink-dark);
                font-weight: 700;
            }

            .patient-info {
                background: rgba(255, 255, 255, 0.8);
                border-radius: 16px;
                padding: 16px;
                margin-top: 15px;
            }

            .patient-info small {
                color: var(--gray-text);
            }

            /* ===== Stat Cards ===== */
            .small-box {
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            }

            .small-box h3 {
                font-weight: 700;
            }

            .bg-pink {
                background: linear-gradient(135deg, #f48fb1, #f06292) !important;
                color: white;
            }

            .bg-soft-pink {
                background: linear-gradient(135deg, #fde4ec, #f8bbd0) !important;
                color: #ad1457;
            }

            /* ===== Card Umum ===== */
            .card {
                border-radius: 20px;
                border: none;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            }

            .card-header {
                border-radius: 20px 20px 0 0 !important;
                border-bottom: none;
                font-weight: 600;
            }

            .card-header.pink {
                background: var(--pink-main);
                color: white;
            }

            /* ===== Jadwal Card ===== */
            .schedule-card {
                border-left: 6px solid var(--pink-main);
                border-radius: 16px;
            }

            .badge-pink {
                background: var(--pink-main);
                color: white;
            }

            /* ===== Hover ===== */
            .small-box:hover,
            .schedule-card:hover {
                transform: translateY(-4px);
                transition: 0.3s ease;
            }
        </style>
    @endpush

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h1><i class="fas fa-heart mr-2"></i>Dashboard Pasien</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Welcome -->
            <div class="card welcome-card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3>Selamat Datang, {{ Auth::user()->nama }} 💕</h3>
                            <p class="text-muted">
                                Kelola jadwal pemeriksaan dan riwayat kesehatan Anda dengan nyaman.
                            </p>

                            <div class="patient-info">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <small>No. Rekam Medis</small>
                                        <div class="font-weight-bold">
                                            {{ Auth::user()->no_rm ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <small>No. KTP</small>
                                        <div class="font-weight-bold">
                                            {{ Auth::user()->no_ktp ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <small>No. HP</small>
                                        <div class="font-weight-bold">
                                            {{ Auth::user()->no_hp ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-user-circle fa-6x text-white opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="small-box bg-soft-pink">
                        <div class="inner">
                            <h3>{{ \App\Models\DaftarPoli::where('id_pasien', Auth::id())->count() }}</h3>
                            <p>Total Kunjungan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <a href="{{ route('pasien.riwayat') }}" class="small-box-footer text-dark">
                            Lihat Riwayat <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="small-box bg-pink">
                        <div class="inner">
                            <h3>
                                {{ \App\Models\DaftarPoli::where('id_pasien', Auth::id())->whereDoesntHave('periksa')->count() }}
                            </h3>
                            <p>Menunggu Periksa</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <a href="{{ route('pasien.daftar-poli') }}" class="small-box-footer text-white">
                            Daftar Poli <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Jadwal -->
            <div class="card mb-4">
                <div class="card-header pink">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Jadwal Dokter Hari Ini – {{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                </div>
                <div class="card-body">
                    @php
                        $jadwalHariIni = \App\Models\JadwalPeriksa::with(['dokter.poli'])
                            ->where('hari', now()->locale('id')->dayName)
                            ->where('aktif', 'Y')
                            ->get();
                    @endphp

                    @forelse ($jadwalHariIni as $jadwal)
                        <div class="card schedule-card mb-3">
                            <div class="card-body">
                                <h5 class="mb-1">{{ $jadwal->dokter->nama }}</h5>
                                <span class="badge badge-pink mb-2">
                                    {{ $jadwal->dokter->poli->nama_poli }}
                                </span>
                                <div class="text-muted">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ date('H:i', strtotime($jadwal->jam_mulai)) }} -
                                    {{ date('H:i', strtotime($jadwal->jam_selesai)) }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-light text-center">
                            💗 Tidak ada jadwal dokter hari ini
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
</x-layouts.app>
