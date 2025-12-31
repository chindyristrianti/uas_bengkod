<x-layouts.app title="Riwayat Kunjungan">
    @push('styles')
        <style>
            :root {
                --pink-main: #f48fb1;
                --pink-soft: #fde4ec;
                --pink-dark: #ec407a;
                --text-dark: #495057;
            }

            h1 {
                font-weight: 700;
                color: var(--pink-dark);
            }

            /* ===== Summary Cards ===== */
            .summary-box {
                border-radius: 22px;
                padding: 25px;
                color: white;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
                position: relative;
                overflow: hidden;
            }

            .summary-box .icon {
                position: absolute;
                right: 20px;
                top: 20px;
                font-size: 40px;
                opacity: 0.25;
            }

            .summary-total {
                background: linear-gradient(135deg, #f8bbd0, #f48fb1);
            }

            .summary-waiting {
                background: linear-gradient(135deg, #ffcc80, #ffb74d);
            }

            .summary-done {
                background: linear-gradient(135deg, #81c784, #66bb6a);
            }

            /* ===== Card ===== */
            .card {
                border-radius: 22px;
                border: none;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            }

            .card-header {
                border-radius: 22px 22px 0 0 !important;
                background: var(--pink-main);
                color: white;
                font-weight: 600;
            }

            /* ===== Table ===== */
            table thead th {
                background: #fff;
                border-bottom: 2px solid #f1f1f1;
            }

            .table tbody tr {
                transition: 0.2s ease;
            }

            .table tbody tr:hover {
                background: #fde4ec40;
            }

            .badge-pink {
                background: var(--pink-main);
                color: white;
            }

            .badge-soft-warning {
                background: #fff3cd;
                color: #856404;
            }

            .badge-soft-success {
                background: #d4edda;
                color: #155724;
            }

            /* Empty state */
            .empty-state {
                padding: 60px 0;
                color: #999;
            }
        </style>
    @endpush

    <div class="container-fluid px-4 mt-4">
        <h1 class="mb-4">
            <i class="fas fa-history mr-2"></i>Riwayat Kunjungan
        </h1>

        @php
            $menunggu = $daftars->filter(fn($d) => !$d->periksa)->count();
            $selesai = $daftars->filter(fn($d) => $d->periksa)->count();
        @endphp

        <!-- Summary -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="summary-box summary-total">
                    <h2>{{ $daftars->count() }}</h2>
                    <p class="mb-0">Total Kunjungan</p>
                    <div class="icon">
                        <i class="fas fa-list"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="summary-box summary-waiting">
                    <h2>{{ $menunggu }}</h2>
                    <p class="mb-0">Menunggu Periksa</p>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="summary-box summary-done">
                    <h2>{{ $selesai }}</h2>
                    <p class="mb-0">Sudah Diperiksa</p>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table mr-2"></i>Detail Riwayat
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>No. Antrian</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Jadwal</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftars as $i => $daftar)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <span class="badge badge-pink">
                                        {{ $daftar->no_antrian }}
                                    </span>
                                </td>
                                <td>
                                    <i class="fas fa-user-md text-muted mr-1"></i>
                                    {{ $daftar->jadwalPeriksa->dokter->nama ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        {{ $daftar->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <small>
                                        {{ $daftar->jadwalPeriksa->hari ?? '-' }}<br>
                                        {{ date('H:i', strtotime($daftar->jadwalPeriksa->jam_mulai ?? '00:00')) }} -
                                        {{ date('H:i', strtotime($daftar->jadwalPeriksa->jam_selesai ?? '00:00')) }}
                                    </small>
                                </td>
                                <td>{{ Str::limit($daftar->keluhan, 40) }}</td>
                                <td>
                                    @if ($daftar->periksa)
                                        <span class="badge badge-soft-success">
                                            <i class="fas fa-check"></i> Selesai
                                        </span>
                                    @else
                                        <span class="badge badge-soft-warning">
                                            <i class="fas fa-clock"></i> Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <small>
                                        {{ $daftar->created_at->format('d-m-Y') }}<br>
                                        {{ $daftar->created_at->format('H:i') }}
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center empty-state">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p class="mb-0">Belum ada riwayat kunjungan</p>
                                    <small>Silakan daftar poli untuk membuat antrian baru</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
