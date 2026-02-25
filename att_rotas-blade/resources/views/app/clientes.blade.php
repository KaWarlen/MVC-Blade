@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <h1>Lista de Clientes</h1>
    
    @if(count($clientes) > 0)
        <ul>
            @foreach($clientes as $cliente)
                <li>
                    {{ $loop->iteration }} - {{ $cliente['nome'] }} ({{ $cliente['cidade'] }})
                </li>
            @endforeach
        </ul>
    @else
        <p>Não existem clientes cadastrados.</p>
    @endif
@endsection