<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizPergunta;

class QuizPerguntaController extends Controller
{
    public function store(Request $request, $licaoId)
    {
        $request->validate([
            'tipo' => 'required|string|in:multipla,dissertativa',
            'pergunta' => 'required|string',
            'opcoes' => 'nullable|array',
            'resposta_correta' => 'nullable|string',
            'resposta_modelo' => 'nullable|string',
        ]);

        $pergunta = new QuizPergunta();
        $pergunta->licao_id = $licaoId;
        $pergunta->tipo = $request->tipo;
        $pergunta->pergunta = $request->pergunta;
        $pergunta->opcoes = $request->opcoes ? json_encode($request->opcoes) : null;
        $pergunta->resposta_correta = $request->resposta_correta;
        $pergunta->resposta_modelo = $request->resposta_modelo;
        $pergunta->save();

        return response()->json(['message' => 'Pergunta criada com sucesso!'], 201);
    }
}
