<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Turismo - El Salvador</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(20,184,166,0.18), transparent 32%),
                linear-gradient(180deg, #f8fafc 0%, #ecfeff 100%);
            color: #0f172a;
        }
        .container {
            width: 100%;
            min-height: 100vh;
            max-width: 1120px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }
        .hero {
            background: linear-gradient(135deg, #0f766e, #0ea5e9);
            color: white;
            border-radius: 22px;
            padding: 30px;
            margin-bottom: 28px;
            box-shadow: 0 18px 40px rgba(14, 116, 144, 0.25);
        }
        .hero h1 {
            margin: 0 0 12px;
            font-size: 2.2rem;
        }
        .hero p {
            margin: 0 0 18px;
            font-size: 1.03rem;
            max-width: 700px;
            line-height: 1.6;
        }
        nav {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
        nav a {
            text-decoration: none;
            color: white;
            font-weight: 700;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,0.16);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }
        .card {
            background: rgba(255,255,255,0.95);
            border: 1px solid rgba(148, 163, 184, 0.35);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.14);
        }
        .card h2 {
            margin-top: 0;
            margin-bottom: 12px;
            color: #0f766e;
        }
        .badge {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #0f766e;
            background: #ccfbf1;
            padding: 6px 10px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .card p {
            margin: 8px 0;
            line-height: 1.55;
        }
        .btn {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: white;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
        }
        .btn:hover { opacity: 0.95; }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <h1>Catálogo web de lugares turísticos de El Salvador</h1>
            <p>Explora destinos con información detallada y solicita más información mediante el formulario de contacto.</p>
            <nav>
                <a href="{{ route('destinations.index') }}">Inicio</a>
                <a href="{{ route('destinations.contact') }}">Contacto</a>
            </nav>
        </div>

        <div class="grid">
            @foreach($destinations as $destination)
                <div class="card">
                    <span class="badge">{{ $destination['category'] }}</span>
                    <h2>{{ $destination['title'] }}</h2>
                    <p><strong>Departamento:</strong> {{ $destination['department'] }}</p>
                    <p><strong>Precio:</strong> {{ $destination['price'] }}</p>
                    <a class="btn" href="{{ route('destinations.show', $destination['slug']) }}">Ver detalle</a>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
