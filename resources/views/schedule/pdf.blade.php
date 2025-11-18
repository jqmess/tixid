<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bukti Pembayaran Tiket</title>
    <style>
        .wrapper{
            width:400px;
            display:block;
            margin:20px auto;
        }
    </style>
</head>
<body>
    <div class="wrapper">
         @foreach ( $ticket['row_of_seats'] as $kursi )
            <div class="w-100 mb-4">
                <p class="text-right"><b>{{$ticket['schedule']['cinema']['name']}}</b></p>
                <hr>
                <b>{{ $ticket['schedule']['movie']['title']}}</b>
                <p>Tanggal : {{\Carbon\Carbon::parse($ticket['ticket_payment']['booked_at'])->format('d F, Y')}}</p>
                <p>waktu : {{\Carbon\Carbon::parse($ticket['hour'])->format('H:i')}}</p>
                <p>Kursi : {{$kursi}}</p>
                <p>Harga Tiket : Rp. {{number_format($ticket['schedule']['price'], 0, ',', '.')}}</p>
            </div>
            
        @endforeach
    </div>
</body>
</html>