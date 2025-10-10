<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licao extends Model
{
    protected $table = 'licoes';

    protected $fillable = ['titulo', 'conteudo', 'unidade_id'];

    public function unidade()
    {
        return $this->belongsTo(Unidade::class);
    }
    public function quizPerguntas()
    {
        return $this->hasMany(QuizPergunta::class);
    }

}
