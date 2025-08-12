@extends('layout')
@section('content')
    <div class="w-full h-screen grid place-items-center">
        <div class="p-5 w-120 bg-white dark:bg-gray-900 h-min-100 rounded-lg flex flex-col gap-5  ">

            <form action="{{ route('categorias.store') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <label class="font-bold text-2xl dark:text-white text-cyan-950" for="task">Añadir Categoria Nueva</label>
                <div class="flex gap-4">
                    <input
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-4 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        type="text" name="nombre" id="nombre">
                    <button
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg cursor-pointer text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800""
                        type="submit">Añadir</button>
                </div>
            </form>



            <div class="flex flex-col gap-4">
                <div class="w-full">

                    <ul class="flex dark:text-white text-cyan-950 flex-col gap-5 font-bold">
                        @foreach ($categorias as $categoria)
                            <li class="flex items-center justify-between">

                                <p class="text-[18px]">{{ $categoria->nombre }}</p>

                                <div class="flex items-center justify-between">

                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar esta categoria?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class=" cursor-pointer font-medium text-red-600 dark:text-red-500 ">
                                            <img class="cursor-pointer" src="delete.png" alt="">
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach

                    </ul>
                    {{-- <div class="mt-4">
                        {{ $categoria->links('pagination::tailwind') }}
                    </div> --}}
                </div>
            </div>
        @endsection
