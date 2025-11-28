<!DOCTYPE html>
<html>
<head>
    <title>{{ $recipe->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .recipe-header { text-align: center; margin-bottom: 30px; }
        .recipe-image { height: 250px; background: linear-gradient(45deg, #f0f0f0, #e0e0e0); display: flex; align-items: center; justify-content: center; border-radius: 12px; margin-bottom: 20px; font-size: 48px; }
        .recipe-meta { display: flex; justify-content: space-around; background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .meta-item { text-align: center; }
        .meta-value { font-size: 24px; font-weight: bold; color: #007bff; }
        .ingredients, .instructions { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: 20px 0; }
        .ingredients ul, .instructions ol { padding-left: 20px; }
        .btn { padding: 10px 20px; margin: 5px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #007bff; color: white; }
    </style>
</head>
<body>
    <div class="recipe-header">
        <h1>{{ $recipe->title }}</h1>
        <div class="recipe-image">🍲</div>
        @if($recipe->description)
            <p>{{ $recipe->description }}</p>
        @endif
    </div>

    <div class="recipe-meta">
        <div class="meta-item">
            <div class="meta-value">{{ $recipe->prep_time }} min</div>
            <div>Prep</div>
        </div>
        <div class="meta-item">
            <div class="meta-value">{{ $recipe->cook_time }} min</div>
            <div>Cocción</div>
        </div>
        <div class="meta-item">
            <div class="meta-value">{{ ucfirst($recipe->type) }}</div>
            <div>Tipo</div>
        </div>
    </div>

    <div class="ingredients">
        <h3>🥘 Ingredientes</h3>
        <ul>
            @foreach(explode("\n", $recipe->ingredients) as $ingredient)
                @if(trim($ingredient))
                    <li>{{ trim($ingredient) }}</li>
                @endif
            @endforeach
        </ul>
    </div>

    <div class="instructions">
        <h3>📋 Instrucciones</h3>
        <ol>
            @foreach(explode("\n", $recipe->instructions) as $step)
                @if(trim($step))
                    <li>{{ trim($step) }}</li>
                @endif
            @endforeach
        </ol>
    </div>

    <p>
        <a href="/recetas/{{ $recipe->id }}/editar" class="btn btn-primary">Editar</a>
        <a href="/recetas" class="btn btn-primary">← Volver</a>
    </p>
</body>
</html>
