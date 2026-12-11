<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProdutoResource;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoApiController extends Controller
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

        $produtos = $consulta->orderBy('nome')->paginate(10);

        return ProdutoResource::collection($produtos);
    }

    public function show(string $id)
    {
        $produto = Produto::findOrFail($id);

        return new ProdutoResource($produto);
    }
}