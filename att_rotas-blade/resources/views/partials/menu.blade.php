<nav>
    <ul>
        <li><a href="{{ route('site.index') }}">Principal</a></li>

        <li><a href="{{ route('site.sobrenos') }}">Sobre Nós</a></li>

        <li><a href="{{ route('site.contato') }}">Contato</a></li>
        
        <li><a href="{{ route('site.login') }}">Login</a></li>
        <hr>
        <li><a href="{{ route('app.clientes') }}">Clientes (App)</a></li>

        <li><a href="{{ route('app.fornecedores', ['nome'=>'Tech', 'status'=>'ativo', 'categoria'=>'nacional']) }}">Fornecedores (App)</a></li>

        <li><a href="{{ route('app.produtos') }}">Produtos (App)</a></li>
    </ul>
</nav>