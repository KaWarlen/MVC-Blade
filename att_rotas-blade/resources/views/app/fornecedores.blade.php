@extends('layouts.app')

@section('title', 'Fornecedores')

@section('content')
    <h1>Fornecedor: {{ $fornecedor['nome'] }}</h1>
    <p>Categoria: {{ $fornecedor['categoria'] }}</p>
    
    <h3>Status:</h3>
    @if($fornecedor['status'] == 'ativo')
        <p style="color: green; font-weight: bold;">FORNECEDOR ATIVO</p>
    @elseif($fornecedor['status'] == 'inativo')
        <p style="color: red;">Fornecedor Indisponível</p>
    @else
        <p>Status desconhecido</p>
    @endif

@endsection