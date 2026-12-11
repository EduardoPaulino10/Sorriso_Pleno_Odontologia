<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgendamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'paciente' => new PacienteResource(
                $this->whenLoaded('paciente')
            ),
            'data' => $this->data,
            'horario_inicio' => $this->horario_inicio,
            'horario_fim' => $this->horario_fim,
            'cadeira' => $this->cadeira,
            'valor_total' => $this->valor_total,
            'status' => $this->status,
            'produtos' => ProdutoResource::collection(
                $this->whenLoaded('produtos')
            ),
        ];
    }
}