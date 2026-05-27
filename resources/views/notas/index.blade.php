@extends('layouts.app')
@section('title', 'Mis Notas')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-2xl font-bold">Mis Notas</h1>
</div>

@if($notas->isEmpty())
  <p class="text-slate-500 italic">No hay notas aún. ¡Crea la primera!</p>
@else
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($notas as $nota)
      <div class="bg-white rounded shadow-sm p-4 flex flex-col gap-2">
        <div class="flex items-center gap-2">
          @if($nota->fijada)
            <span class="text-amber-500 text-xs font-bold">📌 FIJADA</span>
          @endif
          <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $nota->categoria }}</span>
        </div>
        <h2 class="font-semibold text-slate-900">{{ $nota->titulo }}</h2>
        <p class="text-slate-600 text-sm line-clamp-2">{{ $nota->contenido }}</p>
        <div class="flex gap-2 mt-auto pt-2 text-sm">
          <a href="{{ route('notas.show', $nota) }}" class="text-blue-600 hover:underline">Ver</a>
          <a href="{{ route('notas.edit', $nota) }}" class="text-amber-600 hover:underline">Editar</a>
          <form action="{{ route('notas.destroy', $nota) }}" method="POST" class="ml-auto"
                onsubmit="return confirm('¿Seguro que deseas eliminar esta nota?')">
            @csrf @method('DELETE')
            <button class="text-red-600 hover:underline">Eliminar</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-6">{{ $notas->links() }}</div>
@endif
@endsection