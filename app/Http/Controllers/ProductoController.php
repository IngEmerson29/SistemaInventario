<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Requests\Productos\CreateProductosRequest;
use App\Http\Requests\Productos\UpdateProductosRequest;
use App\Models\Categoria;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::orderBy('nombre')->paginate(3);

        return view('productos.productos', [
            'productos' => $productos
        ]);
        // --- IGNORE ---
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        return view('productos.crearProducto', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductosRequest $request)
    {

        // Crear producto solo con los campos de producto
        $producto = Producto::create($request->only(['nombre', 'descripcion', 'stock', 'precio']));

        // Asociar categorías si vienen en el request
        if ($request->filled('categorias')) {
            $producto->categorias()->sync($request->categorias);
        }

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        return view('productos.editarProducto', compact('producto', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreateProductosRequest $request, Producto $producto)
    {
        // Actualiza los campos básicos
        $producto->update($request->only(['nombre', 'descripcion', 'stock', 'precio']));

        // Sincroniza categorías: si vienen, las asigna; si no, las quita
        if ($request->filled('categorias')) {
            $producto->categorias()->sync($request->categorias);
        } else {
            $producto->categorias()->sync([]); // remueve cualquier relación anterior
        }

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete(); // elimina y limpia pivote por cascada
        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
