<!DOCTYPE html>
<html>
<head>
    <title>Gestor de Gastos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; }
        .form-group { margin: 15px 0; }
        input, select { padding: 10px; width: 100%; box-sizing: border-box; margin: 5px 0; }
        .total { background: #007bff; color: white; padding: 15px; border-radius: 8px; text-align: center; font-size: 24px; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .btn { padding: 8px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #007bff; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-edit { background: #ffc107; color: black; }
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

    <h1>💰 Gestor de Gastos</h1>

    <form action="/gastos" method="POST">
        @csrf
        <div class="form-group">
            <input type="text" name="description" placeholder="Descripción del gasto" value="{{ old('description') }}" required>
        </div>
        <div style="display: flex; gap: 10px;">
            <input type="number" name="amount" step="0.01" placeholder="Monto" value="{{ old('amount') }}" required style="flex: 1;">
            <select name="category" style="flex: 1;">
                <option value="Comida" {{ old('category') == 'Comida' ? 'selected' : '' }}>Comida</option>
                <option value="Transporte" {{ old('category') == 'Transporte' ? 'selected' : '' }}>Transporte</option>
                <option value="Entretenimiento" {{ old('category') == 'Entretenimiento' ? 'selected' : '' }}>Entretenimiento</option>
                <option value="Salud" {{ old('category') == 'Salud' ? 'selected' : '' }}>Salud</option>
                <option value="Otros" {{ old('category') == 'Otros' ? 'selected' : '' }}>Otros</option>
            </select>
            <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" style="width: 150px;">
        </div>
        <button type="submit" class="btn btn-primary">➕ Agregar Gasto</button>
    </form>

    <div class="total">
        <strong>Total Gastos: ${{ number_format($total, 0) }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Monto</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td>{{ $expense->description }}</td>
                    <td>{{ $expense->category }}</td>
                    <td>${{ number_format($expense->amount, 0) }}</td>
                    <td>{{ $expense->date->format('d/m/Y') }}</td>
                    <td>
                        <a href="#" class="btn btn-edit" onclick="editExpense({{ $expense->id }})">Editar</a>
                        <form action="/gastos/{{ $expense->id }}" method="POST" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No hay gastos registrados</td></tr>
            @endforelse
        </tbody>
    </table>

    <p><a href="/contrasenas">← Volver a Contraseñas</a></p>

    <script>
        function editExpense(id) {
            alert('Funcionalidad de edición inline se puede agregar después');
        }
    </script>
    <a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
