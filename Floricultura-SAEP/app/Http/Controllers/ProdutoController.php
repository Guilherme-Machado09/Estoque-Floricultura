<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        $query = Produto::query();

        /*if ($request->filled('filtro') && $request->filtro == 'baixo') {
            $query->where('quantidade', '<=', 5);
        }
        */
        $produtos = $query->orderBy('nome', 'asc')->get();
        
        return view('produtos.index', compact('produtos'));
    }
    public function create()
    {
        return view('produtos.create');
    }


    public function store(Request $request)
    {
        $request->validate([

            'nome' => 'required|string|max:120',
            'fornecedor' => 'required|string|max:120',
            'tipo' => 'required|string|max:100',
            'categoria' => 'required|string|max:150',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'caractesp' => 'nullable|string|max:255',
            'quantidade' => 'required|integer|min:0',

        ]);

        Produto::create($request->all());

         return redirect()->route('produtos.index')->with('success', 'Produto cadastrado com sucesso!');
    }


    public function show(Produto $produto)
    {
        // inutil :/
    }


    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }


    public function update(Request $request, Produto $produto)
    {
        $request->validate([

            'nome' => 'required|string|max:120',
            'fornecedor' => 'required|string|max:120',
            'tipo' => 'required|string|max:100',
            'categoria' => 'required|string|max:150',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'caractesp' => 'nullable|string|max:255',
            'quantidade' => 'required|integer|min:0',

        ]);

        $produto->update($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }


    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')->with('success', 'Produto excluído do sistema.');
    }
}
