<x-layouts.app title="Data Pasien">

@push('styles')
<style>
    /* Tombol Tambah Pasien Pink */
    .btn-pink {
        background: linear-gradient(135deg, #ff7eb3, #ff758c);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(255, 118, 160, 0.4);
        transition: all .3s ease;
    }

    .btn-pink:hover {
        background: linear-gradient(135deg, #ff5f9e, #ff4d6d);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(255, 118, 160, 0.6);
    }
</style>
@endpush

<div class="container-fluid px-4 mt-4">
    <div class="row">
        <div class="col-lg-12">

            <h1 class="mb-4">Data Pasien</h1>

            <!-- TOMBOL TAMBAH PASIEN PINK -->
            <a href="{{ route('admin.pasien.create') }}" class="btn btn-pink mb-3">
                <i class="fas fa-plus"></i> Tambah Pasien
            </a>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Email</th>
                            <th>No. KTP</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pasiens as $pasien)
                            <tr>
                                <td>{{ $pasien->no_rm ?? '-' }}</td>
                                <td>{{ $pasien->nama }}</td>
                                <td>{{ $pasien->email }}</td>
                                <td>{{ $pasien->no_ktp }}</td>
                                <td>{{ $pasien->no_hp }}</td>
                                <td>{{ Str::limit($pasien->alamat, 50) }}</td>
                                <td>
                                    <a href="{{ route('admin.pasien.edit', $pasien->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <button type="button" class="btn btn-sm btn-danger"
                                        onclick="confirmDelete('{{ route('admin.pasien.destroy', $pasien->id) }}', 'Pasien {{ $pasien->nama }}')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data pasien
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</x-layouts.app>
