<!DOCTYPE html>
<html>
<head>
    <title>Nueva Receta</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        textarea { height: 150px; resize: vertical; }
        input, select, textarea { padding: 12px; width: 100%; box-sizing: border-box; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; }
        .time-group { display: flex; gap: 15px; }
        .time-group input { flex: 1; }
        button { background: #28a745; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <h1>🍳 Nueva Receta</h1>

    <form action="/recetas" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Nombre de la receta" value="{{ old('title') }}" required>
        <textarea name="description" placeholder="Descripción breve de la receta">{{ old('description') }}</textarea>
        
        <label>Ingredientes (uno por línea):</label>
        <textarea name="ingredients" placeholder="Ej: 2 tazas de harina&#10;1 cucharada de sal&#10;..." required>{{ old('ingredients') }}</textarea>
        
        <label>Instrucciones:</label>
        <textarea name="instructions" placeholder="Paso 1: ...&#10;Paso 2: ..." required>{{ old('instructions') }}</textarea>
        
        <div class="time-group">
            <input type="number" name="prep_time" placeholder="Tiempo preparación (min)" value="{{ old('prep_time', 30) }}" min="1" required>
            <input type="number" name="cook_time" placeholder="Tiempo cocción (min)" value="{{ old('cook_time', 30) }}" min="0" required>
        </div>
        
        <select name="type" required>
            <option value="entrada" {{ old('type') == 'entrada' ? 'selected' : '' }}>Entrada</option>
            <option value="principal" {{ old('type') == 'principal' ? 'selected' : '' }}>Principal</option>
            <option value="postre" {{ old('type') == 'postre' ? 'selected' : '' }}>Postre</option>
            <option value="bebida" {{ old('type') == 'bebida' ? 'selected' : '' }}>Bebida</option>
        </select>
        
        <button type="submit">💾 Guardar Receta</button>
    </form>

    <p><a href="/recetas">← Volver a recetas</a></p>
</body>
</html>
