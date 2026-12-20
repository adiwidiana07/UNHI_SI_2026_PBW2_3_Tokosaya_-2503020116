document.addEventListener('DOMContentLoaded', function () {
    const elKalender = document.getElementById('kalender');

    if (!elKalender) return;

    const kalender = new FullCalendar.Calendar(elKalender, {
        locale: 'id',
        initialView: 'dayGridMonth',
        height: 'auto',

        headerToolbar: {
            start: 'title',
            end: 'today prev,next dayGridMonth,listMonth'
        }
    });

    kalender.render();
});