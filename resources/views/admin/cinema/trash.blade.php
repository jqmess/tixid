@extends('templates.app')
@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.cinemas.index')}}" class="btn btn-primary">Kembali</a>
    </div>

    @if (Session::get('success'))
        <div class="alert alert-success mt-3">{{ Session::get('success') }}</div>
    @endif

    <h5 class="mt-3">Data Sampah: bioskop</h5>
   @if ($cinemas->isEmpty())
        <div class="alert alert-info">
            Tidak ada data bioskop yang dihapus.
        </div>
    @else
        <table class="table table-bordered">
            <thead class="table">
                <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cinemas as $key => $item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->location }}</td>
                     <td class="d-flex gap-1">
<form action="{{ route('admin.cinemas.restore', $item->id) }}" method="POST" class="d-inline">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-success btn-sm">Restore</button>
</form>


                        <form action="{{ route('admin.cinemas.delete_permanent', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection