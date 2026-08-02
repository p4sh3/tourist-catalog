<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Catálogo</title>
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
            max-width: 760px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }
        .card {
            background: rgba(255,255,255,0.98);
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.1);
            border: 1px solid rgba(148, 163, 184, 0.35);
        }
        h1 {
            margin-top: 0;
            color: #0f766e;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
        }
        input, textarea {
            width: 100%;
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            font-size: 0.98rem;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.18);
        }
        textarea { resize: vertical; }
        button {
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
        }
        .alert {
            background: #ecfdf5;
            color: #065f46;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 16px;
            border: 1px solid #a7f3d0;
        }
        .error {
            color: #b91c1c;
            font-size: 14px;
            margin-top: -8px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Solicitar información</h1>
            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('destinations.contact.store') }}">
                @csrf
                <label for="name">Nombre</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name') <div class="error">{{ $message }}</div> @enderror

                <label for="email">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}">
                @error('email') <div class="error">{{ $message }}</div> @enderror

                <label for="message">Mensaje</label>
                <textarea name="message" rows="5">{{ old('message') }}</textarea>
                @error('message') <div class="error">{{ $message }}</div> @enderror

                <button type="submit">Enviar solicitud</button>
            </form>
        </div>
    </div>
</body>
</html>
