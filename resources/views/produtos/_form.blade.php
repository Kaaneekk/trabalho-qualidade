@csrf

<div class="form-group mb-3">
    <label>Nome</label>
    <input type="text" name="nome" value="{{ old('nome', $produto->nome ?? '') }}" class="form-control">
</div>

<div class="form-group mb-3">
    <label>Preço</label>
    <input type="number" step="0.01" name="preco" value="{{ old('preco', $produto->preco ?? '') }}" class="form-control">
</div>

<div class="form-group mb-3">
    <label>Quantidade</label>
    <input type="number" name="quantidade" value="{{ old('quantidade', $produto->quantidade ?? '') }}" class="form-control">
</div>

<button type="submit" class="btn btn-primary">Salvar</button>
<a href="{{ route('produtos.index') }}" class="btn btn-secondary">Cancelar</a>
