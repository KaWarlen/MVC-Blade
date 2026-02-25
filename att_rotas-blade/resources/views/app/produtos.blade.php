@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
    <h1>Consulta de Produtos</h1>

    @if(isset($nome) && isset($preco))
        <div style="border: 1px solid #ccc; padding: 10px;">
            <h3>Produto Encontrado:</h3>
            <p>Nome: {{ $nome }}</p>
            <p>Preço: R$ {{ number_format($preco, 2, ',', '.') }}</p>
        </div>
    @else
        <p style="color: gray;">Nenhum produto selecionado. Digite na URL o produto que quer, ex: /app/produtos/camisaflamengo/50</p>
    @endif
@endsection