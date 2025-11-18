@extends('templates.app')

@section('content')
<div class="container mt-5">
    {{-- Alert --}}
    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    {{-- Tombol aksi --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Data</a>
        <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary">Export (.xlsx)</a>
    </div>

    {{-- Tabel data --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle text-center" id="promosTable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Promo</th>
                        <th>Potongan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($promos as $key => $promo)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $promo->promo_code }}</td>
                            <td>
                                @if ($promo->type === 'rupiah')
                                    Rp. {{ number_format($promo->discount, 0, ',', '.') }}
                                @else
                                    {{ $promo->discount }}%
                                @endif
                            </td>
                            <td>
                                @if ($promo->actived)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="d-flex justify-content-center gap-2">
                                <a href="{{ route('staff.promos.edit', $promo->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('staff.promos.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(function() {
        // Aktifkan DataTables hanya untuk tampilan front-end staff
        $('#promosTable').DataTable({
            responsive: true,
            autoWidth: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari promo...",
                lengthMenu: "_MENU_ data per halaman",
                paginate: { previous: "‹", next: "›" },
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                zeroRecords: "Tidak ada data ditemukan"
            },
            dom:
                "<'row mb-3'<'col-sm-6 d-flex align-items-center'l><'col-sm-6 d-flex justify-content-end'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row mt-3'<'col-sm-5'i><'col-sm-7 d-flex justify-content-end'p>>"
        });
    });
</script>
@endpush
