<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Disciplinas e aulas do EducaFin.
 * Cada aula possui conceito, exemplos e 10 questões de múltipla escolha.
 */
class Disciplina
{
    public static function all(): array
    {
        $out = [];

        foreach (self::dados() as $slug => $disciplina) {
            $out[$slug] = ['slug' => $slug] + $disciplina;
        }

        return $out;
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    public static function findConteudo(string $disciplinaSlug, string $conteudoSlug): ?array
    {
        $disciplina = self::find($disciplinaSlug);

        if ($disciplina === null) {
            return null;
        }

        foreach ($disciplina['conteudos'] as $conteudo) {
            if (($conteudo['slug'] ?? '') === $conteudoSlug) {
                return [
                    'disciplina' => $disciplina,
                    'conteudo' => $conteudo,
                ];
            }
        }

        return null;
    }

    /**
     * Mantém o formato que a página do quiz já utiliza.
     * Cada questão deve ter: pergunta, opções, índice da resposta e explicação.
     */
    private static function questoes(array $itens): array
    {
        $questoes = [];

        foreach ($itens as $item) {
            $questoes[] = [
                'pergunta' => $item[0],
                'opcoes' => $item[1],
                'resposta' => $item[2],
                'explicacao' => $item[3],
            ];
        }

        return $questoes;
    }

    /** Conteúdos adicionais para ampliar os cards de cada disciplina. */
    private static function conteudosAdicionais(): array
    {
        $aula = static function (string $slug, string $titulo, string $resumo, string $conceito, array $exemplos, array $quiz): array {
            return [
                'slug' => $slug,
                'titulo' => $titulo,
                'resumo' => $resumo,
                'tempo' => '6 min',
                'nivel' => 'Básico',
                'conceito' => $conceito,
                'exemplos' => $exemplos,
                'quiz' => self::questoes($quiz),
            ];
        };

        return [
            'educacao-fiscal' => [
                $aula('orcamento-publico', 'Como funciona o orçamento público', 'Veja como o planejamento define prioridades e organiza os recursos públicos.', 'O orçamento público estima quanto o governo espera arrecadar e define como os recursos poderão ser aplicados em determinado período. Ele é elaborado e aprovado conforme regras legais e deve atender às necessidades coletivas.\n\nA população pode acompanhar as etapas do orçamento, consultar informações oficiais e participar de audiências e consultas públicas. Esse acompanhamento ajuda a entender as escolhas feitas e a cobrar transparência.', ['A prefeitura planeja recursos para manutenção de escolas e unidades de saúde.', 'Moradores participam de uma audiência para apresentar prioridades do bairro.', 'Um cidadão consulta dados oficiais para acompanhar uma obra pública.'], [
                    ['O que o orçamento público organiza?', ['As despesas pessoais de cada morador.', 'A previsão de receitas e a aplicação de recursos públicos.', 'Somente os preços das lojas.', 'As notas dos estudantes.'], 1, 'O orçamento prevê receitas e organiza despesas e prioridades do poder público.'],
                    ['Como a população pode participar?', ['Acompanhando informações e participando de consultas públicas.', 'Impedindo a divulgação de gastos.', 'Definindo despesas de empresas privadas.', 'Ignorando as decisões.'], 0, 'A participação pode ocorrer por meio de consultas, audiências e acompanhamento de dados oficiais.'],
                    ['Por que acompanhar o orçamento?', ['Para substituir os serviços públicos.', 'Para conhecer prioridades e cobrar transparência.', 'Para aumentar automaticamente a arrecadação.', 'Para evitar o planejamento.'], 1, 'O acompanhamento permite conhecer as escolhas públicas e cobrar prestação de contas.'],
                ]),
                $aula('nota-fiscal-e-cidadania', 'Nota fiscal e cidadania', 'Entenda por que guardar e solicitar documentos fiscais pode ser útil.', 'A nota fiscal registra uma venda ou prestação de serviço e identifica informações da operação. Ela ajuda o consumidor a comprovar a compra e pode ser importante em trocas, garantias e reclamações.\n\nSolicitar o documento também contribui para que a operação seja registrada corretamente. A nota fiscal não garante, sozinha, a qualidade do produto, por isso é importante conferir as informações e guardar o comprovante quando necessário.', ['Guardar a nota de um aparelho pode facilitar o uso da garantia.', 'Conferir os dados da nota ajuda a identificar valores e produtos da compra.', 'O documento pode servir como comprovante em uma solicitação de troca.'], [
                    ['Para que serve a nota fiscal?', ['Registrar uma operação de compra ou serviço.', 'Garantir que todo produto nunca apresente defeito.', 'Substituir um documento pessoal.', 'Definir o preço de todos os produtos.'], 0, 'A nota registra a operação e apresenta informações sobre a compra ou serviço.'],
                    ['Por que guardar a nota de uma compra?', ['Para comprovar a operação quando necessário.', 'Para aumentar o valor do produto.', 'Para evitar conhecer a garantia.', 'Para substituir o pagamento.'], 0, 'O documento pode ajudar a comprovar a compra em situações como troca ou garantia.'],
                    ['A nota fiscal garante sozinha a qualidade do produto?', ['Sim, em qualquer situação.', 'Não; ela registra a operação, mas não elimina a necessidade de avaliar o produto.', 'Sim, desde que seja impressa.', 'Não, porque não registra compras.'], 1, 'A nota registra a operação, mas não é uma garantia de que o produto nunca terá problemas.'],
                ]),
            ],
            'impostos-e-tributos' => [
                $aula('tributos-no-consumo', 'Tributos presentes no consumo', 'Descubra como a tributação pode aparecer nos preços de produtos e serviços.', 'Alguns tributos estão relacionados à circulação e ao consumo de bens e serviços. Em muitas compras, o valor pago inclui custos e tributos previstos nas regras aplicáveis. A composição do preço pode variar conforme o produto, o serviço e a legislação.\n\nConsultar a nota fiscal e fontes oficiais ajuda a entender melhor as informações da compra. O valor de um tributo não deve ser confundido com o preço total nem com o lucro do estabelecimento.', ['A nota fiscal de uma compra pode apresentar informações tributárias.', 'Produtos diferentes podem seguir regras de tributação diferentes.', 'Comparar preços ajuda a avaliar o custo final de uma compra.'], [
                    ['O preço final de um produto pode incluir tributos?', ['Sim, conforme as regras aplicáveis.', 'Não, preços nunca incluem tributos.', 'Somente quando a compra é feita pela internet.', 'Apenas quando o produto é usado.'], 0, 'Tributos podem compor os custos relacionados à venda, conforme a legislação.'],
                    ['Onde procurar informações sobre uma compra?', ['Em documentos fiscais e fontes oficiais.', 'Somente em mensagens sem fonte.', 'Em anúncios antigos.', 'Em opiniões aleatórias.'], 0, 'A nota fiscal e fontes oficiais ajudam a consultar informações confiáveis.'],
                    ['A tributação é igual para todo produto?', ['Sim, sempre.', 'Pode variar conforme o produto, serviço e regras legais.', 'Depende apenas da cor da embalagem.', 'É definida por cada consumidor.'], 1, 'As regras podem variar conforme a natureza da operação e a legislação.'],
                ]),
                $aula('competencias-tributarias', 'Quem cobra cada tributo', 'Conheça a divisão de responsabilidades entre União, estados e municípios.', 'A Constituição distribui competências tributárias entre União, estados, Distrito Federal e municípios. Isso significa que cada ente pode instituir determinados tributos, seguindo limites e regras legais.\n\nEssa divisão ajuda a compreender por que alguns tributos estão ligados a atividades nacionais, outros a responsabilidades estaduais e outros a temas locais. A competência não significa que um ente possa cobrar qualquer tributo sem fundamento legal.', ['O IPTU é um imposto municipal relacionado a imóveis urbanos.', 'O IPVA é um imposto de competência estadual.', 'Impostos federais são instituídos pela União dentro das regras constitucionais.'], [
                    ['Quem define a competência para instituir tributos?', ['A Constituição e as leis aplicáveis.', 'Cada loja.', 'Cada consumidor individualmente.', 'Somente os bancos.'], 0, 'A Constituição distribui competências e as leis estabelecem regras para a cobrança.'],
                    ['O IPTU está relacionado principalmente a:', ['Imóveis urbanos e competência municipal.', 'Compras de alimentos e competência escolar.', 'Veículos e competência federal.', 'Contas de telefone e competência privada.'], 0, 'O IPTU é um imposto municipal relacionado à propriedade urbana.'],
                    ['Um ente público pode cobrar qualquer tributo?', ['Sim, sem limites.', 'Não; deve respeitar a competência e as regras legais.', 'Sim, se houver uma votação na escola.', 'Não; nenhum ente pode instituir tributos.'], 1, 'A cobrança deve respeitar a competência definida na Constituição e na legislação.'],
                ]),
            ],
            'orcamento-pessoal' => [
                $aula('metas-e-reserva', 'Metas financeiras e reserva', 'Aprenda a transformar objetivos em etapas de planejamento.', 'Uma meta financeira descreve algo que se deseja alcançar e pode incluir prazo e valor aproximado. Dividir um objetivo maior em etapas facilita o acompanhamento e ajuda a escolher quanto reservar sem comprometer despesas essenciais.\n\nUma reserva para imprevistos pode ajudar diante de gastos inesperados. O tamanho e a forma de organização dependem da realidade de cada pessoa ou família. O planejamento deve ser revisto quando a renda ou as despesas mudarem.', ['Separar pequenas quantias para comprar um material escolar no futuro.', 'Anotar o progresso mensal de uma meta.', 'Rever o plano se surgir uma despesa importante.'], [
                    ['O que ajuda a acompanhar uma meta?', ['Definir objetivo, prazo e etapas possíveis.', 'Evitar registrar qualquer progresso.', 'Gastar toda a renda primeiro.', 'Mudar de objetivo todos os dias.'], 0, 'Um objetivo claro e dividido em etapas facilita o acompanhamento.'],
                    ['Para que pode servir uma reserva?', ['Ajudar com despesas inesperadas.', 'Garantir lucro em qualquer situação.', 'Substituir todas as receitas.', 'Eliminar a necessidade de planejamento.'], 0, 'A reserva pode ajudar a lidar com imprevistos, de acordo com as possibilidades de cada pessoa.'],
                    ['Quando revisar o orçamento?', ['Quando receitas ou despesas mudarem.', 'Nunca.', 'Somente depois de uma compra grande.', 'Apenas uma vez na vida.'], 0, 'A revisão permite adaptar o planejamento às mudanças da realidade.'],
                ]),
                $aula('necessidades-e-desejos', 'Necessidades, desejos e escolhas', 'Compare prioridades e planeje compras com mais consciência.', 'Necessidades são itens importantes para o bem-estar e a rotina, enquanto desejos representam vontades que podem variar de pessoa para pessoa. Essa distinção não serve para julgar escolhas: ela ajuda a decidir prioridades de acordo com os recursos disponíveis.\n\nAntes de comprar, pode ser útil comparar preços, verificar se o item cabe no orçamento e pensar se a compra pode esperar. Conversar em família também ajuda quando a decisão envolve recursos compartilhados.', ['Comparar opções antes de comprar um material necessário.', 'Planejar uma compra desejada para outro mês.', 'Verificar o orçamento antes de assumir uma parcela.'], [
                    ['O que ajuda a priorizar uma compra?', ['Considerar necessidade, prazo e orçamento disponível.', 'Escolher sempre o item mais caro.', 'Ignorar as despesas já previstas.', 'Comprar sem comparar.'], 0, 'Avaliar a prioridade e o orçamento ajuda a tomar uma decisão mais consciente.'],
                    ['Desejos são iguais para todas as pessoas?', ['Sim, sempre.', 'Não; podem variar conforme cada pessoa.', 'Sim, porque todos têm a mesma renda.', 'Não, porque desejos não existem.'], 1, 'Preferências e objetivos podem variar de pessoa para pessoa.'],
                    ['O que fazer antes de assumir uma parcela?', ['Verificar se ela cabe no orçamento.', 'Considerar o limite como renda.', 'Ignorar o valor total.', 'Fazer a compra sem conhecer as condições.'], 0, 'É importante conferir as parcelas e o custo total antes de assumir o compromisso.'],
                ]),
            ],
            'investimentos' => [
                $aula('risco-e-liquidez', 'Risco, retorno e liquidez', 'Conheça três pontos importantes para estudar antes de investir.', 'Investimentos podem ser analisados considerando retorno, risco e liquidez. Retorno é o resultado esperado; risco é a possibilidade de o resultado ser diferente do esperado; liquidez indica a facilidade de transformar o investimento em dinheiro disponível.\n\nEsses fatores variam entre produtos. Uma promessa de retorno alto e sem risco merece atenção e verificação. Antes de investir, é importante entender o produto, os custos, os prazos e se ele combina com o objetivo.', ['Uma aplicação pode ter prazo para resgate, afetando sua liquidez.', 'Comparar riscos ajuda a entender que resultados não são garantidos.', 'Verificar regras e custos ajuda a avaliar uma opção.'], [
                    ['O que significa liquidez?', ['Facilidade de transformar um investimento em dinheiro disponível.', 'Garantia de lucro.', 'Valor de uma parcela.', 'Taxa cobrada em qualquer compra.'], 0, 'Liquidez está ligada à facilidade e ao prazo para acessar os recursos.'],
                    ['O que é risco em um investimento?', ['A possibilidade de o resultado diferir do esperado.', 'Uma garantia de retorno.', 'O valor da moeda.', 'O prazo de uma aula.'], 0, 'Risco envolve incerteza sobre os resultados de um investimento.'],
                    ['Como avaliar uma promessa de retorno muito alto e garantido?', ['Verificar cuidadosamente informações, riscos e instituição.', 'Aceitar sem pesquisar.', 'Pedir dinheiro emprestado imediatamente.', 'Compartilhar dados pessoais.'], 0, 'Promessas desse tipo devem ser verificadas com cuidado antes de qualquer decisão.'],
                ]),
                $aula('objetivos-e-investimentos', 'Investimentos e objetivos', 'Relacione prazo e finalidade ao estudo de diferentes investimentos.', 'Um objetivo financeiro pode ter prazo curto, médio ou longo. Conhecer esse prazo ajuda a pesquisar produtos e regras que possam fazer sentido para a finalidade desejada. Também é importante considerar a necessidade de acesso ao dinheiro e a tolerância a riscos.\n\nNão existe uma opção única adequada para todas as pessoas. Estudar informações oficiais e buscar orientação de responsáveis ou profissionais habilitados pode ajudar na compreensão das alternativas.', ['Uma meta próxima pode exigir atenção ao prazo de resgate.', 'Um objetivo de longo prazo pode ser revisto periodicamente.', 'Comparar custos e riscos antes de escolher uma aplicação.'], [
                    ['Por que definir o objetivo antes de investir?', ['Para considerar prazo e necessidade de acesso ao dinheiro.', 'Para garantir retorno fixo em qualquer produto.', 'Para evitar conhecer os riscos.', 'Para dispensar o planejamento.'], 0, 'O objetivo ajuda a comparar prazo, liquidez e riscos das alternativas.'],
                    ['Existe um investimento ideal para todas as pessoas?', ['Sim, sempre o mesmo.', 'Não; objetivos e situações variam.', 'Sim, basta escolher o mais divulgado.', 'Não, pois nenhum investimento pode ser estudado.'], 1, 'As necessidades e condições variam, então as opções precisam ser avaliadas.'],
                    ['O que é importante conhecer antes de escolher?', ['Regras, custos, prazo e riscos.', 'Somente a propaganda.', 'Apenas o nome do produto.', 'Nada, se alguém recomendou.'], 0, 'Conhecer as condições do produto ajuda a tomar decisões mais informadas.'],
                ]),
            ],
            'credito-e-dividas' => [
                $aula('custo-efetivo-total', 'Custo Efetivo Total (CET)', 'Entenda por que comparar o custo completo do crédito é importante.', 'O Custo Efetivo Total reúne os encargos e despesas de uma operação de crédito, conforme as regras aplicáveis. Ele ajuda a comparar propostas porque considera mais do que a taxa de juros anunciada.\n\nAntes de contratar um empréstimo ou financiamento, confira o CET, o número de parcelas, o valor total a pagar e as condições do contrato. Se algo não estiver claro, peça explicações antes de decidir.', ['Comparar o CET de duas propostas de empréstimo.', 'Conferir o valor total de um financiamento.', 'Ler as condições antes de aceitar uma oferta.'], [
                    ['O que ajuda o CET a mostrar?', ['O custo total de uma operação de crédito.', 'A renda mensal de todas as pessoas.', 'O preço de produtos no mercado.', 'A pontuação de um quiz.'], 0, 'O CET reúne custos e encargos da operação para facilitar a comparação.'],
                    ['O que comparar além da taxa anunciada?', ['Parcelas, prazo, CET e total a pagar.', 'Somente a cor do cartão.', 'A quantidade de anúncios.', 'A opinião sem fonte.'], 0, 'A análise deve considerar o conjunto das condições e custos.'],
                    ['O que fazer se uma condição não estiver clara?', ['Pedir esclarecimentos antes de contratar.', 'Aceitar imediatamente.', 'Ignorar o contrato.', 'Compartilhar senhas para tirar dúvidas.'], 0, 'Entender as condições antes de contratar ajuda a evitar surpresas.'],
                ]),
                $aula('planejamento-de-dividas', 'Como organizar dívidas', 'Veja passos simples para conhecer compromissos e planejar pagamentos.', 'Organizar dívidas começa por reunir informações: credor, valor, vencimento, parcelas e encargos. Com esses dados, fica mais fácil entender o total comprometido e conversar com a instituição responsável sobre opções disponíveis.\n\nUm plano de pagamento precisa considerar as despesas essenciais e a renda real. Desconfie de ofertas que peçam senhas ou dados de segurança e procure canais oficiais para confirmar informações.', ['Anotar vencimentos em um calendário.', 'Consultar a instituição por um canal oficial.', 'Planejar pagamentos sem comprometer despesas essenciais.'], [
                    ['Qual é um primeiro passo para organizar dívidas?', ['Reunir valores, vencimentos e condições.', 'Ignorar as cobranças.', 'Fazer outra dívida sem avaliar.', 'Compartilhar senhas.'], 0, 'Conhecer os dados dos compromissos permite planejar os próximos passos.'],
                    ['Por que usar canais oficiais?', ['Para confirmar informações com segurança.', 'Para garantir que toda dívida desapareça.', 'Para enviar senhas a desconhecidos.', 'Para evitar ler condições.'], 0, 'Canais oficiais ajudam a confirmar dados e reduzir riscos de fraude.'],
                    ['O plano de pagamento deve considerar:', ['A renda e as despesas essenciais.', 'Somente o limite do cartão.', 'Uma renda que ainda não existe.', 'Apenas a primeira parcela.'], 0, 'O plano precisa caber na realidade financeira e preservar despesas importantes.'],
                ]),
            ],
            'economia' => [
                $aula('ipca-e-precos', 'IPCA e variação de preços', 'Saiba como um índice acompanha mudanças nos preços ao consumidor.', 'O IPCA é calculado pelo IBGE e acompanha a variação de preços de uma cesta de bens e serviços consumidos por famílias. O resultado representa uma média: cada família pode sentir mudanças diferentes, pois seus hábitos de consumo também são diferentes.\n\nUm índice de preços não significa que todos os produtos subiram na mesma proporção. Observar a inflação e comparar preços pode ajudar no planejamento do orçamento.', ['Uma família que gasta mais com transporte pode perceber esse grupo de preços com mais intensidade.', 'O IPCA considera diversos grupos de produtos e serviços.', 'Comparar preços em diferentes locais ajuda a planejar compras.'], [
                    ['Quem calcula o IPCA?', ['O IBGE.', 'Cada supermercado.', 'As escolas.', 'Os consumidores em votação.'], 0, 'O IBGE calcula o IPCA, índice de preços ao consumidor.'],
                    ['O IPCA representa a variação de todos os preços exatamente igual?', ['Sim, todos sobem na mesma proporção.', 'Não; é uma medida média baseada em uma cesta de consumo.', 'Sim, porque todas as famílias compram as mesmas coisas.', 'Não, pois não acompanha preços.'], 1, 'O índice acompanha uma cesta e representa uma média; os efeitos variam por família.'],
                    ['Por que famílias podem sentir a inflação de formas diferentes?', ['Porque seus hábitos e despesas são diferentes.', 'Porque o dinheiro tem valor diferente para cada loja.', 'Porque índices não são calculados.', 'Porque todos recebem a mesma renda.'], 0, 'A composição dos gastos de cada família influencia como as mudanças são percebidas.'],
                ]),
                $aula('selic-e-juros', 'Selic e juros na economia', 'Entenda a relação entre a taxa básica e outras taxas de juros.', 'A Selic é a taxa básica de juros da economia brasileira, definida pelo Copom do Banco Central. Ela influencia outras taxas, mas os juros cobrados em empréstimos e pagos em investimentos também dependem de outros fatores e das condições de cada produto.\n\nMudanças na Selic podem afetar o custo do crédito e decisões de consumo e investimento. Essa influência acontece na economia como um todo e não significa que todas as taxas mudem na mesma proporção.', ['Uma mudança na Selic pode influenciar taxas de empréstimos.', 'A taxa de um produto depende também de suas condições específicas.', 'Consultar informações oficiais ajuda a acompanhar decisões do Copom.'], [
                    ['Quem define a meta da Selic?', ['O Copom, ligado ao Banco Central.', 'Cada consumidor.', 'As lojas de um bairro.', 'O IBGE.'], 0, 'O Copom define a meta para a taxa Selic.'],
                    ['Uma mudança na Selic altera todas as taxas exatamente igual?', ['Sim, sempre.', 'Não; outras taxas também dependem de fatores e condições específicas.', 'Sim, no mesmo dia e na mesma proporção.', 'Não, porque a Selic não influencia juros.'], 1, 'A Selic influencia outras taxas, mas não determina sozinha todas as condições.'],
                    ['Onde acompanhar informações sobre decisões da Selic?', ['Em canais oficiais do Banco Central.', 'Em mensagens sem fonte.', 'Somente em anúncios comerciais.', 'Em comentários anônimos.'], 0, 'Canais oficiais ajudam a consultar as decisões e informações do Banco Central.'],
                ]),
            ],
        ];
    }

    /** Mais aulas para ampliar a trilha de cada disciplina. */
    private static function conteudosComplementares(): array
    {
        $aula = static function (string $slug, string $titulo, string $resumo, string $conceito, array $exemplos): array {
            return [
                'slug' => $slug,
                'titulo' => $titulo,
                'resumo' => $resumo,
                'tempo' => '5 min',
                'nivel' => 'Básico',
                'conceito' => $conceito,
                'exemplos' => $exemplos,
                'quiz' => self::questoes([
                    ['Qual é a ideia principal deste conteúdo?', ['Planejar e buscar informações confiáveis para tomar decisões.', 'Ignorar as regras e os custos.', 'Acreditar em qualquer promessa.', 'Evitar acompanhar o assunto.'], 0, 'Planejamento e informação confiável ajudam a compreender o tema e tomar decisões melhores.'],
                    ['O que fazer quando houver dúvida?', ['Consultar fontes oficiais e pedir orientação adequada.', 'Compartilhar dados pessoais com desconhecidos.', 'Decidir sem conhecer as condições.', 'Repassar uma informação sem verificar.'], 0, 'Consultar fontes confiáveis ajuda a esclarecer dúvidas e evitar informações incorretas.'],
                    ['Por que acompanhar as próprias decisões?', ['Para perceber mudanças e ajustar o planejamento.', 'Para garantir que nunca haverá imprevistos.', 'Para deixar de considerar prioridades.', 'Para evitar aprender sobre o assunto.'], 0, 'Acompanhar as decisões permite rever o plano quando as condições mudarem.'],
                ]),
            ];
        };

        return [
            'educacao-fiscal' => [
                $aula('servicos-publicos-e-cidadania', 'Serviços públicos e cidadania', 'Entenda como os serviços públicos fazem parte da vida em comunidade.', 'Serviços públicos são atividades organizadas pelo poder público para atender necessidades coletivas, como educação, saúde, transporte e iluminação. A forma de oferta e as responsabilidades variam conforme o serviço e as regras de cada área.\n\nA cidadania também envolve conhecer direitos, cuidar dos espaços compartilhados e comunicar problemas pelos canais adequados. A participação da comunidade ajuda a apresentar necessidades e acompanhar respostas.', ['Moradores registram um pedido de reparo na iluminação em canal oficial.', 'Estudantes participam de uma conversa sobre conservação da escola.', 'A comunidade acompanha informações sobre uma unidade de saúde.']),
                $aula('transparencia-e-controle-social', 'Transparência e controle social', 'Saiba como acompanhar informações e participar da vida pública.', 'Transparência é a divulgação de informações sobre decisões, receitas, despesas e serviços públicos. Com esses dados, a sociedade pode acompanhar ações do governo e fazer perguntas pelos canais apropriados.\n\nO controle social acontece quando as pessoas participam desse acompanhamento, individualmente ou em grupos e conselhos. É importante consultar fontes oficiais e considerar o contexto das informações.', ['Consultar dados oficiais sobre uma obra pública.', 'Participar de uma reunião comunitária sobre prioridades locais.', 'Verificar a data e a fonte de uma informação antes de compartilhá-la.']),
            ],
            'impostos-e-tributos' => [
                $aula('impostos-no-dia-a-dia', 'Impostos no dia a dia', 'Veja exemplos de impostos relacionados a situações comuns.', 'Impostos são uma espécie de tributo prevista em lei. Eles não correspondem necessariamente a um serviço individual prestado diretamente a quem paga. Os recursos arrecadados compõem as receitas públicas, conforme as regras de cada ente e do orçamento.\n\nAlguns impostos se relacionam à renda, ao consumo ou à propriedade. Entender essa diferença ajuda a reconhecer a presença dos tributos em várias atividades do cotidiano.', ['O IPTU está ligado à propriedade de imóvel urbano.', 'O IPVA se relaciona à propriedade de veículos, conforme a legislação.', 'Impostos sobre consumo podem estar associados à compra de produtos.']),
                $aula('tributos-e-servicos-publicos', 'Tributos e serviços públicos', 'Compreenda a relação entre arrecadação e financiamento de ações coletivas.', 'A arrecadação de tributos é uma das fontes de recursos do setor público. Esses recursos são planejados no orçamento para financiar políticas, serviços e outras despesas autorizadas. A relação entre arrecadação e gasto envolve regras, prioridades e decisões públicas.\n\nAcompanhar o orçamento e os resultados dos serviços ajuda a entender como as escolhas são feitas. Nem todo tributo é destinado diretamente a um serviço específico; a destinação depende das regras aplicáveis.', ['Consultar o orçamento municipal para conhecer despesas planejadas.', 'Acompanhar informações oficiais sobre um serviço da comunidade.', 'Participar de uma consulta pública sobre prioridades.']),
            ],
            'orcamento-pessoal' => [
                $aula('registro-de-gastos', 'Como registrar gastos', 'Use registros simples para entender para onde vai o dinheiro.', 'Anotar gastos ajuda a visualizar despesas e identificar padrões. O registro pode ser feito em papel, planilha ou aplicativo, desde que seja claro e protegido. Separar despesas por categoria facilita comparar o planejado com o que realmente aconteceu.\n\nNão é necessário compartilhar informações financeiras pessoais. O objetivo do registro é apoiar o planejamento e permitir ajustes de acordo com as prioridades.', ['Anotar pequenos gastos ao longo da semana.', 'Separar despesas de transporte, alimentação e lazer.', 'Rever as anotações no fim do mês e atualizar o plano.']),
                $aula('compras-planejadas', 'Planejando uma compra', 'Compare opções e avalie o impacto de uma compra no orçamento.', 'Planejar uma compra inclui definir o que é necessário, pesquisar preços e verificar as condições. Em compras parceladas, é importante considerar o custo total, o prazo e como as parcelas se encaixam nas despesas futuras.\n\nEsperar antes de uma compra não essencial pode ajudar a comparar alternativas. A decisão deve levar em conta o orçamento e as prioridades de cada pessoa ou família.', ['Pesquisar preços em mais de uma loja.', 'Conferir as condições de troca e garantia.', 'Somar as parcelas futuras antes de assumir o compromisso.']),
            ],
            'investimentos' => [
                $aula('juros-simples-e-compostos', 'Juros simples e compostos', 'Compare duas formas de calcular juros em exemplos de estudo.', 'Juros representam valores calculados sobre um capital ao longo do tempo. Nos juros simples, o cálculo considera o capital inicial em cada período. Nos juros compostos, os juros de cada período podem ser incorporados ao saldo para o cálculo seguinte.\n\nEsses conceitos aparecem em diferentes situações financeiras. O resultado depende das taxas, do prazo, das regras do produto e de outros custos; por isso, é importante ler as condições antes de tomar decisões.', ['Em um exercício, calcular juros simples sempre sobre o valor inicial.', 'Em juros compostos, observar como o saldo pode crescer período após período.', 'Comparar taxas e prazos usando as mesmas unidades de tempo.']),
                $aula('protecao-contra-golpes-financeiros', 'Cuidados com ofertas de investimento', 'Aprenda sinais de alerta e formas de verificar uma oferta.', 'Antes de considerar um investimento, verifique quem oferece o produto, quais são as regras, os riscos, os custos e as formas de resgate. Promessas de lucro alto, rápido e garantido podem ser um sinal de alerta.\n\nNunca compartilhe senhas ou códigos de acesso. Consulte canais oficiais e converse com um responsável de confiança antes de fornecer dados ou movimentar dinheiro.', ['Pesquisar a instituição em fontes oficiais.', 'Desconfiar de pressão para decidir imediatamente.', 'Não enviar senhas ou códigos recebidos por mensagem.']),
            ],
            'credito-e-dividas' => [
                $aula('parcelamento-e-orcamento', 'Parcelamento e orçamento', 'Entenda como parcelas futuras afetam o planejamento.', 'Parcelar uma compra divide o pagamento em valores menores ao longo do tempo, mas compromete parte do orçamento futuro. É importante verificar se há juros, qual será o total pago e se as parcelas cabem junto com outros compromissos.\n\nA soma de várias parcelas pode dificultar o controle dos gastos. Registrar os vencimentos ajuda a evitar esquecimentos e a avaliar com cuidado novas compras.', ['Somar parcelas de compras diferentes antes de assumir outra.', 'Anotar vencimentos em um calendário.', 'Conferir se o parcelamento tem juros e qual é o valor total.']),
                $aula('seguranca-em-operacoes-financeiras', 'Segurança nas operações financeiras', 'Proteja seus dados e reconheça mensagens suspeitas.', 'Dados como senhas, códigos de autenticação e informações de acesso devem ser mantidos em segredo. Instituições confiáveis não precisam que você envie sua senha por mensagem para confirmar uma operação.\n\nEm caso de dúvida, interrompa o contato e procure a instituição por um canal oficial, como o aplicativo ou o telefone informado no site oficial. Peça ajuda a um responsável de confiança.', ['Não clicar em links suspeitos recebidos por mensagem.', 'Confirmar uma cobrança diretamente no aplicativo oficial.', 'Nunca enviar senha ou código de autenticação a terceiros.']),
            ],
            'economia' => [
                $aula('oferta-e-demanda', 'Oferta, demanda e preços', 'Conheça fatores que podem influenciar preços em um mercado.', 'Oferta é a quantidade de um bem ou serviço disponível para venda; demanda é o interesse das pessoas em comprá-lo. Mudanças nesses fatores podem influenciar preços, junto com custos, concorrência, condições de produção e outros elementos.\n\nO resultado varia de um mercado para outro. Por isso, uma única explicação nem sempre esclarece todas as mudanças de preço observadas.', ['Uma dificuldade de produção pode reduzir a oferta de um produto.', 'Uma procura maior pode influenciar o preço quando a oferta é limitada.', 'Custos de transporte também podem afetar o preço final.']),
                $aula('crescimento-e-emprego', 'Atividade econômica e emprego', 'Veja como produção e consumo se relacionam com a atividade econômica.', 'Atividade econômica envolve produção, circulação e consumo de bens e serviços. Empresas, trabalhadores, famílias e governo participam da economia de diferentes formas. Mudanças na atividade podem afetar renda, emprego e decisões de consumo.\n\nEssas relações são complexas e dependem de muitos fatores. Indicadores econômicos ajudam a acompanhar tendências, mas não descrevem igualmente a situação de todas as pessoas ou regiões.', ['Uma empresa que amplia a produção pode precisar de mais trabalhadores.', 'Famílias ajustam compras conforme sua renda e seus planos.', 'Indicadores ajudam a observar mudanças na economia ao longo do tempo.']),
            ],
        ];
    }

    /** Novas disciplinas exibidas depois das seis categorias originais. */
    private static function disciplinasNovas(): array
    {
        return [
            'consumo-consciente' => [
                'nome' => 'Consumo Consciente',
                'descricao' => 'Compras por impulso, gatilhos de consumo e decisões mais inteligentes.',
                'bg' => '#f8e3eb',
                'fg' => '#b84e74',
                'icone' => '<path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/>',
                'conteudos' => [[
                    'slug' => 'escolhas-de-consumo',
                    'titulo' => 'Compras por impulso e escolhas conscientes',
                    'resumo' => 'Reconheça gatilhos de consumo e pense antes de decidir uma compra.',
                    'tempo' => '8 min',
                    'nivel' => 'Básico',
                    'conceito' => 'Compras por impulso acontecem quando uma decisão é tomada rapidamente, sem avaliar a necessidade, o preço ou o efeito no orçamento. Promoções com prazo curto, anúncios personalizados, influenciadores e a vontade de acompanhar um grupo podem funcionar como gatilhos de consumo.\n\nUma pausa antes de comprar ajuda a perceber esses gatilhos. Pergunte a si mesmo se precisa do item, se já tem algo parecido, se o preço cabe no planejamento e se ainda escolheria comprá-lo amanhã. Comparar opções e conversar com alguém de confiança também ajuda a decidir com calma. Consumo consciente não significa nunca comprar; significa escolher com intenção.',
                    'exemplos' => [
                        'Uma pessoa vê uma promoção com contagem regressiva, fecha a página e compara o preço no dia seguinte.',
                        'Um estudante deseja um acessório anunciado nas redes sociais e verifica se já tem algo que atende à mesma necessidade.',
                        'Antes de finalizar uma compra online, alguém retira do carrinho os itens que adicionou sem planejar.',
                        'Uma família combina um limite para lazer e compara opções antes de escolher uma atividade.',
                    ],
                    'quiz' => self::questoes([
                        ['O que ajuda a fazer uma escolha de consumo consciente?', ['Comprar imediatamente tudo o que aparece em promoção.', 'Considerar necessidade, orçamento e opções disponíveis.', 'Ignorar a qualidade do produto.', 'Usar o limite do cartão como se fosse renda.'], 1, 'Considerar a necessidade, o orçamento e as alternativas ajuda a decidir com mais informação.'],
                        ['Por que comparar produtos pode ser útil?', ['Para avaliar preço, qualidade e quantidade.', 'Para garantir que o produto nunca terá defeitos.', 'Para evitar conferir o orçamento.', 'Para comprar sempre o item mais caro.'], 0, 'A comparação permite analisar diferentes características antes de escolher.'],
                        ['Qual atitude pode ajudar a evitar desperdício?', ['Planejar compras e aproveitar os alimentos disponíveis.', 'Comprar sem conferir o que já existe em casa.', 'Descartar produtos dentro do prazo.', 'Ignorar a quantidade necessária.'], 0, 'Planejar as compras e verificar o que já há em casa pode reduzir desperdícios.'],
                    ]),
                ]],
            ],
            'reserva-emergencia' => [
                'nome' => 'Reserva de Emergência',
                'descricao' => 'Quanto guardar, onde deixar o dinheiro e como começar do zero.',
                'bg' => '#dff1ed',
                'fg' => '#398276',
                'icone' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="M9 12h6m-3-3v6"/>',
                'conteudos' => [[
                    'slug' => 'como-comecar-reserva-emergencia',
                    'titulo' => 'Como começar uma reserva de emergência',
                    'resumo' => 'Entenda para que serve a reserva e como criar o hábito de guardar.',
                    'tempo' => '8 min',
                    'nivel' => 'Básico',
                    'conceito' => 'A reserva de emergência é um valor separado para ajudar a lidar com despesas inesperadas, como um conserto necessário ou uma mudança temporária na renda da família. Ela não deve ser confundida com dinheiro para compras planejadas ou lazer.\n\nNão é preciso começar com um valor alto. Uma primeira etapa pode ser definir uma quantia possível de guardar com regularidade e acompanhar o progresso. O dinheiro da reserva costuma precisar estar acessível e protegido; antes de escolher onde deixá-lo, compare regras de resgate, segurança, custos e possíveis riscos com a ajuda de um responsável. A quantia adequada depende das despesas e da realidade de cada família.',
                    'exemplos' => [
                        'Uma pessoa começa guardando uma pequena quantia que cabe no orçamento e registra o progresso mensal.',
                        'A família conversa sobre quais despesas inesperadas poderiam ocorrer e define uma primeira meta possível.',
                        'Antes de escolher uma aplicação para a reserva, alguém confere prazo de resgate, custos e regras com um responsável.',
                        'Quando surge um gasto urgente, a família avalia a necessidade e usa apenas o valor necessário da reserva.',
                    ],
                    'quiz' => self::questoes([
                        ['Para que serve uma reserva de emergência?', ['Para ajudar a lidar com despesas inesperadas.', 'Para garantir lucro em qualquer investimento.', 'Para pagar todas as compras por impulso.', 'Para substituir o orçamento.'], 0, 'A reserva pode ajudar a enfrentar imprevistos, conforme a realidade da família.'],
                        ['Como alguém pode começar a formar uma reserva?', ['Guardando uma quantia possível com regularidade.', 'Esperando receber muito dinheiro de uma vez.', 'Pegando empréstimo sem planejamento.', 'Deixando de pagar despesas essenciais.'], 0, 'Começar com uma quantia possível e manter o hábito pode ajudar a construir a reserva aos poucos.'],
                        ['O que avaliar ao escolher onde deixar a reserva?', ['Acesso ao dinheiro, regras, custos e segurança.', 'Somente uma promessa de rendimento alto.', 'A opinião de uma mensagem desconhecida.', 'A possibilidade de não conseguir resgatar.'], 0, 'É importante entender as condições e a facilidade de acesso antes de escolher.'],
                    ]),
                ]],
            ],
            'seguros-e-protecao' => [
                'nome' => 'Seguros e Proteção',
                'descricao' => 'Seguro de vida, saúde, residencial e como proteger o patrimônio.',
                'bg' => '#e9eddc',
                'fg' => '#707c3d',
                'icone' => '<path d="M3 12a9 9 0 0 1 18 0c-1.8-2-4.2-2-6 0-1.8-2-4.2-2-6 0-1.8-2-4.2-2-6 0z"/><path d="M12 12v6a3 3 0 0 0 6 0"/>',
                'conteudos' => [[
                    'slug' => 'introducao-a-seguros-e-protecao',
                    'titulo' => 'Para que servem os seguros?',
                    'resumo' => 'Conheça a ideia de proteção e os cuidados antes de contratar um seguro.',
                    'tempo' => '8 min',
                    'nivel' => 'Básico',
                    'conceito' => 'Seguro é um contrato que pode oferecer cobertura para situações descritas nas condições contratadas, em troca de um pagamento chamado prêmio. Há seguros ligados à vida, à saúde, à residência e a outros bens. A cobertura, os limites e as situações excluídas variam de um contrato para outro.\n\nAntes de contratar, é importante ler as condições, verificar o que está e o que não está coberto, entender valores, prazos, franquias e como pedir atendimento. Seguro não evita que um imprevisto aconteça nem significa que todo prejuízo será pago. Compare as informações e converse com um responsável de confiança para avaliar se a proteção faz sentido para a necessidade da família.',
                    'exemplos' => [
                        'Uma família lê as coberturas e exclusões de um seguro residencial antes de decidir se ele atende à sua necessidade.',
                        'Antes de contratar um seguro de saúde, a pessoa confere a rede de atendimento e as regras do contrato.',
                        'Ao comparar seguros de vida, a família verifica os valores, as pessoas protegidas e as condições da cobertura.',
                        'Uma pessoa guarda o contrato e os contatos da seguradora para saber como agir se precisar de atendimento.',
                    ],
                    'quiz' => self::questoes([
                        ['O que um seguro pode oferecer?', ['Cobertura para situações previstas no contrato.', 'Proteção contra qualquer problema, sem limites.', 'Pagamento garantido de todo prejuízo.', 'Substituição de um orçamento.'], 0, 'A cobertura depende das situações e condições especificadas no contrato.'],
                        ['O que é importante conferir antes de contratar?', ['Coberturas, exclusões, valores e condições.', 'Somente o anúncio mais chamativo.', 'Apenas a cor do cartão.', 'Uma promessa verbal sem contrato.'], 0, 'Ler as condições ajuda a entender o que está coberto e quais regras se aplicam.'],
                        ['O que significa uma exclusão no contrato?', ['Uma situação que não está incluída na cobertura.', 'Uma garantia de pagamento em qualquer caso.', 'Um tipo de desconto obrigatório.', 'O valor total do patrimônio.'], 0, 'Exclusões indicam situações que não fazem parte da cobertura contratada.'],
                    ]),
                ]],
            ],
        ];
    }

    /** Quatro aulas adicionais para cada uma das três novas disciplinas. */
    private static function conteudosNovasDisciplinas(): array
    {
        $aula = static function (string $slug, string $titulo, string $resumo, string $conceito, array $exemplos, array $quiz): array {
            return [
                'slug' => $slug,
                'titulo' => $titulo,
                'resumo' => $resumo,
                'tempo' => '8 min',
                'nivel' => 'Básico',
                'conceito' => $conceito,
                'exemplos' => $exemplos,
                'quiz' => self::questoes($quiz),
            ];
        };

        return [
            'reserva-emergencia' => [
                $aula('definindo-meta-da-reserva', 'Definindo uma meta para a reserva', 'Planeje uma meta possível considerando despesas e realidade familiar.', 'A meta da reserva depende das despesas e da situação de cada família. Em vez de começar por um valor distante, é possível observar gastos essenciais e definir uma primeira etapa que caiba no planejamento.\n\nO valor guardado pode ser revisto ao longo do tempo, especialmente quando renda ou despesas mudarem. A reserva é um apoio para imprevistos; não existe uma quantia única que sirva para todas as pessoas. Decisões financeiras devem ser conversadas com os responsáveis da família.', ['A família lista despesas importantes para planejar uma meta.', 'Uma pessoa escolhe uma primeira etapa pequena e possível.', 'O plano é revisto após uma mudança na renda.', 'A quantia guardada é anotada para acompanhar o progresso.', 'A família conversa sobre quais situações considera imprevistos.'], [
                    ['Como definir uma primeira meta para a reserva?', ['Considerando despesas e uma quantia possível.', 'Copiando o valor de outra família sem avaliar a própria situação.', 'Deixando de pagar despesas essenciais.', 'Escolhendo um valor impossível de acompanhar.'], 0, 'A meta deve considerar as despesas e as possibilidades da família.'],
                    ['A mesma meta serve para todas as famílias?', ['Sim, em qualquer situação.', 'Não; despesas e realidades são diferentes.', 'Sim, se todas usarem o mesmo banco.', 'Não, porque metas não podem ser planejadas.'], 1, 'A necessidade de cada família varia, então a meta também pode variar.'],
                    ['Quando pode ser útil rever o plano?', ['Quando renda ou despesas mudarem.', 'Nunca depois de começar.', 'Somente quando alguém fizer uma compra por impulso.', 'A cada hora, sem observar os gastos.'], 0, 'Mudanças na situação da família podem pedir ajustes no planejamento.'],
                    ['O que ajuda a acompanhar a meta?', ['Registrar os valores guardados.', 'Ignorar qualquer progresso.', 'Misturar a reserva com gastos cotidianos sem anotar.', 'Compartilhar senhas.'], 0, 'Um registro simples permite acompanhar o progresso.'],
                    ['A reserva deve substituir despesas essenciais?', ['Sim, sempre.', 'Não; o planejamento precisa considerar as despesas essenciais.', 'Sim, por tempo indeterminado.', 'Não, porque uma reserva não pode ser usada.'], 1, 'A meta deve caber no orçamento sem comprometer necessidades importantes.'],
                ]),
                $aula('onde-deixar-a-reserva', 'Onde deixar o dinheiro da reserva', 'Compare acesso, segurança, custos e regras antes de escolher.', 'A reserva precisa estar disponível quando surgir um imprevisto. Por isso, ao estudar onde deixá-la, é importante compreender o prazo de resgate, os custos, as regras e os riscos da opção. Não escolha apenas pela promessa de rendimento ou por uma recomendação sem fonte.\n\nProdutos financeiros têm condições diferentes e podem mudar. Consulte materiais oficiais da instituição e converse com um responsável antes de movimentar dinheiro. O conteúdo é educativo e não indica um produto específico.', ['A família lê as regras de resgate antes de escolher uma opção.', 'Uma pessoa verifica se existem custos para movimentar o valor.', 'Um responsável ajuda a conferir informações em canais oficiais.', 'A família evita colocar a reserva em algo cujo funcionamento não entende.', 'Alguém compara o prazo para acessar o dinheiro em diferentes opções.'], [
                    ['O que é importante para o dinheiro da reserva?', ['Poder ser acessado conforme a necessidade e as regras conhecidas.', 'Ficar sempre bloqueado por prazo desconhecido.', 'Ter rendimento prometido sem qualquer risco.', 'Ser colocado em qualquer oferta recebida por mensagem.'], 0, 'Acesso e compreensão das regras são importantes para uma reserva.'],
                    ['O que verificar antes de escolher uma opção?', ['Prazo, custos, regras e riscos.', 'Somente o anúncio.', 'Apenas a cor do aplicativo.', 'A promessa de retorno, sem ler condições.'], 0, 'As condições completas ajudam a comparar alternativas.'],
                    ['Uma promessa de rendimento alto garante que a opção é segura?', ['Sim, sempre.', 'Não; é preciso verificar informações, riscos e regras.', 'Sim, se chegar por mensagem.', 'Não, porque nenhum dado pode ser consultado.'], 1, 'Promessas devem ser verificadas e não substituem a análise dos riscos.'],
                    ['Quem pode ajudar um adolescente a avaliar uma aplicação?', ['Um responsável de confiança, junto com informações oficiais.', 'Um desconhecido que pede senha.', 'Qualquer perfil de rede social.', 'Ninguém; deve decidir sozinho.'], 0, 'Um responsável pode apoiar a avaliação e a consulta de fontes confiáveis.'],
                    ['Este conteúdo recomenda um produto financeiro específico?', ['Sim, recomenda qualquer produto divulgado.', 'Não; ensina critérios gerais para estudar opções.', 'Sim, garante um rendimento.', 'Não, porque comparar opções é proibido.'], 1, 'O objetivo é educativo: conhecer critérios, não indicar um produto.'],
                ]),
                $aula('quando-usar-a-reserva', 'Quando usar a reserva', 'Diferencie imprevistos de compras que podem ser planejadas.', 'A reserva foi pensada para ajudar em despesas inesperadas e importantes. Antes de usá-la, vale entender o que aconteceu, qual valor é necessário e se há outras despesas essenciais próximas. Isso ajuda a evitar retiradas por impulso.\n\nDepois de usar parte do valor, a família pode rever o orçamento e planejar a recomposição aos poucos, conforme suas possibilidades. A prioridade é lidar com a necessidade real sem criar compromissos que não cabem na renda.', ['A família usa parte da reserva para um conserto urgente necessário.', 'Uma compra planejada para o próximo mês é incluída no orçamento, não tratada como emergência.', 'Após um imprevisto, a pessoa anota quanto foi usado.', 'A família revê despesas antes de planejar a recomposição.', 'Um adolescente conversa com o responsável antes de tomar uma decisão financeira.'], [
                    ['Qual situação combina mais com o uso da reserva?', ['Uma despesa inesperada e necessária.', 'Uma compra por impulso que pode esperar.', 'Um presente escolhido sem planejamento.', 'Uma promoção com prazo curto.'], 0, 'A reserva pode apoiar a família diante de imprevistos importantes.'],
                    ['O que fazer antes de retirar dinheiro?', ['Entender a necessidade e estimar o valor necessário.', 'Retirar tudo sem conferir a situação.', 'Ignorar as despesas do mês.', 'Usar por pressão de um anúncio.'], 0, 'Avaliar a situação ajuda a usar somente o necessário.'],
                    ['Depois de usar parte da reserva, o que pode ajudar?', ['Rever o orçamento e planejar a recomposição possível.', 'Assumir uma dívida sem conhecer as condições.', 'Desistir de acompanhar as despesas.', 'Tentar recuperar o valor em uma oferta arriscada.'], 0, 'Um novo planejamento pode ajudar a recompor a reserva gradualmente.'],
                    ['Uma compra planejada é sempre uma emergência?', ['Sim.', 'Não; ela pode ser organizada no orçamento.', 'Sim, se estiver em promoção.', 'Não, porque compras nunca podem ser planejadas.'], 1, 'Compras previstas podem ser organizadas como metas, em vez de usar a reserva.'],
                    ['Quem deve apoiar decisões financeiras de um adolescente?', ['Um responsável de confiança.', 'Um contato desconhecido na internet.', 'Um anúncio comercial.', 'Uma pessoa que pede códigos de acesso.'], 0, 'Conversar com um responsável ajuda a avaliar decisões com segurança.'],
                ]),
                $aula('comecar-a-guardar-aos-poucos', 'Começando a guardar aos poucos', 'Crie um hábito de economia realista sem comprometer necessidades.', 'Guardar aos poucos pode ser uma maneira de iniciar uma reserva quando não há uma quantia grande disponível. O primeiro passo é conhecer o dinheiro que entra e as despesas necessárias, para então avaliar se existe um valor possível de separar.\n\nO valor e a frequência podem mudar. Se em algum período não for possível guardar, isso não significa fracasso: o plano pode ser ajustado. Evite pegar empréstimos ou deixar contas essenciais sem pagamento para formar uma reserva.', ['Uma pessoa separa uma quantia pequena quando recebe mesada, se isso for possível.', 'A família registra o que conseguiu guardar no mês.', 'O plano é reduzido quando aparece uma despesa essencial.', 'Uma meta é dividida em etapas para ficar mais fácil de acompanhar.', 'A família evita fazer dívida apenas para dizer que tem uma reserva.'], [
                    ['Como começar a guardar?', ['Com uma quantia possível depois de considerar despesas essenciais.', 'Com dinheiro emprestado sem planejamento.', 'Deixando contas importantes sem pagamento.', 'Esperando ter uma grande quantia de uma vez.'], 0, 'Um começo realista considera as necessidades e possibilidades disponíveis.'],
                    ['O que fazer se não puder guardar em um mês?', ['Rever o plano sem comprometer necessidades básicas.', 'Pegar qualquer empréstimo.', 'Ignorar as despesas.', 'Desistir de todo planejamento.'], 0, 'O plano pode ser ajustado quando a situação muda.'],
                    ['Por que registrar o valor guardado?', ['Para acompanhar o progresso.', 'Para garantir lucro.', 'Para evitar conversar sobre o orçamento.', 'Para compartilhar dados bancários.'], 0, 'O registro ajuda a acompanhar o hábito e a meta.'],
                    ['É necessário guardar a mesma quantia todo mês?', ['Sim, mesmo se faltar para despesas essenciais.', 'Não; o valor pode se ajustar à realidade.', 'Sim, usando crédito se necessário.', 'Não, porque guardar nunca ajuda.'], 1, 'A quantia deve respeitar as possibilidades e pode variar.'],
                    ['Qual atitude deve ser evitada para formar a reserva?', ['Deixar de pagar necessidades essenciais ou pegar dívida sem avaliar.', 'Anotar o progresso.', 'Definir uma etapa possível.', 'Rever o orçamento.'], 0, 'A reserva não deve ser formada à custa de necessidades básicas ou dívidas sem planejamento.'],
                ]),
            ],
            'consumo-consciente' => [
                $aula('gatilhos-de-consumo', 'Reconhecendo gatilhos de consumo', 'Identifique situações que incentivam compras sem planejamento.', 'Gatilhos de consumo são estímulos que podem aumentar a vontade de comprar, como promoções com tempo limitado, notificações, anúncios personalizados ou comparação com outras pessoas. Perceber o que desperta essa vontade ajuda a fazer uma pausa antes de decidir.\n\nUma lista de compras, limites combinados e a espera antes de adquirir algo não essencial são estratégias simples. Se a publicidade fizer alguém se sentir pressionado ou inadequado, conversar com uma pessoa de confiança pode ajudar a refletir.', ['Uma pessoa desativa notificações de lojas para evitar compras por impulso.', 'Um estudante espera um dia antes de decidir sobre um item não essencial.', 'A família prepara uma lista antes de ir ao mercado.', 'Alguém pergunta se já possui um produto parecido.', 'Uma pessoa conversa com um responsável após se sentir pressionada por um anúncio.'], [
                    ['Qual pode ser um gatilho de consumo?', ['Uma promoção com prazo curto que pressiona a decisão.', 'Uma lista de necessidades planejada.', 'Conferir o orçamento.', 'Comparar opções com calma.'], 0, 'A urgência da promoção pode pressionar uma decisão rápida.'],
                    ['O que pode ajudar quando surge vontade de comprar por impulso?', ['Fazer uma pausa e avaliar a necessidade.', 'Finalizar a compra imediatamente.', 'Ignorar o valor.', 'Usar o limite disponível sem pensar.'], 0, 'Uma pausa abre espaço para considerar necessidade e orçamento.'],
                    ['Por que uma lista de compras ajuda?', ['Ajuda a manter o foco no que foi planejado.', 'Garante que todos os produtos estarão baratos.', 'Substitui a necessidade de conferir preços.', 'Faz a renda aumentar.'], 0, 'A lista pode ajudar a reduzir compras não planejadas.'],
                    ['Anúncios personalizados podem influenciar escolhas?', ['Sim; por isso é bom avaliar a necessidade antes de comprar.', 'Não, nunca influenciam ninguém.', 'Sim, então todo anúncio deve ser seguido.', 'Não; anúncios não existem na internet.'], 0, 'Anúncios podem estimular compras, então vale avaliar a decisão com calma.'],
                    ['O que fazer se uma compra estiver causando pressão?', ['Conversar com alguém de confiança e rever a decisão.', 'Compartilhar dados bancários.', 'Comprar para agradar desconhecidos.', 'Ignorar o orçamento.'], 0, 'Apoio de alguém confiável pode ajudar a tomar uma decisão sem pressão.'],
                ]),
                $aula('publicidade-e-influenciadores', 'Publicidade, redes sociais e consumo', 'Entenda como anúncios e recomendações podem influenciar compras.', 'Anúncios e publicações de influenciadores podem apresentar produtos de forma atraente, mas nem sempre mostram todos os custos, limites ou condições. Uma recomendação pode ser publicidade, então é importante observar se há indicação de conteúdo patrocinado e pesquisar outras informações.\n\nAntes de comprar, procure detalhes sobre o produto, compare avaliações com senso crítico e confira o preço em fontes confiáveis. Não é preciso fornecer dados pessoais ou comprar algo para acompanhar um grupo ou criador de conteúdo.', ['Um estudante pesquisa um produto além de assistir ao vídeo de divulgação.', 'A família procura informações sobre preço e troca antes de concluir a compra.', 'Alguém percebe um aviso de publicidade em uma postagem patrocinada.', 'Uma pessoa evita enviar dados em uma promoção recebida por mensagem.', 'Um grupo conversa sobre a diferença entre opinião e anúncio.'], [
                    ['Uma recomendação de produto em rede social pode ser publicidade?', ['Sim; vale observar se o conteúdo é patrocinado.', 'Não, nenhuma recomendação pode ser anúncio.', 'Sim, então o produto é sempre perfeito.', 'Não; todo conteúdo é imparcial.'], 0, 'Conteúdos podem ser patrocinados e devem ser avaliados com atenção.'],
                    ['O que fazer antes de comprar algo anunciado?', ['Pesquisar condições e comparar informações.', 'Acreditar que toda promessa é garantida.', 'Enviar senha ao influenciador.', 'Comprar sem olhar o preço.'], 0, 'Pesquisar ajuda a conhecer melhor o produto e suas condições.'],
                    ['Uma publicação mostra necessariamente todos os custos?', ['Sim, sempre.', 'Não; verifique preço e condições em outras fontes.', 'Sim, se tiver muitas curtidas.', 'Não, porque produtos não têm custo.'], 1, 'Um anúncio pode não apresentar todos os detalhes da compra.'],
                    ['É preciso comprar um produto para pertencer a um grupo?', ['Sim, sempre.', 'Não; pertencimento não depende de uma compra.', 'Sim, se o anúncio disser isso.', 'Não, a menos que seja uma promoção.'], 1, 'A pressão social não precisa determinar uma decisão de consumo.'],
                    ['Como proteger dados diante de uma promoção online?', ['Não compartilhar senhas e verificar a oferta por canais confiáveis.', 'Enviar códigos para receber desconto.', 'Clicar em qualquer link.', 'Publicar dados de pagamento.'], 0, 'Senhas e códigos devem ser protegidos, e as ofertas precisam ser verificadas.'],
                ]),
                $aula('planejando-compras', 'Planejando compras e orçamento', 'Use uma lista e compare preços antes de comprar.', 'Planejar uma compra começa por definir o que é necessário e quanto se pode gastar. Pesquisar preços e condições, considerar a durabilidade e verificar o que já existe em casa são passos que ajudam a evitar gastos duplicados.\n\nEm compras parceladas, considere todas as parcelas junto com os outros compromissos. O preço menor nem sempre representa a melhor escolha se o produto não atender à necessidade ou tiver condições desfavoráveis.', ['A família confere a despensa antes de preparar a lista do mercado.', 'Uma pessoa compara o preço por unidade de produtos de tamanhos diferentes.', 'O estudante verifica se o material escolar ainda pode ser usado.', 'Antes de parcelar, alguém soma as parcelas futuras.', 'A família define um limite de gastos para uma saída.'], [
                    ['Qual é um bom primeiro passo para planejar uma compra?', ['Definir a necessidade e o limite disponível.', 'Comprar o primeiro produto anunciado.', 'Ignorar os gastos futuros.', 'Escolher sem saber o preço.'], 0, 'Saber o que é necessário e quanto cabe no orçamento orienta a pesquisa.'],
                    ['Por que conferir o que já existe em casa?', ['Para evitar comprar algo que não é necessário.', 'Para garantir que o preço suba.', 'Para descartar todos os itens.', 'Para substituir o orçamento.'], 0, 'Conferir os itens disponíveis pode evitar compras duplicadas.'],
                    ['O que comparar entre embalagens de tamanhos diferentes?', ['Preço por unidade e quantidade.', 'Somente a cor.', 'A quantidade de anúncios.', 'O número de curtidas.'], 0, 'Comparar unidade e quantidade ajuda a avaliar o custo.'],
                    ['O que incluir ao avaliar uma compra parcelada?', ['Todas as parcelas e os demais compromissos.', 'Apenas a primeira parcela.', 'Somente o limite do cartão.', 'Uma renda que talvez apareça.'], 0, 'As parcelas futuras precisam caber junto com as outras despesas.'],
                    ['Preço menor sempre significa melhor escolha?', ['Sim, em qualquer caso.', 'Não; também é preciso avaliar necessidade, qualidade e condições.', 'Sim, mesmo se o item não servir.', 'Não, porque preços não podem ser comparados.'], 1, 'Preço é um fator, mas a decisão também considera necessidade e qualidade.'],
                ]),
                $aula('durabilidade-e-desperdicio', 'Durabilidade, cuidado e desperdício', 'Pense no tempo de uso e no descarte ao escolher um produto.', 'A durabilidade indica por quanto tempo um produto pode atender à necessidade quando usado e cuidado conforme as orientações. Reparar, reutilizar ou compartilhar alguns itens pode ser uma alternativa, desde que seja adequada e segura.\n\nTambém vale observar o descarte e evitar desperdício de alimentos, energia e materiais. Uma escolha consciente considera o custo, a utilidade e o cuidado com os recursos, sem exigir que todas as pessoas tenham as mesmas opções.', ['Uma família segue as instruções para conservar um aparelho.', 'Um estudante reutiliza folhas em branco de um caderno antigo.', 'Vizinhos compartilham uma ferramenta usada poucas vezes.', 'A família planeja refeições para aproveitar alimentos.', 'Um produto quebrado é encaminhado ao descarte apropriado quando possível.'], [
                    ['O que considerar além do preço ao escolher um item?', ['Utilidade, durabilidade e condições de uso.', 'Somente a embalagem.', 'A quantidade de anúncios.', 'A opinião de uma pessoa desconhecida.'], 0, 'A utilidade e a durabilidade também ajudam a avaliar uma compra.'],
                    ['O que pode reduzir desperdício de alimentos?', ['Planejar refeições e verificar o que já há em casa.', 'Comprar sem conferir a despensa.', 'Descartar alimentos sem verificar.', 'Preparar sempre mais do que será usado.'], 0, 'Planejar refeições ajuda a usar melhor os alimentos disponíveis.'],
                    ['Reutilizar um produto é sempre adequado?', ['Sim, mesmo quando não é seguro.', 'Pode ser uma opção quando for útil e segura.', 'Não, nunca.', 'Sim, sem considerar as condições.'], 1, 'A reutilização depende de ser apropriada e segura.'],
                    ['Como cuidar melhor de um produto?', ['Seguir as orientações de uso e conservação.', 'Ignorar todas as instruções.', 'Usá-lo de qualquer forma.', 'Molhá-lo sempre.'], 0, 'Seguir as orientações pode ajudar a conservar o produto.'],
                    ['O consumo consciente exige que todas as pessoas façam a mesma escolha?', ['Sim.', 'Não; as possibilidades e necessidades variam.', 'Sim, todos têm o mesmo orçamento.', 'Não, pois escolhas não têm consequências.'], 1, 'As decisões dependem da necessidade e da realidade de cada pessoa.'],
                ]),
            ],
            'seguros-e-protecao' => [
                $aula('seguro-de-vida', 'Noções sobre seguro de vida', 'Conheça o objetivo e as condições de um seguro de vida.', 'O seguro de vida pode prever pagamentos ou serviços para pessoas indicadas quando ocorre uma situação coberta, conforme o contrato. As condições variam: é preciso verificar quem está protegido, quais eventos estão incluídos, os limites, os custos e as exclusões.\n\nA contratação deve ser avaliada por adultos responsáveis pela família. Ler o contrato e perguntar sobre termos que não estejam claros ajuda a entender o que está sendo contratado. Um seguro não substitui conversas sobre planejamento e proteção familiar.', ['Um responsável lê quem são as pessoas indicadas na apólice.', 'A família confere quais situações estão cobertas.', 'Uma pessoa pergunta sobre termos que não entendeu.', 'O contrato é guardado em local conhecido pelos responsáveis.', 'A família compara condições antes de decidir.'], [
                    ['O que pode estar previsto em um seguro de vida?', ['Coberturas descritas no contrato para situações específicas.', 'Pagamento de qualquer despesa sem condições.', 'Proteção contra todos os imprevistos.', 'Rendimento garantido.'], 0, 'As coberturas e condições são definidas no contrato.'],
                    ['O que é importante verificar?', ['Pessoas protegidas, coberturas, limites e exclusões.', 'Somente o nome do produto.', 'A cor do documento.', 'Uma promessa sem registro.'], 0, 'Esses detalhes ajudam a compreender a proteção prevista.'],
                    ['Um seguro cobre toda situação possível?', ['Sim, sempre.', 'Não; há condições e exclusões no contrato.', 'Sim, se for anunciado na internet.', 'Não, nenhum contrato pode explicar coberturas.'], 1, 'A cobertura depende das condições contratadas e pode ter exclusões.'],
                    ['Quem deve avaliar uma contratação familiar?', ['Os adultos responsáveis, lendo e comparando as condições.', 'Um adolescente sozinho, sem informações.', 'Um perfil anônimo.', 'Qualquer pessoa que peça senha.'], 0, 'A decisão cabe aos responsáveis pela contratação, com informação clara.'],
                    ['O que fazer diante de um termo desconhecido?', ['Pedir explicação antes de decidir.', 'Assinar sem ler.', 'Ignorar o contrato.', 'Compartilhar códigos de acesso.'], 0, 'Esclarecer dúvidas antes de contratar ajuda a entender as condições.'],
                ]),
                $aula('seguro-saude', 'Seguro e plano de saúde: o que observar', 'Compare rede, serviços, prazos e condições de atendimento.', 'Produtos de assistência à saúde podem ter redes, serviços, limites e regras diferentes. Antes de contratar, os responsáveis devem verificar onde há atendimento, quais serviços fazem parte, os prazos aplicáveis, os custos e como buscar ajuda.\n\nLeia as condições por fontes oficiais e não se baseie apenas em uma propaganda. As necessidades de saúde são pessoais; dúvidas sobre atendimento devem ser conversadas com os responsáveis e com profissionais adequados.', ['A família confere quais unidades fazem parte da rede de atendimento.', 'Um responsável lê as condições para consultas e exames.', 'A pessoa verifica canais oficiais para tirar dúvidas sobre cobertura.', 'A família anota contatos de atendimento previstos no contrato.', 'Antes de decidir, compara custos e serviços oferecidos.'], [
                    ['O que comparar em uma cobertura de saúde?', ['Rede, serviços, custos e condições.', 'Somente a propaganda.', 'A cor do cartão.', 'A quantidade de anúncios.'], 0, 'Esses fatores ajudam a conhecer as condições do serviço.'],
                    ['A rede de atendimento pode variar?', ['Sim; deve ser conferida nas condições atualizadas.', 'Não, todas são iguais.', 'Sim, mas não precisa verificar.', 'Não, porque não existe rede.'], 0, 'A rede e as condições dependem do produto contratado.'],
                    ['Quem deve avaliar a contratação de um serviço de saúde para a família?', ['Os responsáveis, com informações oficiais.', 'Uma criança sozinha.', 'Um anúncio sem identificação.', 'Alguém que peça senha.'], 0, 'Os responsáveis devem estudar as condições e buscar informações confiáveis.'],
                    ['Onde esclarecer dúvidas sobre cobertura?', ['Nos canais oficiais e documentos do serviço.', 'Em mensagens sem fonte.', 'Em comentários aleatórios.', 'Com uma promessa verbal de desconhecido.'], 0, 'Os canais oficiais são apropriados para confirmar as condições.'],
                    ['O que uma propaganda sozinha informa?', ['Necessariamente todos os detalhes do contrato.', 'Não necessariamente; é importante ler as condições.', 'A garantia de atendimento em qualquer lugar.', 'Todas as exceções.'], 1, 'A propaganda pode resumir; o contrato apresenta condições importantes.'],
                ]),
                $aula('seguro-residencial', 'Proteção residencial', 'Veja coberturas e cuidados para proteger a casa e os bens.', 'Um seguro residencial pode oferecer coberturas para situações especificadas no contrato. Os eventos cobertos, limites, franquias e exclusões variam entre produtos. A família deve verificar se os bens e situações que considera importantes estão incluídos.\n\nCuidados preventivos também ajudam a proteger a residência, como manter equipamentos em boas condições e saber como agir em uma emergência. Seguro e prevenção têm funções diferentes e não eliminam todos os riscos.', ['A família confere se uma cobertura residencial inclui a situação que deseja proteger.', 'Um responsável verifica limites e franquias antes de contratar.', 'A casa mantém contatos de emergência acessíveis aos moradores.', 'A família guarda documentos importantes em local protegido.', 'Um morador lê como comunicar uma ocorrência à seguradora.'], [
                    ['O que pode variar entre seguros residenciais?', ['Coberturas, limites, franquias e exclusões.', 'Somente o nome da seguradora.', 'A data de nascimento dos vizinhos.', 'Nada; todos os contratos são iguais.'], 0, 'As condições variam e precisam ser verificadas em cada contrato.'],
                    ['O seguro elimina todos os riscos da casa?', ['Sim.', 'Não; prevenção continua importante.', 'Sim, desde que seja caro.', 'Não, pois nenhuma prevenção funciona.'], 1, 'Seguro não elimina riscos; medidas preventivas ainda são úteis.'],
                    ['O que verificar sobre uma cobertura?', ['Se a situação e os bens desejados estão incluídos.', 'Somente o anúncio.', 'A cor da casa.', 'A opinião sem fonte.'], 0, 'É importante conferir se o contrato inclui a situação considerada.'],
                    ['O que é franquia em alguns contratos?', ['Uma participação ou valor previsto nas condições em certas situações.', 'Uma cobertura ilimitada.', 'O nome de um imóvel.', 'Um rendimento.'], 0, 'A franquia é uma condição financeira que deve ser entendida no contrato.'],
                    ['Como saber como comunicar uma ocorrência?', ['Ler as orientações e guardar os contatos oficiais.', 'Procurar qualquer perfil na internet.', 'Enviar senhas por mensagem.', 'Esperar sem consultar as regras.'], 0, 'As orientações contratuais explicam os canais e procedimentos.'],
                ]),
                $aula('protegendo-o-patrimonio', 'Protegendo o patrimônio', 'Combine prevenção, organização e informação para reduzir riscos.', 'Patrimônio inclui bens e recursos que têm importância para a pessoa ou família. Protegê-lo pode envolver cuidados preventivos, organização de documentos e compreensão de contratos. Seguros são uma possibilidade, mas devem ser avaliados junto com as necessidades, custos e limites da cobertura.\n\nNão existe uma proteção que impeça todos os problemas. Um plano simples pode listar bens importantes, documentos, contatos úteis e ações preventivas. Informações financeiras e documentos devem ser guardados com cuidado e compartilhados apenas com pessoas autorizadas.', ['A família mantém documentos importantes organizados e protegidos.', 'Um responsável registra os contatos úteis em caso de emergência.', 'A casa verifica equipamentos e cuidados preventivos.', 'Antes de contratar proteção, a família compara condições e custos.', 'Informações pessoais não são enviadas a desconhecidos.'], [
                    ['O que pode fazer parte da proteção do patrimônio?', ['Prevenção, organização e compreensão de contratos.', 'Somente comprar um produto sem ler condições.', 'Compartilhar documentos publicamente.', 'Ignorar riscos e custos.'], 0, 'A proteção pode reunir diferentes cuidados e decisões informadas.'],
                    ['Um seguro impede todos os problemas?', ['Sim, em qualquer situação.', 'Não; ele oferece somente as coberturas previstas.', 'Sim, se for divulgado por um influenciador.', 'Não, porque contratos não existem.'], 1, 'A cobertura é limitada às condições previstas, e riscos não desaparecem.'],
                    ['Como guardar documentos importantes?', ['Em local protegido e acessível aos responsáveis.', 'Em qualquer página pública.', 'Enviando para desconhecidos.', 'Compartilhando senhas.'], 0, 'Guardar documentos com cuidado ajuda a proteger informações da família.'],
                    ['O que avaliar ao comparar proteções?', ['Necessidade, condições, custos e limites.', 'Somente o nome mais conhecido.', 'Uma promessa de cobertura total.', 'A cor do anúncio.'], 0, 'Comparar esses aspectos ajuda a entender o que cada opção oferece.'],
                    ['Com quem compartilhar dados e documentos pessoais?', ['Somente com pessoas autorizadas e quando necessário.', 'Com qualquer contato online.', 'Em redes sociais abertas.', 'Com quem pedir códigos por mensagem.'], 0, 'Dados pessoais devem ser protegidos e compartilhados com cuidado.'],
                ]),
            ],
        ];
    }

    private static function dados(): array
    {
        $dados = [
            'educacao-fiscal' => [
                'nome' => 'Educação Fiscal',
                'descricao' => 'Cidadania, função social dos tributos e controle dos gastos públicos.',
                'bg' => '#dcebe9',
                'fg' => '#1b7473',
                'icone' => '<path d="M3 21h18M5 21V10m4 11V10m6 11V10m4 11V10M3 10l9-6 9 6z"/>',
                'conteudos' => [
                    [
                        'slug' => 'o-que-e-educacao-fiscal',
                        'titulo' => 'O que é Educação Fiscal',
                        'resumo' => 'Entenda a relação entre tributos, serviços públicos e participação cidadã.',
                        'tempo' => '8 min',
                        'nivel' => 'Básico',
                        'conceito' => 'Educação Fiscal é o processo de aprendizagem que ajuda as pessoas a compreenderem como os tributos são arrecadados, por que são cobrados e como os recursos públicos devem ser utilizados. Ela mostra que o dinheiro público está relacionado à vida de toda a população, pois pode financiar serviços como escolas, hospitais, iluminação, transporte e saneamento.\n\nA Educação Fiscal também ensina que pagar tributos não é a única responsabilidade do cidadão. É importante conhecer os direitos, exigir documentos fiscais, acompanhar as decisões do governo e observar se os recursos estão sendo aplicados corretamente. Essa participação é chamada de controle social.\n\nQuando a população entende o funcionamento da arrecadação e do orçamento público, consegue participar de forma mais consciente das decisões coletivas e cobrar transparência dos governantes.',
                        'exemplos' => [
                            'Ao comprar um produto, pedir a nota fiscal ajuda a registrar a operação e permite comprovar a compra.',
                            'Quando uma pessoa consulta o portal da transparência da prefeitura, pode acompanhar informações sobre despesas e investimentos públicos.',
                            'A comunidade pode participar de reuniões e audiências públicas para discutir melhorias para o bairro, como iluminação, transporte e escolas.',
                            'Se uma rua está precisando de reparos, os moradores podem registrar a solicitação nos canais oficiais e acompanhar a resposta do poder público.',
                            'Ao conversar sobre a importância dos serviços públicos e dos tributos, estudantes também ajudam a divulgar informações sobre cidadania fiscal.',
                        ],
                        'quiz' => self::questoes([
                            ['O que é Educação Fiscal?', [
                                'Aprender apenas a calcular o salário.',
                                'Compreender a relação entre tributos, recursos públicos e cidadania.',
                                'Estudar somente como abrir uma empresa.',
                                'Aprender a evitar todos os pagamentos obrigatórios.',
                            ], 1, 'A Educação Fiscal ajuda a entender a arrecadação, o uso do dinheiro público e a participação da sociedade.'],
                            ['Qual atitude representa o exercício da cidadania fiscal?', [
                                'Ignorar como o governo utiliza os recursos.',
                                'Evitar pedir documentos fiscais.',
                                'Acompanhar a aplicação do dinheiro público.',
                                'Acreditar que o orçamento não deve ser conhecido.',
                            ], 2, 'Acompanhar os gastos públicos e cobrar transparência são formas de participação cidadã.'],
                            ['Para que serve a nota fiscal?', [
                                'Registrar uma compra ou prestação de serviço.',
                                'Definir o salário de todos os trabalhadores.',
                                'Substituir o documento de identidade.',
                                'Garantir que nenhum produto apresente defeito.',
                            ], 0, 'A nota fiscal registra a operação e contém informações importantes sobre a compra ou serviço.'],
                            ['O que é controle social?', [
                                'A proibição de a população conhecer o orçamento.',
                                'A participação da sociedade no acompanhamento das ações públicas.',
                                'O controle das compras feitas em lojas privadas.',
                                'A substituição de todos os órgãos públicos por empresas.',
                            ], 1, 'Controle social é a participação da população no acompanhamento e na fiscalização das políticas e dos gastos públicos.'],
                            ['Qual área pode receber recursos do orçamento público?', [
                                'Somente lojas particulares.',
                                'Apenas festas privadas.',
                                'Somente contas pessoais dos governantes.',
                                'Saúde, educação, transporte e saneamento.',
                            ], 3, 'O orçamento público pode financiar serviços e políticas que atendem à população.'],
                            ['O que é transparência pública?', [
                                'Disponibilizar informações sobre ações e gastos do poder público.',
                                'Manter todas as despesas escondidas.',
                                'Divulgar apenas informações sem importância.',
                                'Impedir que cidadãos façam perguntas.',
                            ], 0, 'A transparência permite que a sociedade conheça informações e acompanhe a administração pública.'],
                            ['Qual é uma forma de acompanhar os gastos de uma prefeitura?', [
                                'Consultar somente comentários sem fonte.',
                                'Acessar o portal da transparência e informações oficiais.',
                                'Esperar que outra pessoa faça tudo.',
                                'Compartilhar valores sem verificar.',
                            ], 1, 'Portais oficiais de transparência disponibilizam informações sobre receitas, despesas e contratos.'],
                            ['Por que os tributos são importantes para a sociedade?', [
                                'Porque substituem toda a renda das famílias.',
                                'Porque são usados exclusivamente em publicidade.',
                                'Porque ajudam a financiar serviços e políticas públicas.',
                                'Porque eliminam todos os problemas sociais automaticamente.',
                            ], 2, 'Os tributos compõem parte dos recursos usados para financiar serviços e ações públicas.'],
                            ['O que uma pessoa pode fazer ao perceber um problema em um serviço público?', [
                                'Registrar a solicitação em um canal oficial e acompanhar a resposta.',
                                'Destruir equipamentos públicos.',
                                'Espalhar informações sem verificar.',
                                'Deixar de participar da comunidade.',
                            ], 0, 'Utilizar canais oficiais ajuda a registrar demandas e permite acompanhar as providências.'],
                            ['A Educação Fiscal deve ser praticada por:', [
                                'Somente profissionais da contabilidade.',
                                'Apenas pessoas que trabalham no governo.',
                                'Somente empresários.',
                                'Toda a sociedade, com informação e participação.',
                            ], 3, 'A Educação Fiscal é importante para todos, pois os tributos e os serviços públicos fazem parte da vida coletiva.'],
                        ]),
                    ],
                ],
            ],

            'impostos-e-tributos' => [
                'nome' => 'Impostos e Tributos',
                'descricao' => 'Como funcionam os tributos no Brasil e quem paga cada um.',
                'bg' => '#f6e3dd',
                'fg' => '#c0472b',
                'icone' => '<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M14.5 8.5c-.5-.7-1.4-1-2.5-1-1.4 0-2.3.7-2.3 1.6 0 2.2 5 1 5 3.2 0 1-1 1.7-2.6 1.7-1.2 0-2.1-.4-2.6-1.2M12 6v1.5m0 7V16"/>',
                'conteudos' => [
                    [
                        'slug' => 'tributos-impostos-taxas-contribuicoes',
                        'titulo' => 'Tributos: impostos, taxas e contribuições',
                        'resumo' => 'Aprenda o que são tributos e entenda as diferenças entre impostos, taxas e contribuições.',
                        'tempo' => '8 min',
                        'nivel' => 'Básico',
                        'conceito' => 'Tributos são pagamentos obrigatórios instituídos por lei e cobrados pelo poder público. Eles ajudam a financiar atividades do Estado e serviços oferecidos à população. No Brasil, a palavra tributo é uma categoria ampla que inclui impostos, taxas e contribuições, entre outras espécies previstas na legislação.\n\nO imposto não depende de um serviço específico prestado diretamente à pessoa que paga. A taxa, por sua vez, está relacionada ao exercício do poder de polícia ou a um serviço público específico e divisível, conforme as regras legais. As contribuições possuem finalidades determinadas pela Constituição e pelas leis.\n\nÉ importante lembrar que tributos não são a mesma coisa que preços de produtos ou serviços comprados em uma loja. A cobrança de cada tributo precisa ter fundamento legal e seguir as regras aplicáveis.',
                        'exemplos' => [
                            'IPTU: imposto municipal relacionado à propriedade de imóvel urbano.',
                            'IPVA: imposto estadual relacionado à propriedade de veículos automotores.',
                            'ICMS: imposto estadual que incide sobre determinadas operações relativas à circulação de mercadorias e serviços previstos em lei.',
                            'Taxa de coleta de resíduos: pode estar vinculada a um serviço público específico e divisível, conforme a legislação.',
                            'Contribuição previdenciária: contribuição social relacionada ao financiamento da seguridade social.',
                        ],
                        'quiz' => self::questoes([
                            ['O que é um tributo?', [
                                'Um pagamento sempre voluntário feito a uma loja.',
                                'Um pagamento obrigatório instituído por lei.',
                                'Uma doação feita a qualquer pessoa.',
                                'Um desconto escolhido pelo consumidor.',
                            ], 1, 'Tributo é uma obrigação prevista em lei e cobrada pelo poder público.'],
                            ['Qual alternativa apresenta espécies de tributos?', [
                                'Salário, comissão e gorjeta.',
                                'Aluguel, parcela e prestação.',
                                'Impostos, taxas e contribuições.',
                                'Desconto, promoção e lucro.',
                            ], 2, 'Impostos, taxas e contribuições são espécies de tributos.'],
                            ['Qual é uma característica do imposto?', [
                                'Não está vinculado a um serviço específico prestado diretamente ao contribuinte.',
                                'É sempre uma cobrança voluntária.',
                                'É cobrado apenas por lojas.',
                                'É sempre devolvido ao contribuinte no mesmo mês.',
                            ], 0, 'O imposto não exige uma contraprestação estatal específica e direta para quem paga.'],
                            ['O IPTU está relacionado principalmente:', [
                                'À compra de alimentos.',
                                'À propriedade de imóvel urbano.',
                                'Ao uso de transporte aéreo.',
                                'À matrícula em escola particular.',
                            ], 1, 'O IPTU é um imposto municipal relacionado à propriedade de imóvel urbano.'],
                            ['O IPVA é um imposto relacionado:', [
                                'À propriedade de veículos automotores.',
                                'À compra de material escolar.',
                                'À conta de água de uma residência.',
                                'À contratação de internet.',
                            ], 0, 'O IPVA é um imposto estadual relacionado à propriedade de veículos automotores.'],
                            ['Uma taxa pode estar relacionada:', [
                                'A qualquer compra em supermercado.',
                                'Ao pagamento de salário.',
                                'A um serviço público específico e divisível, conforme a lei.',
                                'À escolha de uma marca de roupa.',
                            ], 2, 'A taxa pode decorrer de serviço público específico e divisível ou do exercício do poder de polícia.'],
                            ['A contribuição previdenciária é relacionada:', [
                                'Ao financiamento da seguridade social.',
                                'Ao pagamento de compras em lojas.',
                                'À compra de imóveis urbanos exclusivamente.',
                                'À cobrança de mensalidade escolar privada.',
                            ], 0, 'A contribuição previdenciária integra as contribuições sociais ligadas à seguridade social.'],
                            ['Quem pode instituir tributos?', [
                                'Qualquer pessoa física, sem regras.',
                                'Somente empresas privadas.',
                                'Os entes públicos competentes, respeitando a Constituição e as leis.',
                                'Qualquer loja que queira aumentar o preço.',
                            ], 2, 'A instituição e a cobrança de tributos dependem da competência prevista na Constituição e das regras legais.'],
                            ['Tributo e preço de um produto são a mesma coisa?', [
                                'Sim, todos os pagamentos são tributos.',
                                'Não. O preço é pago pela compra de um bem ou serviço; tributo é uma obrigação legal.',
                                'Sim, desde que o pagamento seja em dinheiro.',
                                'Não, porque produtos não podem ter preço.',
                            ], 1, 'O preço remunera uma compra ou serviço privado; o tributo decorre de uma obrigação prevista em lei.'],
                            ['Por que é importante conhecer os tributos?', [
                                'Para deixar de acompanhar os gastos.',
                                'Para confundir impostos com compras.',
                                'Para compreender obrigações, direitos e o financiamento das políticas públicas.',
                                'Para evitar qualquer participação cidadã.',
                            ], 2, 'Conhecer os tributos ajuda a entender a arrecadação e sua relação com o financiamento do Estado.'],
                        ]),
                    ],
                ],
            ],

            'orcamento-pessoal' => [
                'nome' => 'Orçamento Pessoal',
                'descricao' => 'Planejamento, controle de gastos e organização financeira.',
                'bg' => '#e1ece4',
                'fg' => '#1f7a4a',
                'icone' => '<path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0 0 4h14a1 1 0 0 1 1 1v3m0 0v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5"/><path d="M20 11h-3a2 2 0 0 0 0 4h3z"/>',
                'conteudos' => [
                    [
                        'slug' => 'como-montar-orcamento-pessoal',
                        'titulo' => 'Como montar um orçamento pessoal',
                        'resumo' => 'Aprenda a organizar receitas, despesas, prioridades e objetivos.',
                        'tempo' => '8 min',
                        'nivel' => 'Básico',
                        'conceito' => 'Orçamento pessoal é uma ferramenta que ajuda a organizar o dinheiro que entra e o dinheiro que sai durante determinado período. As receitas são os valores recebidos, como salário, mesada ou renda de um trabalho. As despesas são os gastos, como alimentação, transporte, contas, estudos e lazer.\n\nPara montar um orçamento, primeiro é importante registrar todas as receitas e despesas. Depois, os gastos podem ser separados por categorias e comparados com o total recebido. Isso ajuda a identificar excessos, planejar compras e definir objetivos possíveis.\n\nO orçamento precisa ser acompanhado e atualizado. Uma reserva para imprevistos pode ajudar a lidar com despesas inesperadas. O objetivo não é deixar de aproveitar a vida, mas tomar decisões conscientes e evitar gastar mais do que se pode.',
                        'exemplos' => [
                            'Uma pessoa anota quanto recebe e quanto gasta com transporte, alimentação, estudos e lazer durante o mês.',
                            'Ao perceber que está gastando muito com lanches fora de casa, alguém define um limite para esse tipo de despesa.',
                            'Uma família compara o valor das contas fixas com a renda antes de assumir uma nova parcela.',
                            'Um estudante que recebe mesada separa uma parte para um objetivo, como comprar um livro ou material escolar.',
                            'Uma reserva financeira pode ajudar a pagar um conserto inesperado sem comprometer todas as despesas do mês.',
                        ],
                        'quiz' => self::questoes([
                            ['O que é orçamento pessoal?', [
                                'Uma lista de desejos sem relação com dinheiro.',
                                'Uma ferramenta para organizar receitas e despesas.',
                                'Um empréstimo feito pelo banco.',
                                'Um documento usado somente por empresas grandes.',
                            ], 1, 'O orçamento organiza o dinheiro recebido e os gastos de um período.'],
                            ['Qual alternativa é um exemplo de receita?', [
                                'Conta de energia.',
                                'Compra de roupas.',
                                'Salário ou mesada recebida.',
                                'Pagamento do transporte.',
                            ], 2, 'Receita é o dinheiro que entra, como salário, mesada ou pagamento por um trabalho.'],
                            ['Qual alternativa é uma despesa?', [
                                'Dinheiro recebido por um trabalho.',
                                'Mesada recebida.',
                                'Presente em dinheiro.',
                                'Pagamento da conta de internet.',
                            ], 3, 'Despesa é um gasto, como contas, alimentação, transporte ou lazer.'],
                            ['O que deve ser feito primeiro para organizar o orçamento?', [
                                'Registrar as receitas e as despesas.',
                                'Fazer compras sem planejamento.',
                                'Ignorar os gastos pequenos.',
                                'Contratar um empréstimo.',
                            ], 0, 'Registrar entradas e saídas permite conhecer a situação financeira.'],
                            ['Quando as despesas superam as receitas, ocorre:', [
                                'Superávit.',
                                'Déficit.',
                                'Lucro garantido.',
                                'Rendimento fixo.',
                            ], 1, 'Déficit acontece quando se gasta mais do que se recebe.'],
                            ['Qual é a função de uma reserva de emergência?', [
                                'Aumentar as compras por impulso.',
                                'Substituir todo o planejamento.',
                                'Ajudar a lidar com imprevistos financeiros.',
                                'Garantir que nunca haverá despesas.',
                            ], 2, 'A reserva pode ser usada em situações inesperadas, como um conserto urgente.'],
                            ['Por que separar despesas por categorias?', [
                                'Para dificultar o controle.',
                                'Para não saber onde o dinheiro é gasto.',
                                'Para aumentar automaticamente a renda.',
                                'Para identificar onde estão concentrados os gastos.',
                            ], 3, 'As categorias ajudam a perceber quais áreas consomem mais dinheiro.'],
                            ['O que é uma despesa fixa?', [
                                'Um gasto que costuma se repetir e ter valor previsível, como aluguel.',
                                'Uma compra que acontece uma única vez.',
                                'Um dinheiro recebido inesperadamente.',
                                'Um investimento que sempre dá lucro.',
                            ], 0, 'Despesas fixas costumam se repetir, embora seus valores possam variar em alguns casos.'],
                            ['Antes de comprar algo parcelado, é importante:', [
                                'Olhar somente o valor da primeira parcela.',
                                'Avaliar o valor total, as parcelas e se cabem no orçamento.',
                                'Ignorar as outras contas.',
                                'Considerar o limite do cartão como renda.',
                            ], 1, 'É importante verificar o custo total e se as parcelas cabem na renda e nas despesas.'],
                            ['Por que o orçamento deve ser revisado?', [
                                'Porque receitas e despesas podem mudar com o tempo.',
                                'Porque ele não pode ser usado por mais de um mês.',
                                'Porque os gastos não precisam ser registrados.',
                                'Porque revisar elimina todas as contas.',
                            ], 0, 'A revisão permite adaptar o planejamento às mudanças na renda, nos gastos e nos objetivos.'],
                        ]),
                    ],
                ],
            ],

            'investimentos' => [
                'nome' => 'Investimentos',
                'descricao' => 'Juros compostos, renda fixa, riscos e planejamento.',
                'bg' => '#e3e8f2',
                'fg' => '#2a5fa5',
                'icone' => '<path d="m3 17 6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
                'conteudos' => [
                    [
                        'slug' => 'juros-compostos',
                        'titulo' => 'Juros compostos',
                        'resumo' => 'Entenda os juros sobre juros e conheça cuidados básicos antes de investir.',
                        'tempo' => '8 min',
                        'nivel' => 'Intermediário',
                        'conceito' => 'Investir significa aplicar recursos em busca de um resultado futuro, considerando que existem riscos e condições diferentes em cada modalidade. Antes de investir, é importante definir um objetivo, conhecer o prazo em que o dinheiro poderá ficar aplicado e entender quanto risco é possível assumir.\n\nJuros compostos são calculados sobre o valor inicial acrescido dos juros acumulados nos períodos anteriores. Por isso, são conhecidos como juros sobre juros. O resultado depende do valor aplicado, da taxa, do tempo e das condições do investimento.\n\nA renda fixa possui regras de remuneração conhecidas ou vinculadas a indicadores, mas isso não significa que todo produto seja livre de riscos. A liquidez indica a facilidade e o prazo para resgatar o dinheiro. Também é importante verificar taxas, impostos, garantias aplicáveis e a instituição responsável.',
                        'exemplos' => [
                            'Em um exemplo hipotético, R$ 1.000 com rendimento de 10% em um período passa a R$ 1.100.',
                            'No período seguinte, os 10% incidem sobre R$ 1.100, e o saldo chega a R$ 1.210, antes de taxas e impostos.',
                            'Uma pessoa que pretende usar o dinheiro em poucos meses precisa observar a liquidez do investimento.',
                            'Antes de aplicar, alguém compara prazo, riscos, custos e regras de resgate de diferentes produtos.',
                            'Uma promessa de retorno muito alto e garantido deve ser analisada com cuidado, pois todo investimento envolve condições e riscos.',
                        ],
                        'quiz' => self::questoes([
                            ['O que são juros compostos?', [
                                'Juros calculados somente uma vez e nunca mais atualizados.',
                                'Juros calculados sobre o capital inicial mais os juros acumulados.',
                                'Um desconto aplicado em todas as compras.',
                                'Um valor que não depende do tempo.',
                            ], 1, 'Nos juros compostos, os juros acumulados são incorporados ao saldo e entram nos cálculos seguintes.'],
                            ['Por que os juros compostos são chamados de juros sobre juros?', [
                                'Porque os juros acumulados também passam a render juros.',
                                'Porque são cobrados apenas em compras à vista.',
                                'Porque não dependem de uma taxa.',
                                'Porque diminuem obrigatoriamente a cada período.',
                            ], 0, 'A cada período, o saldo atualizado se torna a base para o cálculo dos juros seguintes.'],
                            ['Um valor hipotético de R$ 1.000 rende 10% em cada período. Qual o saldo após dois períodos, com juros compostos e sem custos?', [
                                'R$ 1.100.',
                                'R$ 1.200.',
                                'R$ 1.210.',
                                'R$ 1.300.',
                            ], 2, 'Primeiro período: R$ 1.100. Segundo período: R$ 1.100 × 1,10 = R$ 1.210.'],
                            ['O que significa liquidez de um investimento?', [
                                'A possibilidade e o prazo para transformar o investimento em dinheiro disponível.',
                                'A quantidade de propagandas sobre o produto.',
                                'A certeza de que nunca haverá perdas.',
                                'O valor do salário de quem investe.',
                            ], 0, 'Liquidez está relacionada à facilidade e ao prazo para resgatar o dinheiro.'],
                            ['O que deve ser avaliado antes de investir?', [
                                'Somente a propaganda.',
                                'Risco, prazo, liquidez e custos.',
                                'Apenas o nome do investimento.',
                                'Somente a opinião de amigos.',
                            ], 1, 'Esses fatores ajudam a verificar se o produto combina com os objetivos e as condições de quem investe.'],
                            ['O que é renda fixa?', [
                                'Um investimento cujo retorno segue regras ou indicadores definidos previamente.',
                                'Um investimento sem nenhuma regra.',
                                'Uma modalidade que sempre rende o mesmo valor em qualquer situação.',
                                'Uma compra parcelada no cartão.',
                            ], 0, 'Na renda fixa, a forma de remuneração é definida por regras, taxas ou indicadores, embora existam riscos.'],
                            ['Um investimento com maior possibilidade de retorno pode também apresentar:', [
                                'Ausência total de riscos.',
                                'Risco maior.',
                                'Garantia de lucro diário.',
                                'Resgate sempre imediato.',
                            ], 1, 'Em geral, a possibilidade de retorno maior pode vir acompanhada de riscos maiores.'],
                            ['Por que é importante desconfiar de promessas de lucro alto e garantido?', [
                                'Porque todo investimento é proibido.',
                                'Porque nenhuma aplicação pode render.',
                                'Porque promessas desse tipo podem esconder riscos ou golpes.',
                                'Porque o dinheiro não pode ser guardado.',
                            ], 2, 'Promessas de retorno alto e garantido merecem cuidado e verificação das informações e da instituição.'],
                            ['O que é diversificação?', [
                                'Colocar todos os recursos em uma única opção.',
                                'Distribuir os recursos entre diferentes investimentos.',
                                'Investir sem conhecer o produto.',
                                'Resgatar todo o dinheiro diariamente.',
                            ], 1, 'Diversificar distribui os recursos e pode reduzir a concentração em um único tipo de investimento.'],
                            ['Qual atitude é mais adequada para quem está começando a estudar investimentos?', [
                                'Investir sem pesquisar.',
                                'Escolher apenas pelo retorno prometido.',
                                'Pedir dinheiro emprestado para investir sem planejamento.',
                                'Estudar os produtos, entender os riscos e definir objetivos.',
                            ], 3, 'Conhecimento, planejamento e avaliação de riscos são passos importantes antes de investir.'],
                        ]),
                    ],
                ],
            ],

            'credito-e-dividas' => [
                'nome' => 'Crédito e Dívidas',
                'descricao' => 'Cartão de crédito, empréstimos, juros e consumo consciente.',
                'bg' => '#f6e1e6',
                'fg' => '#b0345a',
                'icone' => '<rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/>',
                'conteudos' => [
                    [
                        'slug' => 'cartao-de-credito-e-rotativo',
                        'titulo' => 'Cartão de crédito e juros do rotativo',
                        'resumo' => 'Entenda como funciona o crédito, o cartão e os cuidados para evitar dívidas.',
                        'tempo' => '8 min',
                        'nivel' => 'Básico',
                        'conceito' => 'Crédito é a possibilidade de utilizar um valor ou comprar algo agora e realizar o pagamento depois, de acordo com as condições combinadas. Cartões de crédito, empréstimos e financiamentos são exemplos de operações de crédito. Eles podem ajudar em determinadas situações, mas precisam ser utilizados com planejamento.\n\nQuando a fatura do cartão não é paga integralmente, o valor que fica em aberto pode entrar em uma modalidade de financiamento, como o crédito rotativo, conforme as regras do produto. Essa operação pode gerar juros e outros encargos. Por isso, pagar apenas uma parte da fatura pode aumentar o custo da dívida.\n\nAntes de contratar crédito, é importante comparar taxas, prazo, parcelas e Custo Efetivo Total (CET). Também é necessário avaliar se os pagamentos cabem no orçamento. O limite do cartão não é dinheiro extra: é um valor que poderá precisar ser pago depois.',
                        'exemplos' => [
                            'Uma pessoa recebe a fatura do cartão e confere todas as compras antes do vencimento.',
                            'Se não puder pagar o valor total, ela verifica as opções oferecidas e compara o custo total antes de decidir.',
                            'Antes de fazer um empréstimo, alguém compara o CET, a quantidade de parcelas e o total que será pago.',
                            'Um estudante evita tratar o limite disponível do cartão como se fosse parte da renda mensal.',
                            'Uma família organiza as parcelas já existentes antes de assumir uma nova compra financiada.',
                        ],
                        'quiz' => self::questoes([
                            ['O que é crédito?', [
                                'Dinheiro que não precisa ser devolvido em nenhuma situação.',
                                'A possibilidade de utilizar recursos agora e pagar depois, conforme condições combinadas.',
                                'Um desconto obrigatório em todas as compras.',
                                'Uma forma de eliminar despesas.',
                            ], 1, 'Crédito permite antecipar o uso de recursos, mas cria uma obrigação de pagamento conforme o contrato.'],
                            ['O limite do cartão de crédito deve ser entendido como:', [
                                'Renda extra que pertence ao consumidor.',
                                'Dinheiro que não precisa ser pago.',
                                'Um valor disponibilizado para compras e que deverá ser pago conforme a fatura.',
                                'Uma poupança automática.',
                            ], 2, 'O limite não é renda: as compras realizadas geram uma fatura que precisa ser paga.'],
                            ['O que pode acontecer quando a fatura não é paga integralmente?', [
                                'O saldo em aberto pode ser financiado e gerar encargos.',
                                'A dívida desaparece automaticamente.',
                                'O banco é obrigado a cancelar todas as compras.',
                                'O limite vira dinheiro gratuito.',
                            ], 0, 'O saldo não pago pode entrar em uma modalidade de financiamento, com juros e encargos.'],
                            ['O que significa CET?', [
                                'Cadastro Especial de Tarifas.',
                                'Custo Efetivo Total de uma operação de crédito.',
                                'Crédito Extra Temporário.',
                                'Controle de Entrada de Trabalho.',
                            ], 1, 'O CET reúne os custos de uma operação de crédito e ajuda a comparar propostas.'],
                            ['Antes de contratar um empréstimo, é importante comparar:', [
                                'Somente a cor do cartão.',
                                'Apenas o valor da primeira parcela.',
                                'Taxas, CET, prazo e valor total a pagar.',
                                'Somente o nome da instituição.',
                            ], 2, 'Comparar o custo total e as condições ajuda a escolher com mais informação.'],
                            ['O que é crédito rotativo?', [
                                'Uma modalidade que pode financiar o saldo não pago da fatura do cartão.',
                                'Um desconto dado em compras à vista.',
                                'Uma conta de poupança.',
                                'Um tipo de salário.',
                            ], 0, 'O crédito rotativo pode incidir sobre parte da fatura que não foi paga, conforme as regras vigentes.'],
                            ['Qual atitude ajuda a evitar dívidas no cartão?', [
                                'Ignorar as compras parceladas.',
                                'Acompanhar os gastos e planejar o pagamento da fatura.',
                                'Usar todo o limite disponível.',
                                'Deixar todas as faturas vencerem.',
                            ], 1, 'Acompanhar as compras e planejar os pagamentos reduz o risco de acumular dívidas.'],
                            ['O que é uma compra parcelada?', [
                                'Uma compra sem preço definido.',
                                'Uma compra paga em várias prestações.',
                                'Uma compra que não aparece na fatura.',
                                'Uma compra que nunca precisa ser quitada.',
                            ], 1, 'No parcelamento, o pagamento é dividido em prestações, que devem ser consideradas no orçamento.'],
                            ['Por que é importante conferir a fatura do cartão?', [
                                'Para identificar compras, valores e possíveis cobranças incorretas.',
                                'Para aumentar automaticamente o limite.',
                                'Para evitar conhecer os gastos.',
                                'Para transformar crédito em renda.',
                            ], 0, 'Conferir a fatura ajuda a acompanhar os gastos e identificar eventuais erros ou cobranças desconhecidas.'],
                            ['Qual comportamento demonstra uso consciente do crédito?', [
                                'Contratar empréstimos sem conhecer as condições.',
                                'Fazer compras sem verificar a renda.',
                                'Comparar custos e assumir parcelas que cabem no orçamento.',
                                'Considerar que toda dívida é sempre vantajosa.',
                            ], 2, 'O uso consciente exige conhecer as condições e avaliar a capacidade de pagamento.'],
                        ]),
                    ],
                ],
            ],

            'economia' => [
                'nome' => 'Economia',
                'descricao' => 'Inflação, IPCA, Selic e conceitos que influenciam o dia a dia.',
                'bg' => '#f4e8d4',
                'fg' => '#b07a00',
                'icone' => '<path d="M3 3v18h18"/><path d="M8 17v-5m4 5V8m4 9v-3"/>',
                'conteudos' => [
                    [
                        'slug' => 'o-que-e-inflacao',
                        'titulo' => 'O que é inflação',
                        'resumo' => 'Entenda por que os preços mudam e como isso afeta o poder de compra.',
                        'tempo' => '8 min',
                        'nivel' => 'Básico',
                        'conceito' => 'Inflação é o aumento generalizado dos preços de bens e serviços ao longo do tempo. Quando os preços sobem, a mesma quantia de dinheiro tende a comprar menos produtos e serviços. Isso significa uma redução do poder de compra quando a renda não acompanha a alta dos preços.\n\nNo Brasil, o Índice Nacional de Preços ao Consumidor Amplo (IPCA), calculado pelo IBGE, é a principal referência para acompanhar a inflação ao consumidor. O índice considera uma cesta de produtos e serviços consumidos pelas famílias, como alimentação, transporte, habitação e saúde.\n\nA taxa Selic é a taxa básica de juros da economia, definida pelo Comitê de Política Monetária do Banco Central. Ela influencia outras taxas de juros e as condições de crédito e investimentos. Inflação, juros e atividade econômica estão relacionados, mas não são a mesma coisa.',
                        'exemplos' => [
                            'Se um conjunto de produtos custava R$ 100 e passa a custar R$ 105, o preço desse conjunto aumentou 5%.',
                            'Quando alimentos e transporte ficam mais caros, uma família pode precisar reorganizar as despesas do mês.',
                            'Se a renda permanece igual enquanto os preços aumentam, o dinheiro compra menos do que antes.',
                            'Uma pessoa pode comparar preços e planejar as compras para entender melhor como as mudanças afetam seu orçamento.',
                            'Mudanças na taxa Selic podem influenciar os juros de empréstimos, financiamentos e algumas aplicações financeiras.',
                        ],
                        'quiz' => self::questoes([
                            ['O que é inflação?', [
                                'A queda de todos os preços durante um dia.',
                                'O aumento generalizado dos preços ao longo do tempo.',
                                'O aumento do salário de uma única pessoa.',
                                'A quantidade de dinheiro guardada em casa.',
                            ], 1, 'Inflação é o aumento generalizado dos preços de bens e serviços em determinado período.'],
                            ['O que tende a acontecer com o poder de compra quando os preços sobem e a renda não acompanha?', [
                                'Aumenta automaticamente.',
                                'Permanece sempre igual.',
                                'Diminui.',
                                'Não tem nenhuma relação com os preços.',
                            ], 2, 'Com a mesma renda e preços mais altos, é possível comprar menos bens e serviços.'],
                            ['Qual instituição calcula o IPCA?', [
                                'IBGE.',
                                'Receita Federal.',
                                'Banco do Brasil.',
                                'Câmara dos Deputados.',
                            ], 0, 'O Instituto Brasileiro de Geografia e Estatística (IBGE) calcula o IPCA.'],
                            ['O que o IPCA mede?', [
                                'A quantidade de empregos em uma empresa.',
                                'A variação de preços de uma cesta de bens e serviços consumidos pelas famílias.',
                                'O valor de todos os imóveis do país.',
                                'A taxa de aprovação nas escolas.',
                            ], 1, 'O IPCA acompanha a variação de preços de uma cesta de produtos e serviços consumidos pelas famílias.'],
                            ['O que é a taxa Selic?', [
                                'Um imposto municipal.',
                                'O preço médio dos alimentos.',
                                'A taxa básica de juros da economia brasileira.',
                                'Uma tarifa de transporte público.',
                            ], 2, 'A Selic é a taxa básica de juros definida pelo Comitê de Política Monetária do Banco Central.'],
                            ['Quem define a meta para a taxa Selic?', [
                                'O Comitê de Política Monetária do Banco Central.',
                                'Cada supermercado individualmente.',
                                'As escolas públicas.',
                                'Os consumidores em votação mensal.',
                            ], 0, 'O Copom, órgão do Banco Central, decide a meta para a taxa Selic.'],
                            ['Se os preços sobem e a renda não muda, o que acontece com o dinheiro?', [
                                'Passa a comprar mais produtos.',
                                'Mantém sempre o mesmo poder de compra.',
                                'Pode comprar menos produtos e serviços.',
                                'Deixa de existir.',
                            ], 2, 'A alta dos preços reduz o poder de compra quando a renda não acompanha essa variação.'],
                            ['Qual é um exemplo de item que pode fazer parte dos gastos acompanhados pela inflação?', [
                                'Alimentação.',
                                'Número de curtidas em uma rede social.',
                                'Quantidade de páginas de um livro escolar.',
                                'Cor de um automóvel.',
                            ], 0, 'Alimentação é uma das categorias de consumo consideradas nos índices de preços ao consumidor.'],
                            ['Como a alta dos juros pode afetar o crédito?', [
                                'Pode tornar empréstimos e financiamentos mais caros.',
                                'Faz todas as dívidas desaparecerem.',
                                'Garante que todo empréstimo seja gratuito.',
                                'Impede qualquer compra à vista.',
                            ], 0, 'A taxa básica influencia outras taxas da economia e pode afetar o custo do crédito.'],
                            ['Qual atitude ajuda a lidar com aumentos de preços no dia a dia?', [
                                'Comprar sem comparar valores.',
                                'Ignorar o orçamento.',
                                'Planejar as compras e comparar preços.',
                                'Assumir dívidas sem avaliar os custos.',
                            ], 2, 'Comparar preços e planejar as despesas ajuda a adaptar o orçamento às mudanças.'],
                        ]),
                    ],
                ],
            ],
        ];

        $novasDisciplinas = self::disciplinasNovas();
        $dados = array_merge($dados, [
            'reserva-emergencia' => $novasDisciplinas['reserva-emergencia'],
            'consumo-consciente' => $novasDisciplinas['consumo-consciente'],
            'seguros-e-protecao' => $novasDisciplinas['seguros-e-protecao'],
        ]);

        foreach (self::conteudosNovasDisciplinas() as $slug => $conteudos) {
            $dados[$slug]['conteudos'] = array_merge($dados[$slug]['conteudos'], $conteudos);
        }

        foreach ([self::conteudosAdicionais(), self::conteudosComplementares()] as $grupo) {
            foreach ($grupo as $slug => $conteudos) {
                if (isset($dados[$slug])) {
                    $dados[$slug]['conteudos'] = array_merge($dados[$slug]['conteudos'], $conteudos);
                }
            }
        }

        $leiturasComplementares = [
            'educacao-fiscal' => 'Acompanhar esse tema também significa observar como as decisões públicas afetam as pessoas. Informações sobre receitas, despesas, serviços e resultados ajudam a formar uma opinião com base em fatos. Quando encontrar dados, confira de onde vieram, a que período se referem e se estão atualizados.\n\nA participação pode começar com atitudes simples: conversar sobre necessidades coletivas, fazer perguntas em canais oficiais e acompanhar respostas. O diálogo respeitoso e o acesso a informações confiáveis ajudam a comunidade a entender os desafios e a cobrar melhorias de forma responsável.',
            'impostos-e-tributos' => 'Para compreender esse assunto, vale separar conceitos que às vezes aparecem juntos: tributo é uma categoria ampla; imposto, taxa e contribuição têm características próprias. As regras podem depender do tipo de operação e do ente público competente. Por isso, exemplos ajudam a estudar, mas uma situação específica deve ser conferida em fontes oficiais.\n\nA arrecadação faz parte das receitas públicas e seu uso é planejado no orçamento, dentro das regras legais. Consultar documentos fiscais e informações governamentais permite entender melhor o que está sendo cobrado e como os recursos públicos são apresentados à sociedade.',
            'orcamento-pessoal' => 'O planejamento funciona melhor quando representa a realidade. Registre valores recebidos e gastos sem compartilhar dados pessoais, observe quais despesas são recorrentes e considere também os gastos que aparecem de vez em quando. Uma visão completa ajuda a evitar que pequenas despesas ou parcelas futuras passem despercebidas.\n\nMetas precisam ser possíveis e podem mudar. Se surgir uma nova necessidade, reveja prioridades e ajuste os prazos. Conversar com a família ou com um adulto de confiança pode ajudar nas decisões que envolvem dinheiro, especialmente antes de assumir compromissos ou fornecer informações pessoais.',
            'investimentos' => 'Estudar esse tema não significa que exista um retorno certo. Todo produto tem regras, prazos, custos e riscos que precisam ser compreendidos. Compare informações equivalentes e confira se a instituição e o produto podem ser consultados em fontes oficiais. Não tome decisões apenas por anúncios, mensagens ou promessas de ganhos rápidos.\n\nO objetivo e o prazo fazem diferença: dinheiro que pode ser necessário em breve exige atenção à facilidade de resgate e às condições. Para quem ainda está aprendendo, o mais importante é compreender os conceitos e conversar com um responsável de confiança antes de movimentar recursos ou fornecer dados.',
            'credito-e-dividas' => 'Crédito é um compromisso com pagamentos futuros. Antes de aceitar uma oferta, confira quem está oferecendo, leia as condições, compare o custo total e pense se as parcelas cabem junto com as despesas essenciais. Uma parcela aparentemente pequena pode pesar quando se soma a outros compromissos.\n\nMantenha senhas e códigos em segredo e confirme cobranças por canais oficiais. Se houver dificuldade para entender uma proposta ou uma fatura, peça explicações a um adulto de confiança e à instituição responsável. Organizar datas e valores ajuda a acompanhar compromissos sem recorrer a novas dívidas sem planejamento.',
            'economia' => 'Indicadores econômicos resumem informações de muitos preços e atividades, mas não contam toda a experiência de cada pessoa. O resultado de uma média pode ser diferente do que uma família percebe, pois cada uma consome produtos e serviços em proporções distintas. Observe sempre o período, a fonte e o que o indicador realmente mede.\n\nPreços e juros podem ser influenciados por vários fatores ao mesmo tempo. Por isso, evite explicar uma mudança usando apenas uma causa. Comparar informações de fontes oficiais e acompanhar os dados ao longo do tempo ajuda a entender tendências sem confundir uma variação isolada com uma regra geral.',
            'reserva-emergencia' => 'Uma reserva é construída de acordo com a realidade de cada família. Para planejar, considere despesas importantes, valores que entram e a possibilidade de guardar sem deixar de atender necessidades essenciais. Metas menores e acompanhadas ao longo do tempo podem ajudar a criar o hábito.\n\nAntes de escolher onde deixar o dinheiro, leia as regras, os custos e o prazo de acesso. Não existe uma opção que sirva para todas as pessoas, e uma promessa de retorno não substitui a avaliação de segurança e liquidez. Converse com um responsável de confiança e consulte informações oficiais antes de movimentar recursos.',
            'consumo-consciente' => 'Decisões de compra podem ser influenciadas por anúncios, promoções, notificações e pela vontade de acompanhar outras pessoas. Reconhecer esses estímulos ajuda a fazer uma pausa e avaliar se o produto atende a uma necessidade, se o preço cabe no orçamento e se existem alternativas.\n\nPlanejar não significa abrir mão de tudo o que dá prazer. Significa escolher com informação e respeitar os próprios limites. Uma lista, um período de espera e uma conversa com alguém de confiança podem ajudar a reduzir compras impulsivas e a evitar desperdícios.',
            'seguros-e-protecao' => 'Proteções e seguros ajudam a lidar com riscos específicos, mas cada contrato define limites, condições e situações que não estão cobertas. Por isso, é importante ler os documentos, comparar custos e verificar como solicitar atendimento. Um anúncio ou uma explicação resumida não substitui as condições completas.\n\nMedidas preventivas também são importantes: organizar documentos, cuidar da casa e conhecer contatos úteis pode reduzir riscos e facilitar uma resposta. Seguros não evitam todos os imprevistos nem garantem pagamento em qualquer situação. Dúvidas sobre contratação devem ser conversadas com os adultos responsáveis e esclarecidas por canais oficiais.',
        ];

        foreach ($dados as $slug => &$disciplina) {
            $leitura = $leiturasComplementares[$slug] ?? '';
            foreach ($disciplina['conteudos'] as &$conteudo) {
                $conteudo['conceito'] .= "\n\nLeitura complementar: {$conteudo['titulo']}\n\n" . $leitura;
            }
            unset($conteudo);
        }
        unset($disciplina);

        $exemplosDoDiaADia = [
            'o-que-e-educacao-fiscal' => ['A turma consulta o site da prefeitura para descobrir onde pedir manutenção de uma praça.', 'Moradores comparam a informação de uma obra com o que observam no bairro e enviam uma dúvida pelo canal oficial.'],
            'orcamento-publico' => ['Uma família acompanha a divulgação de uma nova unidade de saúde prevista no orçamento local.', 'Um estudante participa de uma consulta pública da escola ou do município sobre melhorias necessárias.'],
            'nota-fiscal-e-cidadania' => ['Ao comprar um tênis, a família guarda a nota para consultar a política de troca.', 'Depois de contratar um conserto, o cliente confere se o serviço e o valor aparecem corretamente no documento fiscal.'],
            'tributos-impostos-taxas-contribuicoes' => ['Ao pagar uma taxa ligada a um serviço específico, a pessoa confere a descrição e as regras da cobrança.', 'Em uma conversa sobre impostos, alguém separa o conceito de tributo dos preços de uma compra particular.'],
            'tributos-no-consumo' => ['Ao comparar duas marcas de um mesmo produto, o consumidor verifica o preço final e as informações da nota.', 'Uma pessoa consulta a discriminação de valores da compra em vez de presumir quanto corresponde a cada custo.'],
            'competencias-tributarias' => ['Um morador pesquisa no portal municipal informações sobre o IPTU do imóvel da família.', 'Uma família verifica no site oficial do estado as orientações sobre o IPVA do veículo.'],
            'impostos-no-dia-a-dia' => ['Ao conversar sobre uma conta de serviço, a família consulta a descrição dos valores antes de tirar conclusões.', 'Uma pessoa confere em fonte oficial a que tipo de situação um imposto está relacionado.'],
            'tributos-e-servicos-publicos' => ['Moradores acompanham no portal público a previsão de gastos com a reforma de uma escola.', 'Uma comunidade verifica atualizações oficiais sobre a coleta de lixo e registra um problema no canal adequado.'],
            'como-montar-orcamento-pessoal' => ['Um estudante anota a mesada recebida e os gastos com lanche e transporte durante a semana.', 'A família revisa as despesas do mês antes de decidir se uma nova assinatura cabe no orçamento.'],
            'metas-e-reserva' => ['Uma pessoa divide em etapas a economia para comprar um material escolar no próximo semestre.', 'A família planeja como lidar com um conserto inesperado sem usar o dinheiro destinado às contas essenciais.'],
            'necessidades-e-desejos' => ['Antes de comprar um jogo, alguém verifica se já pagou o transporte e o material de estudo do mês.', 'Uma família compara modelos de mochila e escolhe uma opção que atende à necessidade e ao valor disponível.'],
            'registro-de-gastos' => ['Alguém anota os pequenos lanches da semana e percebe quanto gastou no total.', 'A família separa as compras de mercado, transporte e lazer para entender as despesas de cada grupo.'],
            'compras-planejadas' => ['Antes de comprar um fone, o estudante compara preços e verifica a garantia.', 'Uma família soma as parcelas de um eletrodoméstico com as contas que já vencem no mês.'],
            'juros-compostos' => ['Em uma atividade escolar, a turma compara como um valor cresce em diferentes períodos e taxas.', 'Antes de parcelar uma compra, a família confere se o valor informado inclui juros e outros custos.'],
            'juros-simples-e-compostos' => ['A turma calcula um exemplo com o mesmo valor inicial para perceber a diferença entre juros simples e compostos.', 'Ao comparar duas simulações, a família confere se o prazo e a taxa estão expressos no mesmo período.'],
            'risco-e-liquidez' => ['Uma pessoa verifica o prazo para resgatar uma aplicação antes de separar dinheiro para uma meta próxima.', 'Ao comparar opções, alguém lê as regras para saber se o valor pode variar ou ficar indisponível por um período.'],
            'objetivos-e-investimentos' => ['Uma família define se está guardando recursos para uma despesa próxima ou para um plano de longo prazo.', 'Antes de escolher um produto, um estudante conversa com um responsável e consulta as regras em fonte oficial.'],
            'protecao-contra-golpes-financeiros' => ['Uma pessoa recebe promessa de lucro garantido por mensagem e decide não enviar dinheiro antes de verificar a oferta.', 'Um estudante pede ajuda a um responsável ao receber um link que solicita senha ou código bancário.'],
            'cartao-de-credito-e-rotativo' => ['A família confere a fatura do cartão e identifica uma compra que não reconhece antes de falar com o banco.', 'Antes de parcelar a fatura, alguém verifica as condições e o total que poderá pagar.'],
            'custo-efetivo-total' => ['Ao pesquisar um empréstimo, uma pessoa compara o CET e o total das parcelas em propostas diferentes.', 'Uma família pede que a instituição explique todas as cobranças antes de assinar um financiamento.'],
            'planejamento-de-dividas' => ['Alguém organiza vencimentos em um calendário para não esquecer uma conta combinada.', 'A família entra em contato com a instituição por telefone oficial para entender opções de negociação.'],
            'parcelamento-e-orcamento' => ['Antes de comprar um aparelho parcelado, a pessoa soma as prestações que já tem.', 'Um calendário ajuda a família a lembrar as datas das parcelas e das contas fixas.'],
            'seguranca-em-operacoes-financeiras' => ['Ao receber uma mensagem sobre uma compra suspeita, a pessoa abre o aplicativo oficial sem clicar no link.', 'Um estudante nunca informa o código recebido por SMS e pede ajuda a um adulto de confiança.'],
            'o-que-e-inflacao' => ['A família compara o preço de itens básicos em semanas diferentes para planejar as compras.', 'Uma pessoa revê o orçamento quando transporte e alimentação ficam mais caros.'],
            'ipca-e-precos' => ['Uma família percebe que a alta de um item que compra muito pode afetar seu orçamento de forma diferente da média.', 'Um estudante consulta o período e a fonte de um dado de inflação antes de compartilhar a informação.'],
            'selic-e-juros' => ['Ao ouvir uma notícia sobre a Selic, uma família pesquisa a explicação em um canal oficial do Banco Central.', 'Uma pessoa compara as condições de crédito oferecidas, pois as taxas podem variar entre instituições e produtos.'],
            'oferta-e-demanda' => ['Uma feira recebe menos frutas após uma semana de chuva e alguns preços mudam.', 'Em época de volta às aulas, a procura por certos materiais aumenta e as famílias pesquisam várias lojas.'],
            'crescimento-e-emprego' => ['Uma loja que recebe mais pedidos pode organizar turnos ou contratar ajuda conforme sua necessidade.', 'Uma família observa como mudanças no trabalho e na renda afetam o planejamento das despesas.'],
            'escolhas-de-consumo' => ['Uma pessoa anota o item e o preço que deseja comprar e espera até o dia seguinte para decidir.', 'Um estudante silencia notificações de lojas durante a semana para se concentrar na lista de necessidades.', 'A família confere o orçamento antes de aceitar uma oferta apresentada por um influenciador.'],
            'como-comecar-reserva-emergencia' => ['A família escolhe uma pequena meta inicial e acompanha o valor guardado sem comprometer contas essenciais.', 'Um responsável separa a reserva dos valores destinados às compras planejadas.', 'A família ajusta a quantia guardada quando surgem novas despesas importantes.'],
            'introducao-a-seguros-e-protecao' => ['Um responsável confere o telefone oficial da seguradora antes de pedir orientação sobre uma cobertura.', 'A família compara limites e franquias de duas propostas antes de decidir.', 'Uma pessoa anota o prazo e o canal oficial para comunicar uma ocorrência.'],
            'definindo-meta-da-reserva' => ['A família registra despesas essenciais e escolhe uma etapa de economia possível.', 'Uma pessoa revisa a meta quando sua renda muda.'],
            'onde-deixar-a-reserva' => ['Um responsável verifica o prazo de resgate antes de escolher uma opção.', 'A família compara custos e regras em materiais oficiais.'],
            'quando-usar-a-reserva' => ['A família usa uma parte do valor para um reparo urgente e necessário.', 'Depois do gasto, alguém anota o valor utilizado para rever o plano.'],
            'comecar-a-guardar-aos-poucos' => ['Uma pessoa guarda uma pequena quantia quando isso cabe no orçamento.', 'A família retoma o hábito de guardar quando suas despesas permitem.'],
            'gatilhos-de-consumo' => ['Alguém remove aplicativos de compras da tela inicial para evitar abrir ofertas por impulso.', 'Um estudante espera passar a empolgação antes de decidir sobre um item desejado.'],
            'publicidade-e-influenciadores' => ['Uma pessoa procura avaliações independentes depois de ver uma divulgação patrocinada.', 'A família confere as condições de uma promoção fora da rede social onde ela apareceu.'],
            'planejando-compras' => ['Alguém compara o preço por quilo de dois pacotes de alimentos.', 'Um estudante combina um limite de gastos antes de sair com os amigos.'],
            'durabilidade-e-desperdicio' => ['Uma família conserta um objeto quando o reparo é seguro e adequado.', 'Na cozinha, as refeições da semana são planejadas para aproveitar os alimentos.'],
            'seguro-de-vida' => ['Um responsável confere como atualizar as pessoas indicadas na apólice.', 'A família guarda uma cópia das condições do seguro em local conhecido.'],
            'seguro-saude' => ['A família verifica os canais de atendimento antes de precisar deles.', 'Um responsável confirma a rede disponível em uma fonte atualizada.'],
            'seguro-residencial' => ['Os moradores anotam os contatos oficiais para comunicar uma ocorrência.', 'A família confere se os bens importantes estão dentro das condições contratadas.'],
            'protegendo-o-patrimonio' => ['Documentos importantes são guardados em local protegido e organizado.', 'A família combina quem deve ser avisado diante de uma emergência.'],
        ];

        $questoesExtrasNovosTemas = [
            'escolhas-de-consumo' => [
                ['O que pode funcionar como gatilho de consumo?', ['Uma contagem regressiva de promoção.', 'Uma lista planejada.', 'Um orçamento mensal.', 'A comparação de preços.'], 0, 'Promoções com prazo curto podem pressionar a decisão.'],
                ['Como decidir sobre algo não essencial?', ['Fazer uma pausa e verificar necessidade e orçamento.', 'Comprar assim que aparecer um anúncio.', 'Usar todo o limite disponível.', 'Decidir apenas pela quantidade de curtidas.'], 0, 'Uma pausa ajuda a decidir sem pressão e considerando o orçamento.'],
            ],
            'como-comecar-reserva-emergencia' => [
                ['A meta da reserva deve considerar:', ['A realidade e as despesas da família.', 'O mesmo valor para todas as pessoas.', 'Uma promessa de rendimento.', 'Somente o limite de crédito.'], 0, 'A meta precisa ser compatível com a situação da família.'],
                ['O que é importante ao escolher onde deixar a reserva?', ['Entender acesso, regras, custos e riscos.', 'Seguir qualquer anúncio.', 'Escolher sem ler condições.', 'Compartilhar senhas para pedir ajuda.'], 0, 'É importante conhecer as condições e a facilidade de acesso ao dinheiro.'],
            ],
            'introducao-a-seguros-e-protecao' => [
                ['O que é uma exclusão no seguro?', ['Uma situação que não está incluída na cobertura.', 'Uma garantia de pagamento total.', 'Um desconto automático.', 'Um tipo de investimento.'], 0, 'Exclusões descrevem situações que não fazem parte da cobertura contratada.'],
                ['O que fazer se uma condição do contrato não estiver clara?', ['Pedir explicação antes de decidir.', 'Assinar sem ler.', 'Confiar somente no anúncio.', 'Enviar senha por mensagem.'], 0, 'Entender as condições antes de contratar ajuda a tomar uma decisão informada.'],
            ],
        ];

        $bancoQuestoesPorTema = [
            'reserva-emergencia' => [
                ['Ao estudar {titulo}, o que ajuda a planejar a reserva?', ['Considerar as despesas e possibilidades reais da família.', 'Usar o mesmo valor para todas as famílias.', 'Deixar de pagar contas essenciais.', 'Seguir uma promessa de rendimento.'], 0, 'A reserva deve ser planejada conforme as despesas e possibilidades da família.'],
                ['O que avaliar antes de escolher onde deixar a reserva?', ['Acesso ao dinheiro, regras, custos e riscos.', 'Somente o anúncio.', 'Apenas a cor do aplicativo.', 'Uma promessa sem condições.'], 0, 'É importante compreender as condições e o acesso aos recursos.'],
                ['Se não for possível guardar dinheiro em certo mês, o que fazer?', ['Rever o plano sem comprometer necessidades essenciais.', 'Pegar qualquer empréstimo.', 'Deixar de pagar contas importantes.', 'Tentar recuperar o valor em uma oferta arriscada.'], 0, 'O planejamento pode ser ajustado de acordo com a realidade da família.'],
                ['Qual situação combina com o objetivo da reserva?', ['Uma despesa inesperada e necessária.', 'Uma compra por impulso.', 'Um presente sem planejamento.', 'Uma promoção que termina hoje.'], 0, 'A reserva pode ajudar a lidar com imprevistos importantes.'],
                ['Onde buscar ajuda para entender uma opção financeira?', ['Com um responsável e em informações oficiais.', 'Em mensagem de um desconhecido.', 'Em anúncio com promessa garantida.', 'Compartilhando senhas.'], 0, 'Responsáveis e canais oficiais podem ajudar a compreender regras e riscos.'],
            ],
            'consumo-consciente' => [
                ['Ao estudar {titulo}, qual atitude ajuda a evitar uma compra por impulso?', ['Fazer uma pausa e avaliar a necessidade.', 'Comprar assim que surgir um anúncio.', 'Usar todo o limite disponível.', 'Decidir pela contagem regressiva.'], 0, 'Uma pausa ajuda a reconhecer a necessidade e decidir sem pressão.'],
                ['Como avaliar uma publicidade de produto?', ['Conferir condições e comparar informações.', 'Considerar toda promessa como garantia.', 'Comprar sem verificar o preço.', 'Enviar dados pessoais ao anunciante.'], 0, 'Pesquisar condições ajuda a entender o que está sendo oferecido.'],
                ['O que considerar antes de finalizar uma compra?', ['Necessidade, orçamento e opções disponíveis.', 'Somente a quantidade de curtidas.', 'Apenas a primeira parcela.', 'A opinião de um desconhecido.'], 0, 'Esses fatores apoiam uma decisão mais consciente.'],
                ['Qual hábito ajuda a planejar compras?', ['Usar uma lista e conferir o que já existe em casa.', 'Comprar sem olhar a despensa.', 'Ignorar os preços.', 'Levar tudo que aparece em promoção.'], 0, 'Uma lista e a conferência do que já existe ajudam a evitar compras desnecessárias.'],
                ['Como reduzir desperdício ao consumir?', ['Planejar o uso e escolher produtos adequados à necessidade.', 'Comprar mais do que será usado.', 'Descartar itens sem verificar.', 'Trocar produtos em bom estado por impulso.'], 0, 'Planejar o uso ajuda a aproveitar melhor os recursos.'],
            ],
            'seguros-e-protecao' => [
                ['Ao estudar {titulo}, o que define a proteção de um seguro?', ['As condições descritas no contrato.', 'Qualquer situação imaginada pelo cliente.', 'Somente o anúncio.', 'Uma promessa sem registro.'], 0, 'As coberturas dependem das condições do contrato.'],
                ['O que conferir antes de contratar?', ['Coberturas, limites, exclusões, custos e franquias.', 'Somente o nome do produto.', 'Apenas a cor do cartão.', 'Uma recomendação sem detalhes.'], 0, 'Esses itens ajudam a entender o alcance e as condições da proteção.'],
                ['O que é o prêmio do seguro?', ['O valor pago pela contratação da cobertura.', 'O valor de qualquer prejuízo.', 'Uma garantia de cobertura ilimitada.', 'Um tipo de franquia.'], 0, 'Prêmio é o pagamento previsto para contratar o seguro.'],
                ['O que fazer para comunicar uma ocorrência?', ['Seguir as condições e os canais oficiais indicados.', 'Enviar senhas por mensagem.', 'Usar um contato desconhecido.', 'Ignorar os prazos do contrato.'], 0, 'Os canais e procedimentos devem ser consultados nas informações oficiais e no contrato.'],
                ['Seguro substitui medidas de prevenção?', ['Não; prevenção e seguro têm funções diferentes.', 'Sim, elimina todos os riscos.', 'Sim, em qualquer situação.', 'Não, porque prevenção não ajuda.'], 0, 'O seguro não elimina riscos; medidas preventivas continuam importantes.'],
            ],
        ];

        foreach ($dados as $slug => &$disciplina) {
            foreach ($disciplina['conteudos'] as &$conteudo) {
                $novosExemplos = $exemplosDoDiaADia[$conteudo['slug']] ?? [];
                $conteudo['exemplos'] = array_merge($conteudo['exemplos'] ?? [], $novosExemplos);

                if (isset($questoesExtrasNovosTemas[$conteudo['slug']])) {
                    $conteudo['quiz'] = array_merge(
                        $conteudo['quiz'] ?? [],
                        self::questoes($questoesExtrasNovosTemas[$conteudo['slug']])
                    );
                }

                if (isset($bancoQuestoesPorTema[$slug])) {
                    $faltamQuestoes = max(0, 10 - count($conteudo['quiz'] ?? []));
                    $banco = $bancoQuestoesPorTema[$slug];
                    foreach ($banco as &$questaoExtra) {
                        $questaoExtra[0] = str_replace('{titulo}', $conteudo['titulo'], $questaoExtra[0]);
                    }
                    unset($questaoExtra);
                    $conteudo['quiz'] = array_merge(
                        $conteudo['quiz'] ?? [],
                        self::questoes(array_slice($banco, 0, $faltamQuestoes))
                    );
                }

                $explicacoes = array_map(
                    static fn (array $questao): string => $questao['explicacao'],
                    $conteudo['quiz'] ?? []
                );
                if ($explicacoes !== []) {
                    $conteudo['pontos'] = $explicacoes;
                }
            }
            unset($conteudo);
        }
        unset($disciplina);

        return $dados;
    }
}
