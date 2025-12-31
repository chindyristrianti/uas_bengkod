<x-layouts.app title="Daftar Poli">
    @push('styles')
        <style>
            :root {
                --pink-main: #f48fb1;
                --pink-soft: #fde4ec;
                --pink-dark: #ec407a;
            }

            h1 {
                font-weight: 700;
                color: var(--pink-dark);
            }

            .card {
                border-radius: 22px;
                border: none;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            }

            .card-header {
                border-radius: 22px 22px 0 0 !important;
                font-weight: 600;
                background: linear-gradient(135deg, #f8bbd0, #f48fb1);
                color: white;
            }

            .form-control,
            select,
            textarea {
                border-radius: 14px;
            }

            .form-control:focus {
                border-color: var(--pink-main);
                box-shadow: 0 0 0 0.15rem rgba(244, 143, 177, 0.35);
            }

            .btn-pink {
                background: linear-gradient(135deg, #f48fb1, #ec407a);
                border: none;
                color: white;
                border-radius: 14px;
                padding: 12px;
                font-weight: 600;
            }

            .btn-pink:hover {
                opacity: 0.9;
                color: white;
            }
        </style>
    @endpush

    <div class="container mt-5">
        <h1 class="mb-4 text-center">
            <i class="fas fa-hospital-user me-2"></i>Daftar Poli
        </h1>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-edit me-2"></i>Form Pendaftaran Poli
                    </div>

                    <div class="card-body px-4 py-4">
                        <form action="{{ route('pasien.daftar-poli.submit') }}" method="POST">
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
                                <select name="id_poli" class="form-control">
                                    <option value="">-- Pilih Poli --</option>
                                    @foreach ($polis as $poli)
                                        <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Total poli: {{ count($polis) }}</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Pilih Jadwal Periksa <span class="text-danger">*</span>
                                </label>
                                <select name="id_jadwal" class="form-control" required>
                                    <option value="">-- Pilih Jadwal --</option>
                                    @foreach ($jadwals as $jadwal)
                                        <option value="{{ $jadwal->id }}">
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
                                <label class="form-label">
                                    Keluhan <span class="text-danger">*</span>
                                </label>
                                <textarea name="keluhan" rows="4" class="form-control"
                                    placeholder="Jelaskan keluhan Anda..." required></textarea>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-pink">
                                    <i class="fas fa-plus-circle me-1"></i> Daftar Poli
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
