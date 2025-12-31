<x-layouts.app title="Data Obat">

@push('styles')
<style>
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

    /* WARNA BARIS STOK */
    .stok-habis {
        background-color: #ffe5e5;
    }

    .stok-menipis {
        background-color: #fff3cd;
    }
</style>
@endpush

<div class="container-fluid px-4 mt-4">
    <div class="row">
        <div class="col-lg-12">

            <h1 class="mb-4">Data Obat</h1>

            <a href="{{ route('admin.obat.create') }}" class="btn btn-pink mb-3">
                <i class="fas fa-plus"></i> Tambah Obat
            </a>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Obat</th>
                            <th>Kemasan</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obats as $obat)

                            @php
                                $rowClass = '';
                                if ($obat->stok == 0) {
                                    $rowClass = 'stok-habis';
                                } elseif ($obat->stok <= 10) {
                                    $rowClass = 'stok-menipis';
                                }
                            @endphp

                            <tr class="{{ $rowClass }}">
                                <td>{{ $obat->nama_obat }}</td>
                                <td>{{ $obat->kemasan }}</td>
                                <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                                <td>{{ $obat->stok }}</td>
                                <td>
                                    @if ($obat->stok == 0)
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle"></i> Habis
                                        </span>
                                    @elseif ($obat->stok <= 10)
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-exclamation-triangle"></i> Menipis
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle"></i> Aman
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.obat.edit', $obat->id) }}"
                                        class="btn btn-sm btn-warning mb-1">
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
                                <td colspan="6" class="text-center">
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
