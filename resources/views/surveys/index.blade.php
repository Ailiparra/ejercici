<!DOCTYPE html>
<html>
<head>
    <title>Plataforma de Encuestas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 50px auto; padding: 20px; }
        .survey-card { border: 1px solid #ddd; border-radius: 12px; padding: 25px; margin: 20px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .survey-title { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .questions-count { background: #007bff; color: white; padding: 5px 15px; border-radius: 20px; font-size: 14px; }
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

    <h1>📊 Plataforma de Encuestas</h1>

    <a href="/encuestas/crear" class="btn btn-primary">➕ Nueva Encuesta</a>

    @forelse($surveys as $survey)
        <div class="survey-card">
            <div class="survey-title">{{ $survey->title }}</div>
            @if($survey->description)
                <p>{{ Str::limit($survey->description, 100) }}</p>
            @endif
            <div class="questions-count">{{ $survey->questions_count }} preguntas</div>
            <div style="margin-top: 15px;">
                <a href="/encuestas/{{ $survey->id }}" class="btn btn-primary">Ver Encuesta</a>
                <form action="/encuestas/{{ $survey->id }}" method="POST" style="display: inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar encuesta?')">Eliminar</button>
                </form>
            </div>
        </div>
    @empty
        <p>No hay encuestas. <a href="/encuestas/crear">Crear la primera</a></p>
    @endforelse

    <p><a href="/juego-memoria">← Volver a Juego</a></p>
    <a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
