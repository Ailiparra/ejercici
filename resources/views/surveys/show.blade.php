<!DOCTYPE html>
<html>
<head>
    <title>{{ $survey->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .question { background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0; }
        .question-text { font-size: 18px; font-weight: bold; margin-bottom: 15px; }
        .option { display: block; padding: 12px; margin: 8px 0; background: white; border-radius: 6px; cursor: pointer; border: 2px solid transparent; }
        .option:hover { border-color: #007bff; }
        .stats { background: #e9ecef; padding: 15px; border-radius: 8px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>{{ $survey->title }}</h1>
    @if($survey->description)
        <p>{{ $survey->description }}</p>
    @endif

    @foreach($survey->questions as $question)
        <div class="question">
            <div class="question-text">{{ $question->question }}</div>
            
            @if($question->type === 'multiple_choice')
                @foreach($question->answers as $answer)
                    <div class="option">{{ $answer->option }}</div>
                @endforeach
            @else
                <textarea placeholder="Respuesta de texto libre" style="width: 100%; height: 100px; padding: 12px; border-radius: 6px; border: 1px solid #ddd;"></textarea>
            @endif
            
            <div class="stats">
                <small>Respuestas: {{ $question->answers->count() }} opciones</small>
            </div>
        </div>
    @endforeach

    <p>
        <a href="/encuestas" class="btn btn-primary">← Volver</a>
    </p>
</body>
</html>
