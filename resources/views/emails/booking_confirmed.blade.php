<h1>Booking Confirmed!</h1>
<p>Your reference: {{ $booking->booking_reference }}</p>
<ul>
    @foreach($booking->tickets as $ticket)
        <li>Passenger: {{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}</li>
        <li>Seat: {{ $ticket->seat_id }}</li>
    @endforeach
</ul>