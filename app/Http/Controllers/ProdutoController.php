<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    // Lista produtos com busca e ordenação
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $produtos = Produto::when($busca, function($query, $busca) {
            return $query->where('nome', 'like', "%$busca%");
        })
        ->orderBy('nome')
        ->get();

        return view('produtos.index', compact('produtos', 'busca'));
    }

    // Exibe formulário de criação
    public function create()
    {
        return view('produtos.create');
    }

    // Salva novo produto
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:255',
            'preco' => 'required|numeric',
            'descricao' => 'nullable|max:500',
        ]);

        Produto::create($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto cadastrado com sucesso!');
    }

    // Exibe formulário de edição
    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    // Atualiza produto
    public function update(Request $request, Produto $produto)
    {
        $request->validate([
            'nome' => 'required|max:255',
            'preco' => 'required|numeric',
            'descricao' => 'nullable|max:500',
        ]);

        $produto->update($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    // Remove produto
    public function destroy(Produto $produto)
    {
        $produto->delete();

        return redirect()->route('produtos.index')->with('success', 'Produto removido com sucesso!');
    }
}
