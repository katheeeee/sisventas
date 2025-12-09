<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'productos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nombre',
        'categoria',
        'talla',
        'color',
        'descripcion',
        'precio',
        'stock',
        'estado'
    ];

    protected $returnType     = 'array';
    protected $useTimestamps  = false;
}
