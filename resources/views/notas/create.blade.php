@extends('layouts.app')
@section('title', 'Nueva Nota')

@section('content')
<div class="max-w-2xl mx-auto">
  <h1 class="text-2xl font-bold mb-6">Nueva Nota</h1>

  <form action="{{ route('notas.store') }}" method="POST" class="bg-white rounded shadow-sm p-6 space-y-4">
    @csrf

    <div>
      <label class="block text-sm font-medium mb-1">Título</label>
      <input type="text" name="titulo" value="{{ old('titulo') }}"
             class="w-full border rounded px-3 py-2 @error('titulo') border-red-500 @enderror">
      @error('titulo') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Contenido</label>
      <textarea name="contenido" rows="5"
                class="w-full border rounded px-3 py-2 @error('contenido') border-red-500 @enderror">{{ old('contenido') }}</textarea>
      @error('contenido') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Categoría</label>
      <select name="categoria" class="w-full border rounded px-3 py-2 @error('categoria') border-red-500 @enderror">
        <option value="">Selecciona...</option>
        @foreach(['Personal','Trabajo','Estudio','Ideas'] as $cat)
          <option value="{{ $cat }}" {{ old('categoria') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
        @endforeach
      </select>
      @error('categoria') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2">
      <input type="checkbox" name="fijada" id="fijada" value="1" {{ old('fijada') ? 'checked' : '' }}>
      <label for="fijada" class="text-sm">Fijar nota (marcar como favorita)</label>
    </div>

    <div class="flex gap-3">
      <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-800">Guardar</button>
      <a href="{{ route('notas.index') }}" class="text-slate-600 px-4 py-2 rounded border hover:bg-slate-50">Cancelar</a>
    </div>
  </form>
</div>
@endsection