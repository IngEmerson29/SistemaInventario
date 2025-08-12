@extends('layout')
@section('content')
<form method="POST" action="{{ route('productos.update', $producto) }}" class="w-[600px] mx-auto">
    @csrf
    @method('PUT')

    {{-- Nombre --}}
    <div class="mb-5">
        <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nombre</label>
        <input name="nombre" type="text" id="nombre"
            value="{{ old('nombre', $producto->nombre) }}"
            class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base 
                   focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 
                   dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('nombre') border-red-500 @enderror">
        @error('nombre')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Precio --}}
    <div class="mb-5">
        <label for="precio" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Precio</label>
        <input name="precio" type="text" id="precio"
            value="{{ old('precio', $producto->precio) }}"
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                   focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 
                   dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 
                   dark:focus:border-blue-500 @error('precio') border-red-500 @enderror">
        @error('precio')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Stock --}}
    <div class="mb-5">
        <label for="stock" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stock</label>
        <input name="stock" type="number" id="stock"
            value="{{ old('stock', $producto->stock) }}"
            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs 
                   focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 
                   dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('stock') border-red-500 @enderror">
        @error('stock')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Categorías --}}
    <div class="mb-5">
        <label for="categorias" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Categorías</label>
        <select name="categorias[]" id="categorias" multiple
            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs 
                   focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 
                   dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('categorias') border-red-500 @enderror">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ in_array($categoria->id, old('categorias', $producto->categorias->pluck('id')->toArray())) ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
        @error('categorias')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
        @error('categorias.*')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Descripción --}}
    <div class="mb-5">
        <label for="descripcion" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Descripción</label>
        <textarea name="descripcion" id="descripcion" rows="4"
            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 
                   focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 
                   dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 @error('descripcion') border-red-500 @enderror"
            placeholder="Descripción del producto...">{{ old('descripcion', $producto->descripcion) }}</textarea>
        @error('descripcion')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Submit --}}
    <button type="submit"
        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none 
               focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 
               text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
        Actualizar producto
    </button>

    @if(session('success'))
        <div class="mt-4 text-green-600">
            {{ session('success') }}
        </div>
    @endif
</form>

@endsection

