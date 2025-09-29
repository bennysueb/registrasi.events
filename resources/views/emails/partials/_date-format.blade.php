@if ($event->start_date->isSameDay($event->end_date))
{{ $event->start_date->format('l, d F Y') }}
<br>
{{ $event->start_date->format('H:i') }} - {{ $event->end_date->format('H:i T') }}
@else
{{ $event->start_date->format('l, d F Y, H:i T') }}
<br>
to {{ $event->end_date->format('l, d F Y, H:i T') }}
@endif