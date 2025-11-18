@extends('templates.app')

@section('content')
    <div class="container carde my-5">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                    type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Tiket Aktif</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
                    type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Tiket Non
                    aktif</button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                tabindex="0">
                <h5 class="my-4">Data Tiket aktif, {{ Auth::user()->name }}</h5>
                <div classs="d-flex flex-weap">
                    @foreach ($ticketActive as $ticket)
                        <div class="w-25 me-4 p-4"style="border:1px solid #eaeaea; border-radius: 5px;">
                            <div>
                                <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                            </div>
                            <div>
                                <h5 class="m-0">STUDIO</h5>
                            </div>
                            <hr>
                            <div class="ticket-body text-start">
                                <p class="ticket-title mb-1">{{ $ticket['schedule']['movie']['title'] }}</p>
                                <div class="ticket-detail">
                                    <small>Tanggal
                                        :
                                        {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booket_at'])->format(format: 'd F,Y') }}</small>
                                    <small>Waktu
                                        : {{ \Carbon\Carbon::parse($ticket['hour'])->format(format: 'H:i') }}</small>
                                    <small>Kursi : </small>{{ implode(', ', $ticket['rows_of_seats']) }}
                                    <br>
                                    @php
                                        $price = $ticket['total_perice'] + $ticket['service_fee'];
                                    @endphp
                                    <small>Harga bayar : </small>Rp.
                                    {{ number_format($ticket['schedule']['price'], 0, ',', '.') }}
                                </div>
                                <a href="{{ route('tickets.export.pdf', $ticket['id']) }}"
                                    class="btn btn-secondary">Unduh</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                <h5 class="my-4">Data Tiket Non-aktif, {{ Auth::user()->name }}</h5>
                <div class="ticket-body text-start">
                    <p class="ticket-title mb-1">{{ $ticket['schedule']['movie']['title'] }}</p>
                    <div class="ticket-detail">
                        <small>Tanggal
                            : </small> <b
                            class="text-danger">{{ \Carbon\Carbon::parse($ticket['ticketPayment']['booket_at'])->format(format: 'd F,Y') }}</b>
                        <br>
                        <small>Waktu
                            : {{ \Carbon\Carbon::parse($ticket['hour'])->format(format: 'H:i') }}</small>
                        <br>
                        <small>Kursi : </small>{{ implode(', ', $ticket['rows_of_seats']) }}
                        <br>
                        @php
                            $price = $ticket['total_perice'] + $ticket['service_fee'];
                        @endphp
                        <small>Harga bayar : </small>Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
