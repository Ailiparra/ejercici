<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Evento</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin: 20px 0; }
        input, select, textarea { padding: 12px; width: 100%; box-sizing: border-box; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 100px; resize: vertical; font-family: inherit; }
        .color-picker { display: flex; gap: 10px; flex-wrap: wrap; }
        .color-option { width: 40px; height: 40px; border: none; border-radius: 50%; cursor: pointer; }
        button { background: #28a745; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <h1>📝 Nuevo Evento</h1>

    <form action="/eventos" method="POST">
        @csrf
        <div class="form-group">
            <input type="text" name="title" placeholder="Título del evento" value="{{ old('title') }}" required>
        </div>
        <div class="form-group">
            <textarea name="description" placeholder="Descripción (opcional)">{{ old('description') }}</textarea>
        </div>
        <div style="display: flex; gap: 10px;">
            <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required style="flex: 2;">
            <input type="time" name="start_time" value="{{ old('start_time', now()->format('H:i')) }}" required style="flex: 1;">
            <input type="time" name="end_time" value="{{ old('end_time') }}" style="flex: 1;">
        </div>
        
        <div class="form-group">
            <label>Color del evento:</label>
            <div class="color-picker">
                <button type="button" class="color-option" style="background: #007bff;" onclick="selectColor('#007bff')"></button>
                <button type="button" class="color-option" style="background: #28a745;" onclick="selectColor('#28a745')"></button>
                <button type="button" class="color-option" style="background: #ffc107;" onclick="selectColor('#ffc107')"></button>
                <button type="button" class="color-option" style="background: #dc3545;" onclick="selectColor('#dc3545')"></button>
                <button type="button" class="color-option" style="background: #6f42c1;" onclick="selectColor('#6f42c1')"></button>
                <input type="hidden" name="color" value="{{ old('color', '#007bff') }}" id="color-input">
            </div>
        </div>
        
        <button type="submit">💾 Guardar Evento</button>
    </form>

    <script>
        function selectColor(color) {
            document.getElementById('color-input').value = color;
        }
    </script>

    <p><a href="/eventos">← Volver al calendario</a></p>
</body>
</html>
