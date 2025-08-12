<?php

namespace App\Http\Controllers;

use App\Http\Requests\Productos\UpdateProductosRequest;
use App\Http\Requests\Usuario\crearUsuario;
use App\Http\Requests\Usuario\updateUsuario;
use Illuminate\Http\Request;
use App\Models\User; // Asegúrate de que el modelo User esté correctamente importado
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $usuarios = User::orderBy('name')->paginate(3);

        return view('usuarios.usuarios', [
            'usuarios' => $usuarios,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('usuarios.crearUsuario'); // Asegúrate de tener una vista usuarios.create
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(crearUsuario $request)
    {
        $data = $request->validated();

        // Hashear contraseña obligatoria en creación
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $usuario)
    {
        return view('usuarios.editarUsuario', ['usuario' => $usuario]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateUsuario $request, User $usuario)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // no sobreescribir si viene vacío
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
