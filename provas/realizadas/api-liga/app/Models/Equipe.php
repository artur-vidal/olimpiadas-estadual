<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipe extends Model
{
    public $timestamps = false;

    public function partidasMandante(): HasMany
    {
        return $this->hasMany(Partida::class, 'mandante_id');
    }

    public function partidasVisitante(): HasMany
    {
        return $this->hasMany(Partida::class, 'visitante_id');
    }

    public function partidas(): Collection
    {
        return $this->partidasMandante->merge($this->partidasVisitante);
    }

    public function vitorias(): ?Collection
    {
        return $this->partidas()->where('vencedor.id', $this->id);
    }

    public function derrotas(): ?Collection
    {
        return $this->partidas()->where('vencedor.id', '!=', $this->id)->whereNotNull('vencedor');
    }

    public function contagemEmpates(): int
    {
        return $this->partidas()->whereNull('vencedor')->count();
    }

    public function gols(): int
    {
        $golsComoMandante = $this->partidas()->where('mandante_id', $this->id)->sum('gols_mandante');
        $golsComoVisitante = $this->partidas()->where('visitante_id', $this->id)->sum('gols_visitante');
        return $golsComoMandante + $golsComoVisitante;
    }

    public function golsContra(): int
    {
        $golsContraComoMandante = $this->partidas()->where('mandante_id', $this->id)->sum('gols_visitante');
        $golsContraComoVisitante = $this->partidas()->where('visitante_id', $this->id)->sum('gols_mandante');
        return $golsContraComoMandante + $golsContraComoVisitante;
    }
}
