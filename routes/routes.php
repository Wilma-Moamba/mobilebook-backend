<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ModuloController;

    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    
    Route::get('/modulos', [ModuloController::class, 'index']);
    Route::post('/modulos', [ModuloController::class, 'store']);
    Route::put('/modulos/{id}', [ModuloController::class, 'update']);
    // Route::post('/modulos', [ModuloController::class, 'store'])->middleware('role:admin');
    // Route::put('/modulos/{id}', [ModuloController::class, 'update'])->middleware('role:admin');

    Route::get('/licao/{id}/quiz', function ($id) {
        $licao = \App\Models\Licao::with('quizPerguntas')->findOrFail($id);
        return response()->json($licao->quizPerguntas);
    });

    Route::post('/licoes/{id}/quiz', [QuizPerguntaController::class, 'store']);
    Route::get('/licoes/{licao}/quiz', function($licaoId) {
    return \App\Models\QuizPergunta::where('licao_id', $licaoId)->get();
    });

