@extends('templates.app')
@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto d-flex justify-content-center">
            <div style="width: 150px; height: 200px">
                <img src="{{asset('storage/' . $movie['poster'])}}"
                    alt="" class="w-100">
            </div>
            <div class="mx-5 mt-4">
                <h5>{{$movie['title']}}</h5>
                <table>
                    <tr>
                        <td><b class="text-secondary">Genre</b></td>
                        <td class="px-3"></td>
                        <td>{{$movie['genre']}}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Duration</b></td>
                        <td class="px-3"></td>
                        <td>{{$movie['duration']}}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Sutradara</b></td>
                        <td class="px-3"></td>
                        <td>{{$movie['director']}}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Rating Usia</b></td>
                        <td class="px-3"></td>
                        <td class="badge badge-success">{{$movie['age_rating']}}+</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="w-100 row mt-5">
            <div class="col-6 pe-5">
                <div class="d-flex flex-column justify-content-end align-items-end">
                    <div class="d-flex align-items-center">
                        <h3 class="text-warning me-2">9.2</h3>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <small>9.231 vote</small>
                </div>
            </div>
            <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7; ">
                <div class="d-flex align-items-center">
                    <div class="fas fa-heart text-danger me-2"></div>
                    <b>Masukan watchlist</b>
                </div>
                <small>12.000 Orang</small>
            </div>
            <div class="d-flex w-100 bg-light mt-3">
                <div class="dropup">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Bioskop
                    </button>
                    <ul class="dropdown-menu">
                        @foreach ($listCinema['schedules'] as $schedule )
                         <li><a href="?search-cinema={{$schedule['cinema']['id']}}" class="dropdown-item">{{$schedule['cinema']['name']}} </a></li>   
                        @endforeach
                        
                    </ul>
                </div>
                <div class="dropup">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        
                    </button>

                    @php
                    if (request()->get('sort-price')){
                        if (request ()->get('sort-price') == 'ASC'){
                            $typePrice = 'DESC';
                        }else{
                            $typePrice = 'ASC';
                        }
                        }else{
                            $typePrice ='ASC';
                        }
                     if (request()->get('sort-alfabet')){
                        if (request ()->get('sort-alfabet') == 'ASC'){
                            $typeAlfabet = 'DESC';
                        }else{
                            $typeAlfabet = 'ASC';
                        }
                        }else{
                            $typeAlfabet ='ASC';
                        }    
                    @endphp
                    <ul class="dropdown-menu">
                        <li><a href="?sort-price={{$typePrice}}" class="dropdown-item">Harga</a></li>
                        <li><a href="?sort-price={{$typeAlfabet}}" class="dropdown-item">Alfabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
                @foreach ($movie['schedules'] as $schedule )

                <div class="w-100 my-3">
                    <div class="d-flex"></div>
                    <i class="fa-solid fa-building"></i><b class="ms-2">{{$schedule['cinema']['name']}}</b>
                    <br>
                    <small class="ms-3">{{$schedule['cinema']['location']}}</small>
                    <div class="d-flex gap-3 ps-3 my-2">
                        @foreach ($schedule['hours'] as $index => $hours)
                        <div class="btn btn-outline-secondary"style="cursor:pointer" onclick="selectedHour('{{$schedule->id}}','{{$index}}', this)">{{$hours}}</div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <hr>
        </div>
        <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
            <a href="javascript:void(0)" id="btnTicket" style="color:#01193e;"><i class="fa-solid fa-ticket"></i> BELI TIKET</a>
        </div>
    @endsection
    @push('script')
       <script>
        let elementBefore = null;
        function selectedHour (scheduleId,houtId,el){
            if (elementBefore) {
            elementBefore.style.background = "";
            elementBefore.style.color = "";
            elementBefore.style.borderColor = "";
            }
            el.style.background = "#112646";
            el.style.color = "white";
            el.style.borderColor = "#112646";
            elementBefore = el;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTicket = document.querySelector("#btnTicket");

            wrapBtn.classList.remove('bg-light');
            wrapBtn.style.bacekground = "#112646";

            let url = "{{ Route('schedules.show_seats', ['scheduleId' =>':scheduleId','hourId' =>':hourId'])}}"
            .replace(':scheduleId',scheduleId)
            .replace(':hourId',houtId);
            btnTicket.href = url;
            btnTicket.style.color = 'white';
        }
       </script>
    @endpush