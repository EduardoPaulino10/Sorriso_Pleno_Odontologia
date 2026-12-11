<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agendamento extends Model
{
    protected $fillable = [
        'paciente_id',
        'data',
        'horario_inicio',
        'horario_fim',
        'cadeira',
        'valor_total',
        'status'
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'agendamento_produto')
            ->withPivot('quantidade', 'preco');
    }
}