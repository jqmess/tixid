@extends('templates.app')

@section('content')
<div class="container mt-5">
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('failed'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('failed') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar User</h3>
        
        <a href="{{ route('admin.users.trash') }}" class="btn btn-success">DataSampah</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah User</a>
    </div>
    <table class="table table-bordered table-striped" id="userTable">
    <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>
    {{-- @foreach ($users as $key => $item)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->role }}</td>
            <td class="d-flex">
                <a href="{{ route('admin.users.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                <form action="{{ route('admin.users.delete', $item->id) }}" method="POST" class="ms-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach --}}
</table>
</div>
@endsection
@push('script')
    <script>
    $(function () {
        $('#userTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.users.datatables') }}",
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
