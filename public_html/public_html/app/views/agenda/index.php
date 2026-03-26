<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Agenda</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 16px;
            flex-wrap: wrap;
        }
        .btn {
            background: #0f766e;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            opacity: 0.95;
        }
        .box {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .back {
            color: #0f766e;
            text-decoration: none;
            margin-bottom: 12px;
            display: inline-block;
        }
        .form-box {
            display: none;
            margin-top: 20px;
            padding: 16px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .form-box label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        .form-box input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }
        .field {
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

    <a href="/" class="back">← Voltar ao dashboard</a>

    <div class="topbar">
        <div>
            <h1 style="margin:0;">Agenda</h1>
            <p style="margin:6px 0 0;color:#666;">Calendário partilhado da equipa.</p>
        </div>

        <button type="button" class="btn" id="btnNovoEvento">Nova marcação</button>
    </div>

    <div class="box">
        <div id="calendar"></div>
    </div>

    <div id="formBox" class="form-box">
        <form method="post" action="/agenda/criar">
            <div class="field">
                <label for="title">Título</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="field">
                <label for="start">Data início</label>
                <input type="datetime-local" id="start" name="start" required>
            </div>

            <div class="field">
                <label for="end">Data fim</label>
                <input type="datetime-local" id="end" name="end">
            </div>

            <button type="submit" class="btn">Guardar</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.20/locales-all.global.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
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
            events: '/agenda/eventos'
        });

        calendar.render();

        document.getElementById('btnNovoEvento').addEventListener('click', function () {
            const box = document.getElementById('formBox');
            box.style.display = box.style.display === 'none' ? 'block' : 'none';
        });
    });
    </script>
</body>
</html>