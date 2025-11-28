<!DOCTYPE html>
<html>
<head>
    <title>Calculadora de Propinas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; }
        .result { background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 20px 0; }
        input, select { padding: 10px; margin: 5px; width: 100%; box-sizing: border-box; }
        button { background: #007bff; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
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
    <h1>🧾 Calculadora de Propinas</h1>

    <form action="/propinas" method="POST">
        @csrf
        <label>Monto total de la cuenta:</label>
        <input type="number" name="monto" step="0.01" placeholder="Ej: 25000" 
               value="{{ old('monto', $monto ?? '') }}" required>

        <label>Porcentaje de propina:</label>
        <select name="porcentaje" required>
            <option value="">Seleccionar...</option>
            <option value="10" {{ ($porcentaje ?? '') == '10' ? 'selected' : '' }}>10%</option>
            <option value="15" {{ ($porcentaje ?? '') == '15' ? 'selected' : '' }}>15%</option>
            <option value="18" {{ ($porcentaje ?? '') == '18' ? 'selected' : '' }}>18%</option>
            <option value="20" {{ ($porcentaje ?? '') == '20' ? 'selected' : '' }}>20%</option>
            <option value="25" {{ ($porcentaje ?? '') == '25' ? 'selected' : '' }}>25%</option>
        </select>

        <button type="submit">Calcular Propina</button>
    </form>

    @if(isset($propina))
        <div class="result">
            <h3>Resultados:</h3>
            <p><strong>Monto:</strong> ${{ number_format($monto, 0) }}</p>
            <p><strong>Propina ({{ $porcentaje }}%):</strong> ${{ number_format($propina, 0) }}</p>
            <p><strong>Total a pagar:</strong> ${{ number_format($total, 0) }}</p>
        </div>
    @endif

    <p><a href="/tareas">← Volver a Tareas</a> | <a href="/propinas">Nueva cálculo</a></p>
<a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
