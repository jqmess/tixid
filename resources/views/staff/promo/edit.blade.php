@extends('templates.app')

            @section('content')
                <form class="w-75 d-block mx-auto my-5" method="post" action="{{ Route('staff.promos.update', $promo->id) }}">
                    @csrf
                    @method('PUT')
                    @if (Session::get('failed'))
                        <div class="alert alert-danger w-100">{{ Session::get('failed') }}</div>
                    @endif
                    {{-- csrf : token sebagai kunci agar data form bisa diakses sever/controller --}}
                    <!-- Email input -->
                    @error('kode_promo')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="text" id="form3Example3" class="form-control @error('kode_promo') is-invalid @enderror"
                            name="kode_promo" value="{{ $promo->promo_code }}" />
                        <label class="form-label" for="form3Example3">Kode Promo</label>
                    </div>
                    <!-- Email input -->
                    @error('jumlah')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="text" id="form3Example3" class="form-control @error('jumlah') is-invalid @enderror"
                            name="jumlah" value="{{ $promo->discount }}" />
                        <label class="form-label" for="form3Example3">jumlah Promo</label>
                    </div>



                    <!-- Email input -->
                    @error('type')
                        <small class="text_danger">
                            {{ $message }}
                        </small>
                    @enderror
                    <div data-mdb-input-init class="form-outline mb-4">
                        <label for="type">Tipe Promo</label>
                        <select class="form-select" name="type" aria-label="Default select example">
                            <option @if ($promo->type == 'percent') selected @endif value="percent">%</option>
                            <option @if ($promo->type == 'rupiah') selected @endif value="rupiah">Rupiah</option>
                        </select>
                    </div>

                    <!-- Submit button -->
                    <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Edit</button>
                </form>
            @endsection