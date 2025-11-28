<!DOCTYPE html>
<html>
<head>
    <title>Nueva Encuesta</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .question-group { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .question-input { padding: 12px; width: 100%; box-sizing: border-box; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        .options-group { margin-left: 20px; }
        .option-input { width: calc(100% - 30px); margin: 5px 0; }
        button { background: #28a745; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        .add-question { background: #007bff; width: auto; padding: 10px 20px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>📝 Nueva Encuesta</h1>

    <form action="/encuestas" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Título de la encuesta" required style="font-size: 20px;">
        <textarea name="description" placeholder="Descripción (opcional)" style="height: 80px;"></textarea>

        <div id="questions-container">
            <div class="question-group" data-index="0">
                <input type="text" name="questions[0][question]" placeholder="Pregunta 1" class="question-input" required>
                <select name="questions[0][type]" class="question-input" onchange="toggleOptions(this)" style="width: 200px;">
                    <option value="multiple_choice">Opción múltiple</option>
                    <option value="text">Texto libre</option>
                </select>
                <div class="options-group" id="options-0">
                    <input type="text" name="questions[0][options][]" placeholder="Opción A" class="option-input">
                    <input type="text" name="questions[0][options][]" placeholder="Opción B" class="option-input">
                    <input type="text" name="questions[0][options][]" placeholder="Opción C" class="option-input">
                </div>
            </div>
        </div>

        <button type="button" class="add-question" onclick="addQuestion()">➕ Agregar Pregunta</button>
        <button type="submit">💾 Crear Encuesta</button>
    </form>

    <script>
        let questionIndex = 1;
        function addQuestion() {
            const container = document.getElementById('questions-container');
            const newQuestion = document.createElement('div');
            newQuestion.className = 'question-group';
            newQuestion.dataset.index = questionIndex;
            newQuestion.innerHTML = `
                <input type="text" name="questions[${questionIndex}][question]" placeholder="Pregunta ${questionIndex + 1}" class="question-input" required>
                <select name="questions[${questionIndex}][type]" class="question-input" onchange="toggleOptions(this)" style="width: 200px;">
                    <option value="multiple_choice">Opción múltiple</option>
                    <option value="text">Texto libre</option>
                </select>
                <div class="options-group" id="options-${questionIndex}">
                    <input type="text" name="questions[${questionIndex}][options][]" placeholder="Opción A" class="option-input">
                    <input type="text" name="questions[${questionIndex}][options][]" placeholder="Opción B" class="option-input">
                    <input type="text" name="questions[${questionIndex}][options][]" placeholder="Opción C" class="option-input">
                </div>
            `;
            container.appendChild(newQuestion);
            questionIndex++;
        }

        function toggleOptions(select) {
            const optionsGroup = document.getElementById('options-' + select.closest('.question-group').dataset.index);
            optionsGroup.style.display = select.value === 'multiple_choice' ? 'block' : 'none';
        }
    </script>

    <p><a href="/encuestas">← Volver</a></p>
</body>
</html>
