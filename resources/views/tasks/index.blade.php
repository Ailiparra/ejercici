<!DOCTYPE html>
<html>
<head>
    <title>Lista de Tareas</title>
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

<h1>Lista de Tareas</h1>

<form action="/tareas" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Nueva tarea" required>
    <button type="submit">Agregar</button>
</form>

<ul>
    @foreach ($tasks as $task)
        <li style="text-decoration: {{ $task->completed ? 'line-through' : 'none' }}">
            {{ $task->title }}
            <form action="/tareas/{{ $task->id }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button type="submit">Marcar {{ $task->completed ? 'No completada' : 'Completada' }}</button>
            </form>
            <form action="/tareas/{{ $task->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
</ul>
<a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
