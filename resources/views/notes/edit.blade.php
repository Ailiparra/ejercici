<!DOCTYPE html>
<html>
<head>
    <title>Editar Nota</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        textarea { height: 300px; resize: vertical; }
        input, select, textarea { padding: 12px; width: 100%; box-sizing: border-box; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; }
        button { background: #007bff; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <h1>✏️ Editar Nota</h1>

    <form action="/notas/{{ $note->id }}" method="POST">
        @csrf @method('PUT')
        <input type="text" name="title" placeholder="Título de la nota" value="{{ old('title', $note->title) }}" required>
        <textarea name="content" placeholder="Escribe el contenido de tu nota..." required>{{ old('content', $note->content) }}</textarea>
        <select name="category">
            <option value="General" {{ old('category', $note->category) == 'General' ? 'selected' : '' }}>General</option>
            <option value="Trabajo" {{ old('category', $note->category) == 'Trabajo' ? 'selected' : '' }}>Trabajo</option>
            <option value="Personal" {{ old('category', $note->category) == 'Personal' ? 'selected' : '' }}>Personal</option>
            <option value="Estudio" {{ old('category', $note->category) == 'Estudio' ? 'selected' : '' }}>Estudio</option>
            <option value="Ideas" {{ old('category', $note->category) == 'Ideas' ? 'selected' : '' }}>Ideas</option>
        </select>
        <button type="submit">💾 Actualizar Nota</button>
    </form>

    <p><a href="/notas">← Volver al gestor</a></p>
</body>
</html>
