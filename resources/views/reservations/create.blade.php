<!DOCTYPE html>
<html>
<head>
    <title>Nueva Reserva</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin: 20px 0; }
        input, select { padding: 12px; width: 100%; box-sizing: border-box; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #28a745; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <h1>📝 Nueva Reserva</h1>

    <form action="/reservas" method="POST">
        @csrf
        <div class="form-group">
            <input type="text" name="name" placeholder="Nombre completo" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <select name="service" required>
                <option value="">Seleccionar servicio</option>
                <option value="Cita médica" {{ old('service') == 'Cita médica' ? 'selected' : '' }}>Cita médica</option>
                <option value="Mesa restaurante" {{ old('service') == 'Mesa restaurante' ? 'selected' : '' }}>Mesa restaurante</option>
                <option value="Sala de estudio" {{ old('service') == 'Sala de estudio' ? 'selected' : '' }}>Sala de estudio</option>
                <option value="Corte de pelo" {{ old('service') == 'Corte de pelo' ? 'selected' : '' }}>Corte de pelo</option>
                <option value="Otro" {{ old('service') == 'Otro' ? 'selected' : '' }}>Otro</option>
            </select>
        </div>
        <div class="form-group">
            <input type="datetime-local" name="datetime" value="{{ old('datetime') }}" required>
        </div>
        <button type="submit">✅ Reservar</button>
    </form>

    <p><a href="/reservas">← Volver al listado</a></p>
</body>
</html>
