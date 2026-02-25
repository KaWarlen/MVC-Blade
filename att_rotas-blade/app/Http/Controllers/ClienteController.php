<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index() {
        
        $clientes = [
            ['nome' => 'João Silva', 'cidade' => 'Joazeiro do Norte'],
            ['nome' => 'Maria Oliveira', 'cidade' => 'Londres'],
            ['nome' => 'Pedro Santos', 'cidade' => 'Rio Grande do Sul'],
            ['nome' => 'Ana Costa', 'cidade' => 'Narnia']
        ];

        return view('app.clientes', compact('clientes'));
    }
}
