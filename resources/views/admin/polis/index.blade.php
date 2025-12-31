<x-layouts.app title="Data Poli">

@push('styles')
<style>
    /* Tombol Tambah Poli Pink */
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

            <h1 class="mb-4">Data Poli</h1>

            <!-- TOMBOL TAMBAH POLI PINK -->
            <a href="{{ route('admin.poli.create') }}" class="btn btn-pink mb-3">
                <i class="fas fa-plus"></i> Tambah Poli
            </a>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama Poli</th>
                            <th>Keterangan</th>
                            <th style="width: 150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($polis as $index => $poli)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $poli->nama_poli }}</td>
                                <td>{{ $poli->keterangan }}</td>
                                <td>
                                    <a href="{{ route('admin.poli.edit', $poli) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <button class="btn btn-sm btn-danger"
                                        onclick="confirmDelete('{{ route('admin.poli.destroy', $poli) }}', 'Poli {{ $poli->nama_poli }}')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada Poli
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
