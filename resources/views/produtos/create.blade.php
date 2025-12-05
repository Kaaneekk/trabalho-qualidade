@extends('layouts.app')

@section('content')
<div class="card shadow-lg">
    <div class="card-header bg-success text-white fw-bold">
        ➕ Cadastrar Produto
    </div>
    <div class="card-body">

        @if($errors->any())
        <div class="alert alert-danger">
            <strong>Erro:</strong> Preencha os campos corretamente.
        </div>
        @endif

        <form action="{{ route('produtos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="2"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="number" step="0.01" name="preco" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Quantidade</label>
                <input type="number" name="quantidade" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="{{ route('produtos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
