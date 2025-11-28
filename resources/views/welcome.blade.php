<!DOCTYPE html>
<html>
<head>
    <title>[translate:EJERCICIOS PHP]</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            color: white;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        h1 {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 0 0 30px rgba(255,255,255,0.5);
            font-weight: 700;
        }
        .subtitle {
            font-size: 1.5em;
            margin-bottom: 50px;
            opacity: 0.9;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 50px;
        }
        .exercise-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .exercise-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.25);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        .exercise-icon {
            font-size: 4em;
            margin-bottom: 15px;
            display: block;
        }
        .exercise-title {
            font-size: 1.6em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .exercise-desc {
            opacity: 0.8;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .exercise-btn {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .exercise-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.6);
        }
        .footer {
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.2);
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>EJERCICIOS PHP</h1>
        <p class="subtitle">Laravel MVC - 11 Ejercicios Completados 🚀</p>

        <div class="grid">
            <div class="exercise-card">
                <span class="exercise-icon">📝</span>
                <div class="exercise-title">1. Lista de Tareas</div>
                <div class="exercise-desc">CRUD completo con base de datos</div>
                <a href="/tareas" class="exercise-btn">Abrir Tareas</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">🧾</span>
                <div class="exercise-title">2. Calculadora Propinas</div>
                <div class="exercise-desc">Cálculo automático con porcentajes</div>
                <a href="/propinas" class="exercise-btn">Calcular Propinas</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">🔐</span>
                <div class="exercise-title">3. Generador Contraseñas</div>
                <div class="exercise-desc">Contraseñas seguras personalizables</div>
                <a href="/contrasenas" class="exercise-btn">Generar Contraseña</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">💰</span>
                <div class="exercise-title">4. Gestor de Gastos</div>
                <div class="exercise-desc">Registro, categorías y totales</div>
                <a href="/gastos" class="exercise-btn">Ver Gastos</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">📅</span>
                <div class="exercise-title">5. Sistema Reservas</div>
                <div class="exercise-desc">Gestión de citas y disponibilidades</div>
                <a href="/reservas" class="exercise-btn">Hacer Reserva</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">📋</span>
                <div class="exercise-title">6. Gestor de Notas</div>
                <div class="exercise-desc">Búsqueda y categorías de notas</div>
                <a href="/notas" class="exercise-btn">Mis Notas</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">📆</span>
                <div class="exercise-title">7. Calendario Eventos</div>
                <div class="exercise-desc">Vista semanal con colores</div>
                <a href="/eventos" class="exercise-btn">Ver Calendario</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">🍳</span>
                <div class="exercise-title">8. Plataforma Recetas</div>
                <div class="exercise-desc">Búsqueda, filtros y detalles</div>
                <a href="/recetas" class="exercise-btn">Explorar Recetas</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">🧠</span>
                <div class="exercise-title">9. Juego Memoria</div>
                <div class="exercise-desc">Juego clásico con animaciones</div>
                <a href="/juego-memoria" class="exercise-btn">Jugar Memoria</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">📊</span>
                <div class="exercise-title">10. Encuestas</div>
                <div class="exercise-desc">Creación dinámica de preguntas</div>
                <a href="/encuestas" class="exercise-btn">Crear Encuesta</a>
            </div>

            <div class="exercise-card">
                <span class="exercise-icon">⏱️</span>
                <div class="exercise-title">11. Cronómetro Online</div>
                <div class="exercise-desc">Precisión centésimas + vueltas</div>
                <a href="/cronometro" class="exercise-btn">Iniciar Cronómetro</a>
            </div>
        </div>

        <div class="footer">
            <p>✅ <strong>Todos los 11 ejercicios implementados con Laravel MVC</strong></p>
        </div>
    </div>
</body>
</html>
