# 🚀 Mini Sistema MVC - Laravel

Este projeto é uma aplicação desenvolvida em **PHP com o framework Laravel**, criada com o objetivo de aplicar e consolidar os conceitos fundamentais da arquitetura MVC (Model-View-Controller) e do motor de templates Blade.

## 📋 Funcionalidades e Requisitos Atendidos

O projeto foi construído seguindo rigorosamente os seguintes critérios técnicos:

- **Organização de Rotas:** Separação lógica entre rotas públicas e rotas da aplicação.
- **Grupo de Rotas com Prefixo:** Utilização de `Route::prefix('app')` para agrupar as rotas restritas do sistema (Clientes, Fornecedores e Produtos).
- **Nomenclatura de Rotas:** Todas as rotas possuem nomes definidos através do método `->name()`, facilitando a manutenção e a geração de links no Blade.
- **Arquitetura MVC:** Fluxo de dados estruturado corretamente (Rota -> Controller -> View).
- **Motor de Templates Blade:**
  - `Layouts` e herança de páginas utilizando `@extends`.
  - Reutilização de blocos de código (como menus) através de `@include`.
  - Estruturas de decisão lógicas com `@if`, `@elseif` e `@else` (ex: validação de status de fornecedores e produtos opcionais).
  - Estruturas de repetição com `@foreach` (ex: listagem de clientes).
- **Parâmetros de Rota:** Envio e recepção de parâmetros obrigatórios e opcionais via URL.

## 🛠️ Tecnologias Utilizadas

- **PHP** (8.4+)
- **Laravel** (12.x)
- **HTML5 / CSS3** (Estrutura base das views)

## 📁 Estrutura Principal do Código

As principais alterações deste projeto podem ser encontradas nos seguintes diretórios:

- **Rotas:** `routes/web.php`
- **Controllers:** `app/Http/Controllers/`
  - `PrincipalController`, `SobreNosController`, `ContatoController`, `LoginController`
  - `ClienteController`, `FornecedorController`, `ProdutoController`
- **Views:** `resources/views/` (organizadas em pastas `layouts`, `partials`, `site` e `app`)

Nome: Kayron Warlen Belarmino Alves / S4 / ADS
Programação Web I
Data: 24/02/2026
IFCE - Campus Boa Viagem