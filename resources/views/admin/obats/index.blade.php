<x-layouts.app title="Data Obat">

@push('styles')
<style>
    /* Tombol Tambah Obat Pink */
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

            <h1 class="mb-4">Data Obat</h1>

            <!-- TOMBOL TAMBAH OBAT PINK -->
            <a href="{{ route('admin.obat.create') }}" class="btn btn-pink mb-3">
                <i class="fas fa-plus"></i> Tambah Obat
            </a>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Obat</th>
                            <th>Kemasan</th>
                            <th>Harga</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obats as $obat)
                            <tr>
                                <td>{{ $obat->nama_obat }}</td>
                                <td>{{ $obat->kemasan }}</td>
                                <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('admin.obat.edit', $obat->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <button type="button" class="btn btn-sm btn-danger"
                                        onclick="confirmDelete('{{ route('admin.obat.destroy', $obat->id) }}', 'Obat {{ $obat->nama_obat }}')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada data obat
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
