<!DOCTYPE html>
<html>
<head>
    <title>Plataforma de Recetas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 50px auto; padding: 20px; }
        .filters { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .recipe-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .recipe-card { border: 1px solid #ddd; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .recipe-card:hover { transform: translateY(-5px); }
        .recipe-image { height: 200px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; color: #999; }
        .recipe-info { padding: 20px; }
        .recipe-title { font-size: 20px; font-weight: bold; margin-bottom: 10px; }
        .recipe-type { background: #e9ecef; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .recipe-time { color: #666; font-size: 14px; margin: 10px 0; }
        .btn { padding: 8px 16px; margin: 5px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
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

    <h1>🍳 Plataforma de Recetas</h1>

    @if (session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <div class="filters">
        <form method="GET" action="/recetas">
            <input type="text" name="search" placeholder="Buscar recetas..." value="{{ $search ?? '' }}" style="padding: 10px; width: 300px; margin-right: 10px;">
            <select name="type" style="padding: 10px; margin-right: 10px;">
                <option value="">Todos los tipos</option>
                <option value="entrada" {{ $type == 'entrada' ? 'selected' : '' }}>Entrada</option>
                <option value="principal" {{ $type == 'principal' ? 'selected' : '' }}>Principal</option>
                <option value="postre" {{ $type == 'postre' ? 'selected' : '' }}>Postre</option>
                <option value="bebida" {{ $type == 'bebida' ? 'selected' : '' }}>Bebida</option>
            </select>
            <button type="submit" class="btn btn-primary">🔍 Buscar</button>
            <a href="/recetas" class="btn btn-success">Limpiar</a>
        </form>
    </div>

    <a href="/recetas/crear" class="btn btn-primary">➕ Nueva Receta</a>

    <div class="recipe-grid">
        @forelse($recipes as $recipe)
            <div class="recipe-card">
                <div class="recipe-image">
                    🍽️
                </div>
                <div class="recipe-info">
                    <div class="recipe-title">{{ $recipe->title }}</div>
                    <span class="recipe-type">{{ ucfirst($recipe->type) }}</span>
                    <div class="recipe-time">
                        ⏱️ {{ $recipe->prep_time }} min prep | {{ $recipe->cook_time }} min cocción
                    </div>
                    <a href="/recetas/{{ $recipe->id }}" class="btn btn-primary">Ver Receta</a>
                </div>
            </div>
        @empty
            <p>No hay recetas. <a href="/recetas/crear">Crear la primera</a></p>
        @endforelse
    </div>

    <p><a href="/eventos">← Volver a Eventos</a></p>
    <a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
