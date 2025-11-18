@extends('templates.app')

@section('content')
<div class="container my-3">
    <h5 class="mb-3">Seluruh Film Sedang Tayang</h5>

    <form action="" method="GET">
        <div class="row">
            <div class="col-8">
                <input type="text" class="form-control" placeholder="Cari judul film" name="search_movie">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-center flex-wrap gap-2 my-3">
        @forelse($movies as $item)
            <div class="card" style="width: 15rem; margin: 5px">
                <img src="{{ asset('storage/' . $item['poster']) }}"
                    class="card-img-top"
                    alt="{{ $item['title'] ?? 'Poster Film' }}"
                    style="object-fit: cover; height: 350px">
                <div class="card-body text-center">
                    <a href="{{ route('schedules.detail', $item['id']) }}" class="btn btn-warning fw-bold">
                        Beli Tiket
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center text-danger w-100">Tidak ada film ditemukan.</p>
        @endforelse
    </div>
</div>
@endsection 