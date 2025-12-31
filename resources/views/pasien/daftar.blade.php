<x-layouts.app title="Daftar Poli">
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

            /* ===== Card ===== */
            .card {
                border-radius: 22px;
                border: none;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            }

            .card-header {
                border-radius: 22px 22px 0 0 !important;
                font-weight: 600;
            }

            .card-header.pink {
                background: linear-gradient(135deg, #f8bbd0, #f48fb1);
                color: white;
            }

            .card-header.warning {
                background: linear-gradient(135deg, #ffd54f, #ffb300);
                color: white;
            }

            .card-header.info {
                background: linear-gradient(135deg, #4dd0e1, #26c6da);
                color: white;
            }

            /* ===== Form ===== */
            .form-control,
            select,
            textarea {
                border-radius: 14px;
            }

            .form-control:focus {
                border-color: var(--pink-main);
                box-shadow: 0 0 0 0.15rem rgba(244, 143, 177, 0.35);
            }

            /* ===== Button ===== */
            .btn-pink {
                background: linear-gradient(135deg, #f48fb1, #ec407a);
                border: none;
                color: white;
                border-radius: 14px;
                padding: 10px;
                font-weight: 600;
            }

            .btn-pink:hover {
                opacity: 0.9;
                color: white;
            }

            /* ===== Badge ===== */
            .badge-pink {
                background: var(--pink-main);
                color: white;
            }

            /* Empty state */
            .empty-state {
                padding: 40px 0;
                color: #999;
            }
        </style>
    @endpush

    <div class="container-fluid px-4 mt-4">
        <h1 class="mb-4">
            <i class="fas fa-hospital-user mr-2"></i>Daftar Poli
        </h1>

        <div class="row">
            <!-- FORM -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header pink">
                        <i class="fas fa-edit mr-2"></i>Form Pendaftaran Poli
                    </div>
                    <div class="card-body">
                        <form action="{{ route('pasien.daftar-poli.submit') }}" method="POST" id="formDaftarPoli">
                            @csrf
                            <input type="hidden" name="id_pasien" value="{{ $pasien->id }}">

                            <div class="mb-3">
                                <label class="form-label">Nomor Rekam Medis</label>
                                <input type="text" class="form-control" value="{{ $pasien->no_rm }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Pasien</label>
                                <input type="text" class="form-control" value="{{ $pasien->nama }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilih Poli</label>
                                <select name="id_poli" id="selectPoli" class="form-control">
                                    <option value="">-- Pilih Poli --</option>
                                    @foreach ($polis as $poli)
                                        <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Total poli: {{ count($polis) }}</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilih Jadwal Periksa <span class="text-danger">*</span></label>
                                <select name="id_jadwal" id="selectJadwal"
                                    class="form-control @error('id_jadwal') is-invalid @enderror" required>
                                    <option value="">-- Pilih Jadwal --</option>
                                    @foreach ($jadwals as $jadwal)
                                        <option value="{{ $jadwal->id }}"
                                            data-id-poli="{{ $jadwal->dokter->poli->id ?? '' }}">
                                            {{ $jadwal->dokter->poli->nama_poli ?? '-' }} -
                                            {{ $jadwal->hari }},
                                            {{ date('H:i', strtotime($jadwal->jam_mulai)) }} -
                                            {{ date('H:i', strtotime($jadwal->jam_selesai)) }} -
                                            Dr. {{ $jadwal->dokter->nama ?? '-' }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Total jadwal aktif: {{ count($jadwals) }}</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Keluhan <span class="text-danger">*</span></label>
                                <textarea name="keluhan" id="keluhan" rows="4"
                                    class="form-control @error('keluhan') is-invalid @enderror"
                                    placeholder="Jelaskan keluhan Anda..." required>{{ old('keluhan') }}</textarea>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-pink">
                                    <i class="fas fa-plus-circle"></i> Daftar Poli
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- INFO -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header warning">
                        <i class="fas fa-clock mr-2"></i>Antrian Sedang Menunggu
                    </div>
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="mb-1">Tidak ada antrian yang sedang menunggu</p>
                        <small class="text-muted">Silakan daftar poli untuk membuat antrian baru</small>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header info">
                        <i class="fas fa-info-circle mr-2"></i>Petunjuk & Informasi
                    </div>
                    <div class="card-body">
                        <h6 class="text-primary">
                            <i class="fas fa-clipboard-list"></i> Langkah Pendaftaran
                        </h6>
                        <ol>
                            <li>Pilih <strong>Poli</strong></li>
                            <li>Pilih <strong>Jadwal Dokter</strong></li>
                            <li>Isi <strong>Keluhan</strong> (min. 10 karakter)</li>
                            <li>Klik <strong>Daftar Poli</strong></li>
                        </ol>

                        <hr>

                        <h6 class="text-success">
                            <i class="fas fa-lightbulb"></i> Tips
                        </h6>
                        <ul class="mb-0 small">
                            <li>Nomor antrian dibuat otomatis</li>
                            <li>Datang 15 menit sebelum jadwal</li>
                            <li>Bawa kartu identitas & nomor RM</li>
                            <li>Cek status di menu Riwayat Poli</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
