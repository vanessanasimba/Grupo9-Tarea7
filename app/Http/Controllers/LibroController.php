<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        $libro = Libro::first(); // obtener el primer libro
        return "Hola Mundo desde la BD: " . $libro->titulo . " - Autor: " . $libro->autor;
    }
}
