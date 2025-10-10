<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Modulo;
use App\Models\Unidade;
use App\Models\Licao;
use Illuminate\Http\Request;

class ModuloController extends Controller
{
    public function index()
    {
        return Modulo::with('unidades.licoes')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'visao_geral' => 'nullable|string',
            'unidades' => 'required|array|min:1',
        ]);

        $modulo = Modulo::create([
            'nome' => $request->nome,
            'visao_geral' => $request->visao_geral,
        ]);

        foreach ($request->unidades as $unidadeData) {
            $unidade = $modulo->unidades()->create([
                'nome' => $unidadeData['nome'],
            ]);

            foreach ($unidadeData['licoes'] as $licaoData) {

                  \Log::info('Conteúdo da lição:', ['conteudo' => $licaoData['conteudo']]);

            $unidade->licoes()->create([
                'titulo' => $licaoData['titulo'],
                'conteudo' => $licaoData['conteudo'], 
                // 'content' => $licaoData['conteudo'], 
            ]);

            }
        }

        return response()->json($modulo->load('unidades.licoes'), 201);
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'nome' => 'required|string',
        'visao_geral' => 'nullable|string',
        'unidades' => 'required|array|min:1',
    ]);

    $modulo = Modulo::findOrFail($id);
    $modulo->update([
        'nome' => $request->nome,
        'visao_geral' => $request->visao_geral,
    ]);

    // Apaga unidades e lições antigas
    foreach ($modulo->unidades as $unidade) {
        $unidade->licoes()->delete();
    }
    $modulo->unidades()->delete();

    // Cria novas unidades e lições
    foreach ($request->unidades as $unidadeData) {
        $unidade = $modulo->unidades()->create([
            'nome' => $unidadeData['nome'],
        ]);

        foreach ($unidadeData['licoes'] as $licaoData) {
            $unidade->licoes()->create([
                'titulo' => $licaoData['titulo'],
                'conteudo' => $licaoData['conteudo'],
            ]);
        }
    }

    return response()->json($modulo->load('unidades.licoes'));
}



}
