@extends('layout')

@section('content')
    <div class="overflow-x-auto min-h-screen w-full flex flex-col justify-center items-center p-4">
        <div class="w-[800px]">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl text-white font-bold">Productos</h1>
                <a href="{{ route('productos.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Agregar Producto</a>
            </div>

            <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3 align-middle">Producto</th>
                        <th scope="col" class="px-6 py-3 align-middle">Stock</th>
                        <th scope="col" class="px-6 py-3 align-middle">Descripción</th>
                        <th scope="col" class="px-6 py-3 align-middle">Precio</th>
                        <th scope="col" class="px-6 py-3 align-middle">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productos as $producto)
                        <tr
                            class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                            <th scope="row" class="px-6 py-4 align-middle font-medium whitespace-nowrap">
                                {{ $producto->nombre }}
                            </th>
                            <td class="px-6 py-4 align-middle">
                                {{ $producto->stock }}
                            </td>
                            <td class="px-6 py-4 align-middle">
                                {{ $producto->descripcion }}
                            </td>
                            <td class="px-6 py-4 align-middle">
                                ${{ $producto->precio }}
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <div class="flex items-center justify-center gap-4">
                                    <a href="{{ route('productos.edit', $producto) }}"
                                        class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Editar</a>
                                    <form action="{{ route('productos.destroy', $producto) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar este producto?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class=" cursor-pointer font-medium text-red-600 dark:text-red-500 hover:underline">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8 flex justify-center">
            {{ $productos->links() }}
        </div>
    </div>
@endsection
