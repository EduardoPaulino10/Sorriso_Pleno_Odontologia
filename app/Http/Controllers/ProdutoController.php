<?php
namespace App\Http\Controllers;

use App\Models\Produto;
use App\Http\Requests\ProdutoRequest;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Produto::query();

        if ($request->filled('tipo')) {
            $consulta->where('tipo', $request->tipo);
        }

        if ($request->filled('categoria')) {
            $consulta->where('categoria', $request->categoria);
        }

        if ($request->preco == 'menor') {
            $consulta->orderBy('preco', 'asc');
        } elseif ($request->preco == 'maior') {
            $consulta->orderBy('preco', 'desc');
        } else {
            $consulta->orderBy('nome');
        }

        $produtos = $consulta->paginate(10)->withQueryString();

        $categorias = Produto::select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->get();

        return view('produtos.index', compact('produtos', 'categorias'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(ProdutoRequest $request)
    {
        Produto::create($request->validated());

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Cadastro realizado com sucesso!');
    }

    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    public function update(ProdutoRequest $request, Produto $produto)
    {
        $produto->update($request->validated());

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Cadastro atualizado com sucesso!');
    }

    public function destroy(Produto $produto)
    {
        if ($produto->agendamentos()->exists()) {
            return redirect()->route('produtos.index')
                ->with('erro', 'Não é possível excluir este produto ou serviço, pois ele está vinculado a agendamentos.');
        }

        $produto->delete();

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Cadastro excluído com sucesso!');
    }
}