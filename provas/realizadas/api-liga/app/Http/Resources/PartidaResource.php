<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartidaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mandante_id' => $this->mandante_id,
            'visitante_id' => $this->visitante_id,
            'gols_mandante' => $this->gols_mandante,
            'gols_visitante' => $this->gols_visitante,
        ];
    }
}
