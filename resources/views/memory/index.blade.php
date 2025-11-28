<!DOCTYPE html>
<html>
<head>
    <title>Juego de Memoria</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; text-align: center; }
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 100px);
            grid-gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        .card {
            width: 100px; height: 100px;
            background: #007bff;
            border-radius: 10px;
            color: white;
            font-size: 50px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            user-select: none;
            position: relative;
            perspective: 800px;
        }
        .card-inner {
            position: absolute;
            width: 100%; height: 100%;
            transition: transform 0.6s;
            transform-style: preserve-3d;
            border-radius: 10px;
        }
        .card.flipped .card-inner {
            transform: rotateY(180deg);
        }
        .card-front, .card-back {
            position: absolute;
            width: 100%; height: 100%;
            backface-visibility: hidden;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .card-back {
            background: #007bff;
        }
        .card-front {
            background: white;
            color: #007bff;
            transform: rotateY(180deg);
            font-weight: bold;
            font-size: 54px;
        }
        .status {
            font-size: 20px;
            margin-top: 20px;
        }
        button {
            margin-top: 15px;
            padding: 10px 30px;
            font-size: 16px;
            border: none;
            background-color: #28a745;
            color: white;
            cursor: pointer;
            border-radius: 8px;
        }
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

    <h1>🧠 Juego de Memoria</h1>
    <p>Haz clic en dos cartas para encontrar el par.</p>

    <div class="grid" id="game-board"></div>

    <div class="status" id="status"></div>

    <button id="restart-btn">Reiniciar Juego</button>

    <script>
        const symbols = ['🍎', '🍌', '🍇', '🍊', '🥝', '🍓', '🍍', '🥥'];
        let cards = [...symbols, ...symbols]; // pares duplicados
        let flippedCards = [];
        let matchedCards = 0;

        const board = document.getElementById('game-board');
        const status = document.getElementById('status');
        const restartBtn = document.getElementById('restart-btn');

        function shuffle(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
        }

        function createCard(symbol, index) {
            const card = document.createElement('div');
            card.classList.add('card');
            card.dataset.symbol = symbol;
            card.dataset.index = index;

            card.innerHTML = `
                <div class="card-inner">
                    <div class="card-front">${symbol}</div>
                    <div class="card-back"></div>
                </div>
            `;

            card.addEventListener('click', () => flipCard(card));
            return card;
        }

        function flipCard(card) {
            if (flippedCards.length < 2 && !card.classList.contains('flipped') && !card.classList.contains('matched')) {
                card.classList.add('flipped');
                flippedCards.push(card);

                if (flippedCards.length === 2) {
                    checkMatch();
                }
            }
        }

        function checkMatch() {
            const [first, second] = flippedCards;
            if (first.dataset.symbol === second.dataset.symbol) {
                first.classList.add('matched');
                second.classList.add('matched');
                matchedCards += 2;
                status.textContent = '¡Correcto! Par encontrado.';

                if (matchedCards === cards.length) {
                    status.textContent = '¡Felicidades! Has encontrado todos los pares.';
                }
                
                flippedCards = [];
            } else {
                status.textContent = 'No es par. Intenta de nuevo.';
                setTimeout(() => {
                    first.classList.remove('flipped');
                    second.classList.remove('flipped');
                    flippedCards = [];
                    status.textContent = '';
                }, 1200);
            }
        }

        function startGame() {
            matchedCards = 0;
            flippedCards = [];
            status.textContent = '';

            shuffle(cards);
            board.innerHTML = '';

            cards.forEach((symbol, index) => {
                board.appendChild(createCard(symbol, index));
            });
        }

        restartBtn.addEventListener('click', startGame);

        startGame();
    </script>
    <a href="/" class="exercise-btn">INICIO</a>
</body>
</html>
