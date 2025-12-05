@extends('layouts.app')

@section('content')
<div class="card shadow-lg">
    <div class="card-header bg-warning text-dark fw-bold">
        ✏️ Editar Produto — {{ $produto->nome }}
    </div>

    <div class="card-body">

        @if($errors->any())
        <div class="alert alert-danger">
            <strong>⚠️ Atenção:</strong> Existem erros no formulário. Corrija e tente novamente.
        </div>
        @endif

        <form action="{{ route('produtos.update', $produto) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nome do Produto</label>
                <input type="text" name="nome" value="{{ $produto->nome }}" class="form-control border-warning" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Descrição</label>
                <textarea name="descricao" class="form-control border-warning" rows="2" required>{{ $produto->descricao }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Preço</label>
                <input type="number" step="0.01" name="preco" value="{{ $produto->preco }}" class="form-control border-warning" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Quantidade</label>
                <input type="number" name="quantidade" value="{{ $produto->quantidade }}" class="form-control border-warning" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-warning fw-bold shadow-sm">
                    💾 Atualizar
                </button>

                <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
                    ⬅ Voltar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
