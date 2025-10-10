<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    protected $fillable = ['nome', 'visao_geral'];

    public function unidades()
    {
        return $this->hasMany(Unidade::class);
    }
}
