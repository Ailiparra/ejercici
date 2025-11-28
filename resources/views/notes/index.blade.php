<!DOCTYPE html>
<html>
<head>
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

    <title>Gestor de Notas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 50px auto; padding: 20px; }
        .search-box { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        input[type="text"] { padding: 10px; width: 300px; margin-right: 10px; }
        .note-card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin: 15px 0; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .note-title { font-size: 20px; font-weight: bold; margin-bottom: 10px; }
        .note-content { color: #666; margin-bottom: 10px; line-height: 1.5; }
        .note-category { background: #e9ecef; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .btn { padding: 8px 16px; margin: 5px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <h1>📝 Gestor de Notas</h1>

    @if (session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <div class="search-box">
        <form method="GET" action="/notas">
            <input type="text" name="search" placeholder="Buscar en título o contenido..." value="{{ $search ?? '' }}">
            <select name="category">
                <option value="">Todas las categorías</option>
                <option value="Trabajo" {{ $category == 'Trabajo' ? 'selected' : '' }}>Trabajo</option>
                <option value="Personal" {{ $category == 'Personal' ? 'selected' : '' }}>Personal</option>
                <option value="Estudio" {{ $category == 'Estudio' ? 'selected' : '' }}>Estudio</option>
                <option value="Ideas" {{ $category == 'Ideas' ? 'selected' : '' }}>Ideas</option>
            </select>
            <button type="submit" class="btn btn-primary">🔍 Buscar</button>
            <a href="/notas" class="btn btn-success">Limpiar</a>
        </form>
    </div>

    <a href="/notas/crear" class="btn btn-primary">➕ Nueva Nota</a>

    @forelse($notes as $note)
        <div class="note-card">
            <div class="note-title">{{ $note->title }}</div>
            <div class="note-content">{{ Str::limit($note->content, 150) }}</div>
            <span class="note-category">{{ $note->category }}</span>
            <div style="margin-top: 15px;">
                <a href="/notas/{{ $note->id }}/editar" class="btn btn-primary">Editar</a>
                <form action="/notas/{{ $note->id }}" method="POST" style="display: inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar nota?')">Eliminar</button>
                </form>
            </div>
        </div>
    @empty
        <p>No hay notas. <a href="/notas/crear">Crear la primera</a></p>
    @endforelse

    <p><a href="/reservas">← Volver a Reservas</a></p>
    <a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
