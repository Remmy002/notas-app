<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Inicio') — Notas App</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

  <nav class="bg-slate-900 text-white px-6 py-3 flex items-center justify-between">
    <a href="{{ route('notas.index') }}" class="font-bold text-lg">📓 Notas App</a>
    <a href="{{ route('notas.create') }}" class="bg-amber-500 hover:bg-amber-600 px-3 py-1 rounded text-sm">+ Nueva nota</a>
  </nav>

  @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-800 px-4 py-3 m-4 rounded">
      {{ session('success') }}
    </div>
  @endif

  <main class="container mx-auto px-4 py-8 flex-grow">
    @yield('content')
  </main>

  <footer class="bg-slate-900 text-slate-400 text-center py-4 text-sm mt-8">
    &copy; {{ date('Y') }} UATF — INF560 Desarrollo Web Backend
  </footer>
</body>
</html>