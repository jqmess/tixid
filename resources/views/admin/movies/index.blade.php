@extends('templates.app')

@section('content')
<div class="container my-5">
    @if (Session::get('success'))
        <div class="alert alert-success">
            {{ Session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between mb-3 align-items-center flex-wrap gap-3">
        <h5 class="mt-2 mb-0">Data Film</h5>
        <div class="btn-group">
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
            <a href="{{ route('admin.movies.export') }}" class="btn btn-light">Export Data</a>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-light">Data Sampah</a>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle" id="movieTable" style="width: 100%;">
                <thead class="table-light text-center">
                    <tr>
                        <th>#</th>
                        <th>Poster</th>
                        <th>Judul Film</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Modal Detail --}}
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-sm rounded-4">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(function () {
        $('#movieTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.movies.datatables') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'imgposter', name: 'imgposter', orderable: true, searchable: false },
                { data: 'title', name: 'title', orderable: true, searchable: true },
                { data: 'activedBadge', name: 'activedBadge', orderable: true, searchable: false },
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false }
            ],
            responsive: true,
            autoWidth: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari film...",
                lengthMenu: "_MENU_ data per halaman",
                paginate: {
                    previous: "‹",
                    next: "›"
                },
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                zeroRecords: "Tidak ada data ditemukan",
                processing: "Memuat data..."
            },
            dom:
                "<'row mb-3'<'col-sm-6 d-flex align-items-center'l><'col-sm-6 d-flex justify-content-end'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row mt-3'<'col-sm-5'i><'col-sm-7 d-flex justify-content-end'p>>"
        });
    });

    function showModal(item) {
        let image = `{{ asset('storage/${item.poster}') }}`;
        let content = `
            <img src="${image}" width="120" class="d-block mx-auto my-3 rounded shadow-sm">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Judul:</strong> ${item.title}</li>
                <li class="list-group-item"><strong>Durasi:</strong> ${item.duration}</li>
                <li class="list-group-item"><strong>Genre:</strong> ${item.genre}</li>
                <li class="list-group-item"><strong>Sutradara:</strong> ${item.director}</li>
                <li class="list-group-item"><strong>Usia Minimal:</strong> +${item.age_rating}</li>
                <li class="list-group-item"><strong>Sinopsis:</strong> ${item.description}</li>
            </ul>
        `;

        document.querySelector("#modalDetailBody").innerHTML = content;
        new bootstrap.Modal(document.querySelector("#modalDetail")).show();
    }
</script>
@endpush
