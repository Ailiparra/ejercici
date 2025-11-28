<!DOCTYPE html>
<html>
<head>
    <title>Calendario de Eventos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 50px auto; padding: 20px; }
        .calendar { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .day-card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .day-header { font-weight: bold; font-size: 18px; margin-bottom: 15px; color: #333; }
        .event { background: var(--color); color: white; padding: 12px; border-radius: 6px; margin: 8px 0; cursor: pointer; }
        .event-time { font-size: 12px; opacity: 0.9; }
        .btn { padding: 10px 20px; margin: 5px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #007bff; color: white; }
        .btn-danger { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <nav style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
    <a href="/tareas">📝 Tareas</a> | 
    <a href="/propinas">🧾 Propinas</a> | 
    <a href="/contrasenas">🔐 Contraseñas</a> | 
    <a href="/gastos">💰 Gastos</a> | 
    <a href="/reservas">📅 Reservas</a> | 
    <a href="/notas">📋 Notas</a> | 
    <a href="/eventos">📆 Eventos</a> | 
    <a href="/recetas">🍳 Recetas</a> | 
    <a href="/juego-memoria">🧠 Memoria</a> | 
    <a href="/encuestas">📊 Encuestas</a> | 
    <a href="/cronometro">⏱️ Cronómetro</a>
</nav>

    <h1>📅 Calendario de Eventos</h1>

    @if (session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <a href="/eventos/crear" class="btn btn-primary">➕ Nuevo Evento</a>

    <div class="calendar">
        @php
            $currentDate = now()->startOfWeek();
            $endDate = now()->addDays(13)->endOfWeek(); // 2 semanas
            $groupedEvents = $events->groupBy('date');
        @endphp

        @for ($i = 0; $i <= 13; $i++)
            @php
                $date = $currentDate->copy()->addDays($i);
                $dateKey = $date->format('Y-m-d');
            @endphp
            <div class="day-card">
                <div class="day-header">
                    {{ $date->format('l, d M') }}<br>
                    <small style="opacity: 0.7;">{{ $date->format('Y-m-d') }}</small>
                </div>
                
                @if($groupedEvents->has($dateKey))
                    @foreach($groupedEvents[$dateKey] as $event)
                        <div class="event" style="--color: {{ $event->color }};">
                            <div class="event-time">{{ $event->start_time->format('H:i') }} - {{ $event->end_time ? $event->end_time->format('H:i') : 'Todo el día' }}</div>
                            <strong>{{ $event->title }}</strong>
                            @if($event->description)
                                <br><small>{{ Str::limit($event->description, 60) }}</small>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p style="color: #999; font-style: italic;">Sin eventos</p>
                @endif
            </div>
        @endfor
    </div>

    <p><a href="/notas">← Volver a Notas</a></p>
    <a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
