<?php

namespace App\Http\Controllers;

use App\Services\ColombiaService;

class ColombiaController extends Controller
{
    public function index(ColombiaService $colombia)
    {
        $departamentos = $colombia->departamentos();

        return view('colombia.index', compact('departamentos'));
    }
}