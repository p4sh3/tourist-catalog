<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $destination['title'] }} - Catálogo</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(180deg, #f8fafc 0%, #ecfeff 100%);
            color: #0f172a;
        }
        .container {
            width: 100%;
            min-height: 100vh;
            max-width: 860px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }
        .card {
            background: rgba(255,255,255,0.98);
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.1);
            border: 1px solid rgba(148, 163, 184, 0.3);
        }
        .badge {
            display: inline-block;
            background: #ccfbf1;
            color: #0f766e;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        h1 {
            margin: 0 0 14px;
            color: #0f766e;
        }
        p {
            line-height: 1.7;
        }
        ul {
            padding-left: 18px;
        }
        li { margin-bottom: 8px; }
        .btn {
            display: inline-block;
            margin-top: 8px;
            text-decoration: none;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: white;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <span class="badge">{{ $destination['category'] }}</span>
            <h1>{{ $destination['title'] }}</h1>
            <p><strong>Departamento:</strong> {{ $destination['department'] }}</p>
            <p><strong>Precios:</strong> {{ $destination['price'] }}</p>
            <p>{{ $destination['description'] }}</p>

            <h3>Datos relevantes</h3>
            <ul>
                @foreach($destination['highlights'] as $highlight)
                    <li>{{ $highlight }}</li>
                @endforeach
            </ul>

            <a class="btn" href="{{ route('destinations.index') }}">Volver al inicio</a>
        </div>
    </div>
</body>
</html>
