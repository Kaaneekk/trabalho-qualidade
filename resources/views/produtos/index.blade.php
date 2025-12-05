@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">

    {{-- Mensagem de sucesso --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4 shadow text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Lista de Produtos</h1>
        <a href="{{ route('produtos.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Adicionar Produto</a>
    </div>

    {{-- Formulário de busca --}}
    <form method="GET" action="{{ route('produtos.index') }}" class="flex mb-4 gap-2">
        <input type="text" name="busca" placeholder="🔍 Buscar produto..." value="{{ $busca ?? '' }}" class="flex-grow border border-gray-300 rounded px-3 py-1 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600">Buscar</button>
    </form>

    {{-- Tabela de produtos --}}
    <table class="w-full border border-gray-300 rounded overflow-hidden shadow">
        <thead class="bg-gray-100">
            <tr>
                <th class="text-left px-4 py-2 border-b">ID</th>
                <th class="text-left px-4 py-2 border-b">Nome</th>
                <th class="text-left px-4 py-2 border-b">Preço</th>
                <th class="text-left px-4 py-2 border-b">Descrição</th>
                <th class="px-4 py-2 border-b">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produtos as $produto)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border-b">{{ $produto->id }}</td>
                    <td class="px-4 py-2 border-b">{{ $produto->nome }}</td>
                    <td class="px-4 py-2 border-b">R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                    <td class="px-4 py-2 border-b">{{ $produto->descricao }}</td>
                    <td class="px-4 py-2 border-b flex gap-2 justify-center">
                        <a href="{{ route('produtos.edit', $produto->id) }}" class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500 text-white">Editar</a>
                        <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 text-white">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">Nenhum produto encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
