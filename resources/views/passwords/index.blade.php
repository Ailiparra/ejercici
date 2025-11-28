<!DOCTYPE html>
<html>
<head>
    <title>Generador de Contraseñas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; }
        .password { 
            background: #f8f9fa; padding: 20px; border-radius: 8px; 
            font-family: monospace; font-size: 24px; text-align: center; 
            word-break: break-all; margin: 20px 0; min-height: 50px;
        }
        input[type="number"], button { padding: 12px; margin: 5px; width: 100%; box-sizing: border-box; }
        .checkbox-group { display: flex; align-items: center; margin: 10px 0; }
        .checkbox-group input { width: auto; margin-right: 10px; }
        button { background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #218838; }
        .copy-btn { background: #007bff; font-size: 14px; padding: 8px 16px; width: auto; }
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

    <h1>🔐 Generador de Contraseñas Seguras</h1>

    @if ($errors->any())
        <div style="color: red; background: #f8d7da; padding: 10px; border-radius: 5px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/contrasenas" method="POST">
        @csrf
        <label>Longitud de la contraseña (8-128):</label>
        <input type="number" name="longitud" min="8" max="128" value="{{ old('longitud', 16) }}" required>

        <div class="checkbox-group">
            <input type="checkbox" name="mayusculas" id="mayus" value="1" {{ old('mayusculas', true) ? 'checked' : '' }}>
            <label for="mayus">Mayúsculas (A-Z)</label>
        </div>

        <div class="checkbox-group">
            <input type="checkbox" name="minusculas" id="minus" value="1" {{ old('minusculas', true) ? 'checked' : '' }}>
            <label for="minus">Minúsculas (a-z)</label>
        </div>

        <div class="checkbox-group">
            <input type="checkbox" name="numeros" id="nums" value="1" {{ old('numeros', true) ? 'checked' : '' }}>
            <label for="nums">Números (0-9)</label>
        </div>

        <div class="checkbox-group">
            <input type="checkbox" name="simbolos" id="syms" value="1" {{ old('simbolos', true) ? 'checked' : '' }}>
            <label for="syms">Símbolos especiales</label>
        </div>

        <button type="submit">🔄 Generar Nueva Contraseña</button>
    </form>

    @if(isset($password))
        <div class="password">
            {{ $password }}
            <br><small>Longitud: {{ strlen($password) }} caracteres</small>
        </div>
        <button class="copy-btn" onclick="copiarContraseña()">📋 Copiar</button>
        <script>
            function copiarContraseña() {
                navigator.clipboard.writeText('{{ $password }}');
                alert('¡Contraseña copiada al portapapeles!');
            }
        </script>
    @endif

    <p><a href="/propinas">← Volver a Propinas</a> | <a href="/tareas">Tareas</a> | <a href="/contrasenas">Nueva contraseña</a></p>
<a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
