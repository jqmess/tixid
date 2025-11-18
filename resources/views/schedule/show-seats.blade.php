@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4">
        <div class="card-body">
            <b>{{ \Carbon\Carbon::now()->format('d M, Y') }} || {{ $hour }} </b>

            <div class="d-flex justify-content-center">
                <div class="row w-50">
                    <div class="col-4 d-flex align-items-center">
                        <div style="width: 20px; height: 20px; background:#112646"></div>
                        <p class="ms-2 mb-0">Kursi Kosong</p>
                    </div>
                    <div class="col-4 d-flex align-items-center">
                        <div style="width: 20px; height: 20px; background:#eaeaea"></div>
                        <p class="ms-2 mb-0">Kursi Terjual</p>
                    </div>
                    <div class="col-4 d-flex align-items-center">
                        <div style="width: 20px; height: 20px; background:#3e85ef"></div>
                        <p class="ms-2 mb-0">Kursi Dipilih</p>
                    </div>
                </div>
            </div>

            @php
                $row = range('A', 'H');
                $col = range(1, 18); // gunakan integer
            @endphp

            @foreach ($row as $baris)
                <div class="d-flex justify-content-center my-1">
                    @foreach ($col as $kursi)
                        @if ($kursi == 7)
                            <div style="width: 35px"></div>
                        @endif
                        @php
                            $seat = $baris . "-".$kursi;
                        @endphp
                        @if (in_array($seat, $seatsFormat))
                         <div style="background: #eaeaea; border-radius:10px; width: 45px; height:45px; cursor: pointer;"
                           class="p-2 mx-1 text-dark">
                            <span style="font-size: 12px; cursor: pointer">{{ $baris }}-{{ $kursi }}</span>
                        </div>

                        @else
                        <div style="background: #010203; border-radius:10px; width: 45px; height:45px; cursor: pointer;"
                            class="p-2 mx-1 text-white"
                            onclick="selectedSeat('{{$schedule->price}}', '{{$baris}}', '{{$kursi}}', this)">
                            <span style="font-size: 12px";>{{ $baris }}-{{ $kursi }}</span>
                        </div>
                        @endif  
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn" style="z-index:1000">
        <b class="text-center p-3">LAYAR BIOSKOP</b>

        <div class="row" style="border: 1px solid #d1d1d1; padding:8px;">
            <div class="col-6 text-center" style="border-right: 1px solid #d1d1d1">
                <p class="mb-1">Total Harga</p>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center">
                <p class="mb-1">Kursi dipilih</p>
                <h5 id="selectedSeats">-</h5>
            </div>
        </div>

        <!-- Perbaikan: tag input (bukan imput) -->
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" id="user_id">
        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}" id="schedule_id">
        <input type="hidden" name="hour" value="{{$hour}}" id="hour">

        <!-- Gunakan button-like div tapi beri atribut role dan style disabled -->
        <div id="btnOrder"
            role="button"
            aria-disabled="true"
            style="color: black; font-weight:bold; cursor:not-allowed; padding:12px; margin-top:8px; border-radius:6px; background: transparent;">
            RINGKASAN PESANAN
        </div>
    </div>
@endsection

@push('script')
    <script>
        // State
        let seats = [];
        let totalPriceData = 0;
        let creatingTicket = false; 

        // Helper format rupiah sederhana
        function formatRupiah(number) {
            if (!number && number !== 0) return "Rp. -";
            return "Rp " + number.toLocaleString('id-ID');
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.seat-item').forEach(function(el) {
                el.addEventListener('click', function() {
                    let price = el.getAttribute('data-price');
                    let row = el.getAttribute('data-row');
                    let col = el.getAttribute('data-col');
                    selectedSeat(price, row, col, el);
                });
            });
        });

        // Fungsi select/unselect kursi
        function selectedSeat(price, row, col, el) {
            price = Number(price);
            if (isNaN(price)) price = 0;

            let seatItem = row + "-" + col;
            let indexSeat = seats.indexOf(seatItem);

            if (indexSeat === -1) {
                // pilih
                seats.push(seatItem);
                el.style.background = "#3e85ef";
            } else {
                // batal pilih
                seats.splice(indexSeat, 1);
                el.style.background = "#112646";
            }

            // Hitung ulang total
            let totalPrice = price * seats.length;
            totalPriceData = totalPrice;

            // Update UI
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = formatRupiah(totalPrice);

            let selectedSeatsEl = document.querySelector("#selectedSeats");
            selectedSeatsEl.innerText = seats.length ? seats.join(", ") : "-";

            // Update tombol
            let btnOrder = document.querySelector("#btnOrder");
            if (seats.length > 0) {
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.setAttribute('aria-disabled', 'false');
                btnOrder.onclick = createTicketData;
            } else {
                btnOrder.style.background = 'transparent';
                btnOrder.style.color = 'black';
                btnOrder.style.cursor = 'not-allowed';
                btnOrder.setAttribute('aria-disabled', 'true');
                btnOrder.onclick = null;
            }
        }

        // AJAX create ticket
        function createTicketData() {
            if (creatingTicket) return; 
            creatingTicket = true;

            let btnOrder = document.querySelector("#btnOrder");
            btnOrder.style.pointerEvents = 'none';
            btnOrder.innerText = 'Proses...';

            $.ajax({
                url: "{{ route('tickets.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    rows_of_seats: seats, 
                    quantity: seats.length,
                    total_price: totalPriceData,
                    hour: $("#hour").val()
                },
                success: function(response) {
                    if (response.ticket_id) {
                        window.location.href = `/tickets/${response.ticket_id}/order`;
                    } else {
                        console.error("Unexpected response:", response);
                        alert("Berhasil membuat tiket, tetapi respons server tidak lengkap.");
                        creatingTicket = false;
                        btnOrder.style.pointerEvents = '';
                        btnOrder.innerText = 'RINGKASAN PESANAN';
                    }
                },
               
            });
        }
    </script>
@endpush
