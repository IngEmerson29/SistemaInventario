<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'stock',
        'precio',
        
    ];

    public const PAGINATE = 15;
    
    public function categorias()
{
    return $this->belongsToMany(Categoria::class)->withTimestamps();
}
}
