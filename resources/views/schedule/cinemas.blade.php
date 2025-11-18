@extends('templates.app')

@section('content')
<div class="container my-5">
    @foreach ($cinemas as $cinema)
    <a href="{{ route('cinemas.schedules', $cinema->id) }}" class="card mb-5">
        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-star text-secondary me-2"></i>
                    <h5 class="mb-0">{{ $cinema['name'] }}</h5>
                </div>
                <div>
                    <i class="fa-solid fa-arrow-right text-secondary"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection