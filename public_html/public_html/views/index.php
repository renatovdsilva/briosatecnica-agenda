<?php require __DIR__ . '/../partials/header.php'; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h1 style="margin:0;">Agenda</h1>
        <p style="margin:6px 0 0;color:#666;">Calendário partilhado da equipa.</p>
    </div>
    <button type="button" id="btnNovoEvento" style="background:#0f766e;color:#fff;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;">
        Nova marcação
    </button>
</div>

<div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
    <div id="calendar"></div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.20/locales-all.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'pt',
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week: 'Semana',
            day: 'Dia',
            list: 'Agenda'
        },
        navLinks: true,
        editable: false,
        selectable: true,
        events: [
            {
                title: 'Instalação - Coimbra',
                start: '2026-03-23T09:00:00',
                end: '2026-03-23T11:00:00',
                color: '#16a34a'
            },
            {
                title: 'Orçamento - Porto',
                start: '2026-03-24T14:00:00',
                end: '2026-03-24T15:30:00',
                color: '#2563eb'
            },
            {
                title: 'Assistência - Vila do Conde',
                start: '2026-03-25T10:00:00',
                end: '2026-03-25T12:00:00',
                color: '#ea580c'
            }
        ],
        dateClick: function(info) {
            alert('Clicou no dia: ' + info.dateStr);
        },
        eventClick: function(info) {
            alert('Evento: ' + info.event.title);
        }
    });

    calendar.render();

    document.getElementById('btnNovoEvento').addEventListener('click', function () {
        alert('No próximo passo vamos abrir o formulário de nova marcação.');
    });
});
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>