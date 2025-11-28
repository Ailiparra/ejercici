<!DOCTYPE html>
<html>
<head>
    <title>Cronómetro Online</title>
    <style>
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            max-width: 600px; 
            margin: 50px auto; 
            padding: 20px; 
            text-align: center; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .timer-container {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .display {
            font-size: 4em;
            font-weight: bold;
            margin: 30px 0;
            font-family: 'Courier New', monospace;
            text-shadow: 0 0 20px rgba(255,255,255,0.5);
            letter-spacing: 5px;
        }
        .lap-list {
            text-align: left;
            max-height: 200px;
            overflow-y: auto;
            margin: 20px 0;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px;
        }
        .lap-item {
            padding: 8px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            font-family: monospace;
        }
        .lap-item:last-child { border-bottom: none; }
        .btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 15px 30px;
            margin: 10px;
            border-radius: 50px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
            font-weight: bold;
            min-width: 120px;
        }
        .btn:hover { background: rgba(255,255,255,0.3); transform: translateY(-2px); }
        .btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
        .btn-start { background: #28a745; }
        .btn-stop { background: #dc3545; }
        .btn-reset { background: #ffc107; color: #333; }
        .btn-lap { background: #17a2b8; }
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
    <div class="timer-container">
        <h1>⏱️ Cronómetro Online</h1>
        
        <div class="display" id="display">00:00:00</div>
        
        <div>
            <button id="startBtn" class="btn btn-start">▶️ Iniciar</button>
            <button id="stopBtn" class="btn btn-stop" disabled>⏸️ Pausar</button>
            <button id="resetBtn" class="btn btn-reset">🔄 Reiniciar</button>
            <button id="lapBtn" class="btn btn-lap" disabled>📝 Vuelta</button>
        </div>
        
        <div class="lap-list" id="lapList">
            <div style="color: rgba(255,255,255,0.7);">Vueltas:</div>
        </div>
    </div>

    <script>
        let startTime = 0;
        let elapsedTime = 0;
        let timerInterval;
        let laps = [];
        let isRunning = false;

        const display = document.getElementById('display');
        const startBtn = document.getElementById('startBtn');
        const stopBtn = document.getElementById('stopBtn');
        const resetBtn = document.getElementById('resetBtn');
        const lapBtn = document.getElementById('lapBtn');
        const lapList = document.getElementById('lapList');

        function updateDisplay() {
            const currentTime = isRunning ? elapsedTime + (Date.now() - startTime) : elapsedTime;
            const time = new Date(currentTime);
            display.textContent = 
                time.toISOString().slice(14, 19) + 
                '.' + Math.floor((time.getMilliseconds() / 10)).toString().padStart(2, '0');
        }

        function startTimer() {
            if (!isRunning) {
                startTime = Date.now() - elapsedTime;
                timerInterval = setInterval(updateDisplay, 10);
                isRunning = true;
                
                startBtn.disabled = true;
                stopBtn.disabled = false;
                lapBtn.disabled = false;
            }
        }

        function stopTimer() {
            if (isRunning) {
                elapsedTime = Date.now() - startTime;
                clearInterval(timerInterval);
                isRunning = false;
                
                startBtn.disabled = false;
                startBtn.textContent = '▶️ Reanudar';
                stopBtn.disabled = true;
            }
        }

        function resetTimer() {
            clearInterval(timerInterval);
            elapsedTime = 0;
            isRunning = false;
            laps = [];
            lapList.innerHTML = '<div style="color: rgba(255,255,255,0.7);">Vueltas:</div>';
            
            updateDisplay();
            startBtn.textContent = '▶️ Iniciar';
            startBtn.disabled = false;
            stopBtn.disabled = true;
            lapBtn.disabled = true;
        }

        function addLap() {
            const currentTime = isRunning ? elapsedTime + (Date.now() - startTime) : elapsedTime;
            laps.push(currentTime);
            
            const lapHtml = laps.map((lapTime, index) => {
                const time = new Date(lapTime);
                return `<div class="lap-item">#${index + 1}: ${time.toISOString().slice(14, 19)}.${Math.floor((time.getMilliseconds() / 10)).toString().padStart(2, '0')}</div>`;
            }).join('');
            
            lapList.innerHTML = `<div style="color: rgba(255,255,255,0.7);">Vueltas:</div>${lapHtml}`;
        }

        startBtn.addEventListener('click', startTimer);
        stopBtn.addEventListener('click', stopTimer);
        resetBtn.addEventListener('click', resetTimer);
        lapBtn.addEventListener('click', addLap);

        updateDisplay(); // Inicial
    </script>
    <a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
