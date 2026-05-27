@extends('layouts.app')
@section('title', $nota->titulo)

@section('content')
<div class="max-w-2xl mx-auto">
  <a href="{{ route('notas.index') }}" class="text-sm text-slate-500 hover:text-slate-800 mb-4 inline-block">← Volver</a>

  <div class="bg-white rounded shadow-sm p-6">
    <div class="flex items-center gap-2 mb-3">
      <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $nota->categoria }}</span>
      @if($nota->fijada)
        <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded">📌 Fijada</span>
      @endif
    </div>
    <h1 class="text-2xl font-bold mb-4">{{ $nota->titulo }}</h1>
    <p class="text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $nota->contenido }}</p>
    <p class="text-slate-400 text-xs mt-6">Creada: {{ $nota->created_at->format('d/m/Y H:i') }}</p>
  </div>

  <div class="flex gap-3 mt-4">
    <a href="{{ route('notas.edit', $nota) }}" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded text-sm">Editar</a>
    <form action="{{ route('notas.destroy', $nota) }}" method="POST"
          onsubmit="return confirm('¿Eliminar esta nota?')">
      @csrf @method('DELETE')
      <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">Eliminar</button>
    </form>
  </div>
</div>
@endsection