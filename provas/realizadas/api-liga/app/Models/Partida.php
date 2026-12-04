<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partida extends Model
{
    protected $guarded = ['id'];

    public function mandante(): BelongsTo
    {
        return $this->belongsTo(Equipe::class, 'mandante_id');
    }

    public function visitante(): BelongsTo
    {
        return $this->belongsTo(Equipe::class, 'visitante_id');
    }

    public function vencedor(): Attribute
    {
        return Attribute::make(
            get: fn() => match(true) {
                $this->gols_mandante > $this->gols_visitante => $this->mandante,
                $this->gols_mandante < $this->gols_visitante => $this->visitante,
                default => null
            }
        );
    }
}
