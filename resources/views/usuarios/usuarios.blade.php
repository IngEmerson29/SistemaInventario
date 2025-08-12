@extends('layout')
@section('content')
    <div class="h-screen w-full px-4">
        <div class="mt-8 flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Usuarios</h2>
            <a href="{{ route('usuarios.create') }}"
               class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 
                      font-medium rounded-lg cursor-pointer text-sm px-5 py-2.5 text-center dark:bg-blue-600 
                      dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Agregar nuevo usuario
            </a>
        </div>

        @if($usuarios->isEmpty())
            <div class="mt-10 flex justify-center">
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <p class="text-gray-700 dark:text-gray-300">No hay usuarios registrados aún.</p>
                </div>
            </div>
        @else
            <div class="overflow-x-auto w-full flex flex-wrap gap-5 justify-center items-start mt-6">
                @foreach ($usuarios as $usuario)
                    <div
                        class="w-full sm:w-1/2 md:w-1/3 lg:w-1/4 max-w-sm bg-white border border-gray-200 rounded-lg shadow-sm 
                               dark:bg-gray-800 dark:border-gray-700 flex flex-col">
                        <div class="flex flex-col items-center py-8 px-4">
                            <img class="w-24 h-24 mb-4 rounded-full shadow-lg object-cover"
                                 src="{{ $usuario->avatar_url ?? asset('profile.png') }}"
                                 alt="Foto de {{ $usuario->name }}" />
                            <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white">{{ $usuario->name }}</h5>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Admin</span>
                            <div class="flex mt-4 md:mt-6 gap-2">
                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-center text-white 
                                          bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none 
                                          focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                    Editar
                                </a>

                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST"
                                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="py-2 cursor-pointer px-4 text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 
                                                   hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:outline-none focus:ring-4 
                                                   focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 
                                                   dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Paginación si aplica --}}
            <div class="mt-8 flex justify-center">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>
@endsection

