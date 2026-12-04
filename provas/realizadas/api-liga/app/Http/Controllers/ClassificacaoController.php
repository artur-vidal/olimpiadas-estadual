<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use Illuminate\Http\Request;

class ClassificacaoController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $equipes = Equipe::all();
        $classificacoes = collect([]);

        $equipes->each(function (Equipe $equipe) use (&$classificacoes) {
            $novo = [];

            $novo['equipe_id'] = $equipe->id;
            $novo['nome'] = $equipe->nome;

            $novo['jogos'] = $equipe->partidas()->count();

            $novo['vitorias'] = $equipe->vitorias()->count();
            $novo['derrotas'] = $equipe->derrotas()->count();
            $novo['empates'] = $equipe->contagemEmpates();

            $novo['gols_pro'] = $equipe->gols();
            $novo['gols_contra'] = $equipe->golsContra();
            $novo['saldo_gols'] = $novo['gols_pro'] - $novo['gols_contra'];

            $novo['pontos'] = ($novo['vitorias'] * 3) + ($novo['empates']);

            $classificacoes->push($novo);
        });

        $classificacoes = $classificacoes
            ->sortByDesc('pontos')
            ->sortByDesc('saldo_gols')
            ->sortByDesc('gols_pro')
            ->sortBy('id');

        return response()->json($classificacoes);
    }
}
