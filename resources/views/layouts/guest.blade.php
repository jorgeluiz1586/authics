<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Authics</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        body { background: #ffffff; }
        .gradient-text { background: linear-gradient(135deg, #98b5fb, #b9affa); background-clip: text; -webkit-background-clip: text; color: transparent; }
        .card-hover { transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1); }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(152, 181, 251, 0.2); }
        .shake { animation: shake 0.4s ease-in-out 0s 2; }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
        .fade-up { animation: fadeUp 0.3s ease-out; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        {{ $styles ?? '' }}
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased" {{ $bodyAttributes ?? '' }}>
    <div class="min-h-screen flex flex-col">
        {{ $slot }}
    </div>
    {{ $scripts ?? '' }}
</body>
</html>
