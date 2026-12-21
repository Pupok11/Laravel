<p class="status">{{ $booking->status }}</p>
<h3>№ {{ $booking->id }} · {{ $booking->room->name }}</h3>
<p>Дата конференции — {{ date('d.m.Y', strtotime($booking->conference_date)) }}</p>
<p>Оплата — {{ $booking->payment_method === 'cash' ? 'при очном посещении' : 'перевод по СБП' }}</p>
@if ($booking->review)
    <p><b>Отзыв</b><br>{{ $booking->review->content }}</p>
@endif
