# API Liga de Futebol
## Gols Contra
O enunciado, na rota GET /api/classificacao, pede uma contagem de gols pró e gols contra. Contudo, como cada partida tem apenas os gols que cada time fez, não dá pra contar os gols contra de cada um, pois para isso deveria haver uma contagem de gols sofridos também.

Por conta disso, considerei os gols contra como apenas sendo os gols que o time sofreu, sem necessariamente ser auto-inflingidos pelos jogadores.
