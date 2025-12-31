<x-layouts.app title="Dokter Dashboard - Poliklinik">
    @push('styles')
        <style>
            :root {
                --pink-main: #ff5fa2;
                --pink-dark: #ec407a;
                --pink-soft: #ffe4ef;
            }

            .content-header h1 {
                color: var(--pink-dark);
                font-weight: 700;
            }

            .breadcrumb {
                background: transparent;
            }

            /* Welcome */
            .welcome-card {
                background: linear-gradient(135deg, #ff7eb3, #ff5fa2);
                color: white;
                border-radius: 18px;
                border: none;
                margin-bottom: 30px;
                box-shadow: 0 10px 25px rgba(255, 95, 162, 0.35);
            }

            /* Statistik */
            .small-box {
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            }

            .small-box .icon {
                opacity: 0.3;
                transition: transform 0.3s ease;
            }

            .small-box:hover .icon {
                transform: scale(1.15);
            }

            .small-box-footer {
                background: rgba(0, 0, 0, 0.1);
            }
        </style>
    @endpush

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h1>
                        <i class="fas fa-user-md me-2"></i>Dashboard Dokter
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Welcome -->
            <div class="row">
                <div class="col-12">
                    <div class="card welcome-card">
                        <div class="card-body py-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h3 class="mb-2">
                                        Selamat Datang, Dr. {{ Auth::user()->nama }} 👋
                                    </h3>
                                    <p class="mb-0">
                                        Anda login sebagai <strong>Dokter</strong>.
                                        Silakan kelola jadwal dan pemeriksaan pasien Anda.
                                    </p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <i class="fas fa-stethoscope fa-5x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik -->
            <div class="row">
                <div class="col-lg-4 col-12 mb-3">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ \App\Models\JadwalPeriksa::where('id_dokter', Auth::id())->count() }}</h3>
                            <p>Jadwal Periksa</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <a href="{{ route('dokter.jadwal-periksa.index') }}" class="small-box-footer">
                            Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-12 mb-3">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>
                                {{ \App\Models\DaftarPoli::whereHas('jadwalPeriksa', function ($q) {
                                    $q->where('id_dokter', Auth::id());
                                })->whereDate('created_at', today())->count() }}
                            </h3>
                            <p>Pasien Hari Ini</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <a href="{{ route('dokter.periksa-pasien.index') }}" class="small-box-footer">
                            Lihat Pasien <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-12 mb-3">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>
                                {{ \App\Models\Periksa::whereHas('daftarPoli.jadwalPeriksa', function ($q) {
                                    $q->where('id_dokter', Auth::id());
                                })->count() }}
                            </h3>
                            <p>Total Riwayat Pasien</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <a href="{{ route('dokter.riwayat-pasien.index') }}" class="small-box-footer">
                            Lihat Riwayat <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>
</x-layouts.app>
