<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePartidaRequest;
use App\Models\Partida;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class PartidaController extends Controller
{
    public function index()
    {
        $partidas = Partida::all();
        return $partidas->toResourceCollection();
    }

    public function store(StorePartidaRequest $request)
    {
        $data = $request->validated();
        $p = Partida::query()->create($data);
        return $p->toResource();
    }
}
