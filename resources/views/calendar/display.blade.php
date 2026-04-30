@extends('layouts.app')

@section('content')

<div id="calendar"></div>

@include('calendar.modalbooking')

<script>
document.addEventListener('DOMContentLoaded', function() {

    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar(calendarEl, {
        plugins: [ dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin ],

        initialView: 'dayGridMonth',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title'
        },

        slotDuration: '00:10:00',

        initialDate: '2017-01-07',

        editable: true,

        // CLICK HANDLER
        dateClick: function(info) {
            document.getElementById('starttime').value =
                info.date.toISOString().substring(11, 16);

            document.getElementById('bookingDate').value =
                info.date.toISOString().substring(0, 10);

            var modal = new bootstrap.Modal(
                document.getElementById('fullCalModal')
            );
            modal.show();
        },

        // LOAD EVENTS
        events: {
            url: "{{ route('calendar.json') }}"
        }
    });

    calendar.render();
});
</script>

@endsection