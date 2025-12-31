<x-layouts.app title="Dashboard Admin - Poliklinik">

@push('styles')
<style>
    /* GLOBAL */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 8px 22px rgba(0,0,0,.08);
    }

    .content-header h1 {
        font-weight: 700;
        color: #6f42c1;
    }

    /* WELCOME */
    .admin-welcome {
        background: linear-gradient(135deg,#c77dff,#9d4edd);
        color: #fff;
        border-radius: 22px;
        margin-bottom: 30px;
    }

    /* STAT CARD */
    .stat-card {
        padding: 20px;
        position: relative;
        overflow: hidden;
        transition: .3s;
    }

    .stat-card:hover {
        transform: translateY(-6px);
    }

    .stat-card i {
        position: absolute;
        right: 20px;
        bottom: 15px;
        font-size: 55px;
        opacity: .15;
    }

    .stat-card h2 {
        font-weight: 800;
        margin-bottom: 5px;
    }

    /* COLORS */
    .bg-rose   { background: linear-gradient(135deg,#ffafcc,#ffc8dd); }
    .bg-mint   { background: linear-gradient(135deg,#b7e4c7,#95d5b2); }
    .bg-amber  { background: linear-gradient(135deg,#ffd166,#ffe29a); }
    .bg-lilac  { background: linear-gradient(135deg,#d0bfff,#e5dbff); }

    /* LIST */
    .list-group-item {
        border: none;
        padding: 12px 0;
    }

    .badge-pill {
        padding: 8px 14px;
        font-size: 13px;
    }
</style>
@endpush

<!-- HEADER -->
<div class="content-header">
    <div class="container-fluid">
        <h1>
            <i class="fas fa-chart-pie mr-2"></i>Dashboard Admin
        </h1>
    </div>
</div>

<!-- CONTENT -->
<section class="content">
<div class="container-fluid">

    <!-- WELCOME -->
    <div class="row">
        <div class="col-12">
            <div class="card admin-welcome">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3>Halo, {{ Auth::user()->nama }} 👋</h3>
                            <p class="mb-0">
                                Anda masuk sebagai <strong>Administrator</strong>.  
                                Pantau dan kelola seluruh aktivitas poliklinik dari sini.
                            </p>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-user-shield fa-5x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STAT -->
    <div class="row">
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-rose">
                <h2>{{ \App\Models\User::where('role','pasien')->count() }}</h2>
                <span>Total Pasien</span>
                <i class="fas fa-users"></i>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card stat-card bg-mint">
                <h2>{{ \App\Models\User::where('role','dokter')->count() }}</h2>
                <span>Total Dokter</span>
                <i class="fas fa-user-md"></i>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card stat-card bg-amber">
                <h2>{{ \App\Models\Poli::count() }}</h2>
                <span>Total Poli</span>
                <i class="fas fa-hospital"></i>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card stat-card bg-lilac">
                <h2>{{ \App\Models\Obat::count() }}</h2>
                <span>Total Obat</span>
                <i class="fas fa-pills"></i>
            </div>
        </div>
    </div>

    <!-- DATA & ACTIVITY -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <strong><i class="fas fa-database mr-2"></i>Ringkasan Data</strong>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between">
                            Data Dokter
                            <span class="badge badge-success badge-pill">
                                {{ \App\Models\User::where('role','dokter')->count() }}
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            Data Poli
                            <span class="badge badge-warning badge-pill">
                                {{ \App\Models\Poli::count() }}
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            Data Pasien
                            <span class="badge badge-info badge-pill">
                                {{ \App\Models\User::where('role','pasien')->count() }}
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            Data Obat
                            <span class="badge badge-danger badge-pill">
                                {{ \App\Models\Obat::count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <strong><i class="fas fa-calendar-day mr-2"></i>Aktivitas Hari Ini</strong>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between">
                            Pasien Baru
                            <span class="badge badge-primary badge-pill">
                                {{ \App\Models\User::where('role','pasien')->whereDate('created_at', today())->count() }}
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            Pemeriksaan
                            <span class="badge badge-success badge-pill">
                                {{ \App\Models\Periksa::whereDate('created_at', today())->count() }}
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            Antrian Aktif
                            <span class="badge badge-info badge-pill">
                                {{ \App\Models\DaftarPoli::whereDate('created_at', today())->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
</section>
</x-layouts.app>
