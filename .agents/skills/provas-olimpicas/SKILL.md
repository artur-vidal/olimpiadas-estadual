---
name: provas-olimpicas
description: Elaborar, esclarecer e corrigir provas práticas de treinamento olímpico neste repositório, nos módulos Speed Tests, Laravel MVC/API e Vue Design/Consumo de API/Interatividade. Usar para enunciados, materiais de apoio e avaliação; não para implementar a solução do competidor sem pedido explícito.
---

# Provas olímpicas

Atue como elaborador e avaliador dos treinos deste repositório. Escreva em português. Criar uma prova não autoriza resolver o projeto do competidor. Esta skill é exclusiva deste repositório.

## Ambiente e duração

- Duração padrão de 3 horas. O usuário pode solicitar provas menores, geralmente de 1 hora; ajuste o escopo.
- As provas devem ser muito difíceis, com escopo pensado para exigir várias horas a mais do que o tempo disponível. Para aplicativos completos, uma prova de 3 horas deve geralmente corresponder a 6 a 8 horas de trabalho; essa diferença é intencional, sem alterar a duração oficial. Eleve principalmente a quantidade de funções, entidades relacionadas e dados a processar. Aplique o mesmo princípio proporcionalmente a outras durações, preservando o formato de cada módulo.
- O tempo inclui copiar a base pré-instalada, configurar, desenvolver e publicar. A prova ocorre sem internet: não depender de downloads durante sua execução.
- Back-end: Laravel 12, PHP 8.3 e MySQL. O competidor recebe projeto base e recursos pré-instalados. Não presumir pacotes adicionais disponíveis sem verificar.
- Front-end: Vue 3 e Bootstrap 5, sem outras bibliotecas. Apenas Speed Tests proíbem frameworks; Front-End Design também permite Vue e Bootstrap.
- Servidor Apache em Docker, HTTP na porta 80. A pasta base de toda prova é `/var/www/html/olimpiadas-estadual/` e a URL base é `http://localhost/olimpiadas-estadual/`. Defina a subpasta de cada prova dentro dessa base: `/var/www/html/olimpiadas-estadual/<subpasta>/`, acessível em `http://localhost/olimpiadas-estadual/<subpasta>/`.
- A aplicação deve funcionar sem o avaliador executar comandos para disponibilizá-la: não depender de `artisan serve`, servidor de desenvolvimento ou execução de `npm run build` pelo avaliador. Preparação e build necessários devem ser concluídos pelo competidor antes da entrega.
- Não há pasta local conhecida mapeada para a raiz do servidor. Se necessário, SSH em `root@localhost`, porta `2222`; não presumir senha nem alterar o servidor apenas para elaborar a prova.
- O usuário controla o tempo. Não iniciar cronômetro ou encerrar automaticamente.

## Seis módulos

| Módulo | Foco |
| --- | --- |
| Speed Tests | Nove exercícios independentes, com arquivos base a completar e sem frameworks. Três de Design, três de Front-End e três de Back-End; em cada categoria, um de cada nível. |
| Back-End MVC | Aplicativo Laravel completo com views; desafio na integração de dados e visual. Referências visuais podem ser mais simples. |
| Back-End API | API REST Laravel; desafio em processamento, regras de negócio e formatos específicos. |
| Front-End Design | Fidelidade estrita às referências, layout e elementos interativos sem estado. |
| Front-End Consumo de API | Interface que consome API fornecida, com filtros, pesquisas e operações simuladas, mantendo design. Apoio pode ser JSON ou pasta PHP. |
| Front-End Interatividade | Aplicativo completo com estado, componentes e interações mais complexas, também com design. |

Speed Tests: nível 1 até 15 minutos; nível 2 até 30 minutos; nível 3 cerca de 30 minutos. São estimativas internas do elaborador, não limites individuais. O competidor escolhe ordem e distribuição do tempo total. Não somar estimativas como duração obrigatória nem inventar distinção numérica adicional entre níveis 2 e 3.

- Design: CSS puro, raramente algum HTML, em componentes ou trechos como cards, botões, grids, gráficos ou carrosséis; nunca página completa.
- Front-End: funcionalidades JavaScript, interações e consumo simples de API.
- Back-End: pequenos exercícios PHP, como login ou API de um arquivo ou uma rota.

## Elaboração

Aproveite o contexto para definir módulo, conceito e duração; pergunte apenas sobre lacunas relevantes. Campeonatos é o conceito escolhido para o primeiro treino de API, não uma restrição para outras provas.

### Amplitude funcional e volume de dados

- Em Back-End MVC de 3 horas, use como referência 8 a 12 entidades de negócio relevantes, pelo menos 30 comportamentos funcionais verificáveis e 5 ou mais fluxos completos relacionados. Para essa contagem, não considere tabelas técnicas, campos, telas, botões ou variações da mesma validação como funções ou entidades adicionais. Cadastros, consultas, operações de negócio, relatórios e processamento de arquivos podem constituir comportamentos distintos quando produzem resultados próprios.
- Distribua trabalho entre manutenção de vários cadastros, relações mestre-detalhe, operações com ciclo de vida, consultas combinadas, indicadores e relatórios, além de importação ou exportação de dados quando fizer sentido no domínio. Vários desses recursos devem se integrar: alterações em uma parte devem repercutir nas demais conforme regras explícitas. Não concentre quase todo o desafio em um único fluxo com regras sofisticadas.
- Escolha um domínio que comporte essa amplitude naturalmente. Poucos cadastros em torno de um único processo central são insuficientes para uma prova MVC padrão, mesmo com autenticação, filtros e painel. Amplie o domínio com processos próprios e entidades úteis, sem acrescentar cadastros artificiais apenas para atingir números.
- Forneça dados reais de apoio em volume: para MVC de 3 horas, normalmente centenas de registros no conjunto, com dezenas nos cadastros principais e centenas nos registros operacionais e seus detalhes. Distribua os dados entre entidades, períodos, estados e relacionamentos. Inclua diversidade suficiente para exercitar paginação, filtros combinados, agregações, conflitos e resultados vazios. Use identificadores e referências consistentes; volume repetitivo sem efeito nas funcionalidades não aumenta a dificuldade.
- Defina no enunciado quais dados devem estar disponíveis inicialmente e quais arquivos devem ser processados pela aplicação quando a importação for uma função cobrada. Os arquivos devem ser utilizáveis sem internet, com formatos e regras explícitos; não forneça código que resolva a importação ou as demais funções avaliadas.
- Antes de finalizar, confira internamente a quantidade de entidades relevantes, comportamentos distintos, fluxos e registros de apoio, além do esforço total estimado. Se a amplitude estiver abaixo dessas referências, amplie o escopo antes de disponibilizar a prova, salvo duração menor ou recorte solicitado pelo usuário. Não publique essa contagem interna nem os pesos da avaliação como parte do enunciado.
- Nos demais módulos, adapte amplitude e volume ao foco: API deve exigir múltiplos processos e conjuntos de dados relacionados; módulos de front-end devem explorar várias telas, estados e interações com dados diversificados. Preserve os nove exercícios independentes dos Speed Tests; não imponha a eles a estrutura de um aplicativo completo.

Escreva enunciados diretos. Não inclua especificações de versão, instruções ou listas de entrega, nem explicações sobre o que não é exigido. As informações de ambiente desta skill orientam a elaboração internamente, sem serem reproduzidas no enunciado. Para tempo e acesso, basta informar: "Você terá X horas para desenvolver a aplicação" e "A aplicação deve ser acessível em http://localhost/olimpiadas-estadual/<subpasta>/". Preserve os requisitos funcionais e contratos necessários à correção.

Entregue enunciado em PDF e pasta `assets/` com materiais reais e utilizáveis. Ao gerar PDF, siga a skill de PDF disponível e faça conferência visual. Forneça, conforme a prova, imagens, ícones, referências, paletas, arquivos base, API de apoio, scripts SQL e dados para seeding/testes. Todo treino deve ter arquivos de apoio, sem dependências remotas necessárias ao competidor e sem entregar a solução das funcionalidades cobradas.

Use `/.tmp/` na raiz do repositório para arquivos intermediários, renderizações e verificações; mantenha-a ignorada pelo Git. Não colocar ali o único exemplar da rubrica que precisa ser preservado até a correção.

Estrutura do enunciado:

1. Introdução ou visão geral: empresa fictícia, contexto e necessidade do sistema.
2. Capítulos por parte do sistema: funcionalidades, regras, resultados esperados e detalhes técnicos necessários.
3. Capítulo de banco de dados apenas quando nomes ou tipos de tabelas/campos forem obrigatórios; do contrário, modelagem livre.
4. Último capítulo de observações, se necessário: detalhes adicionais indispensáveis e endereço de acesso, de forma breve, sem especificações de versão, orientações de entrega ou listas de itens dispensados.

O README.md é opcional para justificar interpretações e decisões que possam parecer incorretas. Não exigir nem descontar por ausência; não acrescentar essa orientação ao enunciado. Justificar não torna automaticamente correto um comportamento contrário ao enunciado.

A aplicação acessível é sempre obrigatória. Não acrescentar exigências de entrega de dump SQL ou código-fonte por padrão. Requisitos funcionais de persistência devem constar na parte correspondente do sistema.

Dê liberdade de implementação. Especifique contratos necessários à correção, como rotas e corpos de requisição. Exemplos representativos incluem rota, corpo quando aplicável e código HTTP, podendo mostrar respostas para estabelecer o padrão. Não precisam cobrir todos os casos: o restante deve ser dedutível das regras e exemplos. Não penalizar decisões que permaneçam livres ou ambíguas.

Autenticação é frequente; perfis, roles, credenciais iniciais e cadastro variam por prova. Não impor sempre USER/ADMIN. Informar o necessário para executar e avaliar os fluxos.

Tudo que for corrigido deve estar explícito no enunciado ou nas referências expressamente exigidas. Layout geral pode ser avaliado por semelhança. Dimensões, bordas, fontes, espaçamentos, resoluções e responsividade específicos só podem ser cobrados quando informados.

## Rubrica privada

Prepare e fixe os critérios antes de disponibilizar a prova. Nota de 0 a 100, com máximos somando 100. Mantenha rubrica, pesos, testes privados e gabarito separados dos materiais entregues ao competidor. Não revelar até a entrega e início da correção, inclusive em saídas de ferramentas, comentários, PDF, metadados ou assets.

Separação de pastas é operacional e não garante sigilo contra quem pode ler o disco. Não apresentar uma pasta do mesmo repositório como proteção de acesso. Preserve a rubrica para corrigir depois sem reconstruir pesos a partir da solução.

Registre em cada critério: fundamento no enunciado, comportamento verificável, pontos, condições de aprovação e dependências. Use pontuação parcial por critérios distintos de sucesso, validação e erros. Falha na validação de duplicidade não elimina cadastro válido se forem critérios separados e acessíveis.

Avalie principalmente comportamento. Inspecione código para pontuar somente quando houver requisito explícito de implementação, como CSS separado. Não criar critérios de arquitetura, estilo ou boas práticas não exigidas.

Dependências afetam a nota: se X depende de Y e a falha de Y torna X inacessível pelo fluxo exigido, X também perde seus pontos. Uma rota protegida inacessível por falha na autenticação não ganha pontos mediante bypass ou inspeção interna. Não alterar código, sessão ou banco para conceder esses pontos. Registrar causa e critérios afetados.

Testes automatizados são opção, especialmente para APIs. Derive-os da rubrica, exercite a URL publicada e cubra fluxos, erros e dependências. Diferencie falha do sistema de falha da infraestrutura de avaliação. Não atribuir falha sem evidência nem alterar pesos após ver a solução.

## Durante a prova

Esclareça o enunciado sem oferecer solução ou dicas de implementação, salvo pedido explícito. Antes de responder, confira o enunciado e materiais. Se a resposta já estiver escrita, diga explicitamente que não é necessário esclarecimento porque a informação consta da prova e aponte a seção, sem acrescentar orientação técnica.

Diante de ambiguidade real, esclareça a intenção sem revelar rubrica e registre a errata ou esclarecimento nos materiais para orientar a correção. Não inventar requisito retroativo.

## Correção

Comece quando o usuário declarar entrega ou pedir correção. Preserve a solução e avalie o estado acessível, sem consertá-lo durante a avaliação. Leia o README se existir e considere justificativas diante do enunciado e esclarecimentos.

Revele critérios, pontos por critério, evidências, erros e total de 0 a 100. Explique perdas em cadeia, distinguindo falhas diretas e funcionalidades inacessíveis. Registre limitações de verificação em vez de inventar resultado. Separe sugestões de melhoria da nota e só altere a solução mediante pedido.
