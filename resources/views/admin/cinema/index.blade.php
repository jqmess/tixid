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

        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">tambah data</a>
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-success">Data Sampah</a>
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-light">Export Data</a>
        </div>
            <table class="table table-respontive table-bordered" id="cinemasTable">
                 <thead> 
                <tr>
                    <th>#</th>
                    <th>Nama Bioskop</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                    </thead>
                </tr>
                {{--karna all() banyak data maka akan berbntuk array munculnya gnaka foreach--}}
                {{--cinemas dari compach--}}
                
            </table>
    </div>
@endsection
@push('script')
<script>
    $(function () {
        $('#cinemasTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.cinemas.datatables') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name', orderable: true, searchable: false },
                { data: 'location', name: 'location', orderable: true, searchable: true },
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false }
            ],
        }
        )
    }
)
</script>
@endpush
