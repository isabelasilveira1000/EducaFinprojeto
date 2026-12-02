
<?php
/** @var array<int,array<string,mixed>> $aulas */
/** @var int $metaSemanal */
/** @var int $totalAulas */
/** @var int $aulasConcluidas */
/** @var int $progresso */
/** @var string $csrf */
/** @var array<string,mixed> $user */

$aulas = $aulas ?? [];
$metaSemanal = (int) ($metaSemanal ?? 0);
$totalAulas = (int) ($totalAulas ?? 0);
$aulasConcluidas = (int) ($aulasConcluidas ?? 0);
$progresso = (int) ($progresso ?? 0);
$csrf = $csrf ?? '';
$partesNome = preg_split('/\s+/', trim((string) ($user['name'] ?? ''))) ?: [];
$primeiroNome = $partesNome[0] ?? 'estudante';
$calendarioDias = $calendarioDias ?? [];
$calendarioMes = (string) ($calendarioMes ?? '');
$calendarioDiasEstudados = (int) ($calendarioDiasEstudados ?? 0);
$calendarioUrlAnterior = (string) ($calendarioUrlAnterior ?? '');
$calendarioUrlSeguinte = $calendarioUrlSeguinte ?? null;
$resultadosQuiz = $resultadosQuiz ?? [];
?>

<section class="ef-profile">

    <nav class="ef-crumb" aria-label="Você está em">
        <a href="<?= e(url('home/index')) ?>">Início</a> /
        <a href="<?= e(url('user/perfil')) ?>">Perfil</a> /
        <b>Plano de estudos</b>
    </nav>

    <header class="ef-plan-header">
        <span class="ef-plan-welcome">Bem-vindo, <?= e($primeiroNome) ?>!</span>
        <h1 class="ef-plan-title">Meu plano de estudos</h1>
        <p class="ef-sub">
            Acompanhe suas aulas, defina suas metas e avance no seu aprendizado.
        </p>
    </header>

    <!-- PAINEL DE PROGRESSO -->
    <div class="ef-plan-dashboard">

        <div class="ef-plan-stat">
            <span>📚</span>
            <div>
                <strong><?= $totalAulas ?></strong>
                <p>Aulas adicionadas</p>
            </div>
        </div>

        <div class="ef-plan-stat">
            <span>✓</span>
            <div>
                <strong><?= $aulasConcluidas ?></strong>
                <p>Aulas concluídas</p>
            </div>
        </div>

        <div class="ef-plan-stat">
            <span>✦</span>
            <div>
                <strong><?= $progresso ?>%</strong>
                <p>Progresso geral</p>
            </div>
        </div>

    </div>

    <!-- META SEMANAL -->
    <div class="ef-plan-goal">

        <div>
            <span>SUA META</span>
            <h2>Quantas horas você quer estudar por semana?</h2>
            <p>Escolha uma meta que combine com sua rotina.</p>
        </div>

        <form action="<?= e(url('plano/salvarMeta')) ?>" method="POST">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

            <label for="meta_semanal">Horas por semana</label>

            <input
                type="number"
                id="meta_semanal"
                name="meta_semanal"
                min="1"
                max="168"
                value="<?= $metaSemanal > 0 ? $metaSemanal : 5 ?>"
                required
            >

            <button type="submit" class="ef-btn">
                Salvar minha meta
            </button>
        </form>

    </div>

    <!-- BARRA DE PROGRESSO -->
    <div class="ef-plan-progress">

        <div class="ef-plan-head">
            <h2>Seu progresso</h2>
            <strong><?= $aulasConcluidas ?> de <?= $totalAulas ?></strong>
        </div>

        <div
            class="ef-bar"
            role="progressbar"
            aria-valuenow="<?= $progresso ?>"
            aria-valuemin="0"
            aria-valuemax="100"
        >
            <i style="width: <?= $progresso ?>%"></i>
        </div>

        <p><?= $progresso ?>% das aulas do seu plano foram concluídas.</p>

    </div>

    <!-- CALENDÁRIO DE ESTUDOS -->
    <section class="ef-study-calendar" aria-labelledby="study-calendar-title">
        <header class="ef-study-calendar-header">
            <div>
                <span class="ef-study-calendar-kicker">SEU RITMO</span>
                <h2 id="study-calendar-title">Dias de estudo</h2>
                <p>Os dias em que você concluiu uma aula ou um quiz ficam marcados aqui.</p>
            </div>

            <nav class="ef-study-calendar-nav" aria-label="Mudar mês do calendário">
                <a href="<?= e($calendarioUrlAnterior) ?>" aria-label="Mês anterior">‹</a>
                <strong><?= e($calendarioMes) ?></strong>
                <?php if (is_string($calendarioUrlSeguinte) && $calendarioUrlSeguinte !== ''): ?>
                    <a href="<?= e($calendarioUrlSeguinte) ?>" aria-label="Próximo mês">›</a>
                <?php else: ?>
                    <span aria-hidden="true">›</span>
                <?php endif; ?>
            </nav>
        </header>

        <div class="ef-study-calendar-weekdays" aria-hidden="true">
            <span>Seg</span><span>Ter</span><span>Qua</span><span>Qui</span>
            <span>Sex</span><span>Sáb</span><span>Dom</span>
        </div>

        <div class="ef-study-calendar-grid" role="group" aria-label="<?= e('Calendário de ' . $calendarioMes) ?>">
            <?php foreach ($calendarioDias as $celula): ?>
                <?php if ($celula === null): ?>
                    <span class="ef-study-calendar-day is-empty" aria-hidden="true"></span>
                <?php else: ?>
                    <span
                        class="ef-study-calendar-day<?= !empty($celula['estudou']) ? ' is-studied' : '' ?><?= !empty($celula['hoje']) ? ' is-today' : '' ?>"
                        aria-label="Dia <?= (int) $celula['dia'] ?><?= !empty($celula['estudou']) ? ', estudado' : '' ?>"
                    >
                        <time datetime="<?= e($celula['data']) ?>"><?= (int) $celula['dia'] ?></time>
                        <?php if (!empty($celula['estudou'])): ?>
                            <i aria-hidden="true">✓</i>
                        <?php endif; ?>
                    </span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <footer class="ef-study-calendar-footer">
            <span><i aria-hidden="true">✓</i> Dia com estudo</span>
            <strong><?= $calendarioDiasEstudados ?> <?= $calendarioDiasEstudados === 1 ? 'dia estudado' : 'dias estudados' ?> neste mês</strong>
        </footer>
    </section>

    <script>
        (() => {
            const calendar = document.querySelector('.ef-study-calendar');
            const navigation = calendar?.querySelector('.ef-study-calendar-nav');
            if (!calendar || !navigation) return;

            navigation.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    const direction = link.getAttribute('aria-label') === 'Mês anterior'
                        ? 'previous'
                        : 'next';
                    sessionStorage.setItem('ef-calendar-month-direction', direction);
                });
            });

            const direction = sessionStorage.getItem('ef-calendar-month-direction');
            if (direction) {
                sessionStorage.removeItem('ef-calendar-month-direction');
                calendar.classList.add(`is-entering-${direction}`);
            }
        })();
    </script>

    <section class="ef-plan-progress" aria-labelledby="quiz-results-title">
        <div class="ef-plan-head">
            <h2 id="quiz-results-title">Resultados dos quizzes</h2>
        </div>
        <?php if ($resultadosQuiz === []): ?>
            <p>Quando você finalizar um quiz, sua pontuação aparecerá aqui.</p>
        <?php else: ?>
            <div class="ef-plan-lesson-list">
                <?php foreach (array_slice($resultadosQuiz, 0, 10) as $resultadoQuiz): ?>
                    <?php
                    $dadosQuiz = \App\Models\Disciplina::findConteudo(
                        (string) $resultadoQuiz['disciplina'],
                        (string) $resultadoQuiz['conteudo']
                    );
                    ?>
                    <article class="ef-plan-lesson">
                        <div class="ef-plan-lesson-info">
                            <span class="ef-plan-lesson-subject">
                                <?= e($dadosQuiz['disciplina']['nome'] ?? (string) $resultadoQuiz['disciplina']) ?>
                            </span>
                            <h3><?= e($dadosQuiz['conteudo']['titulo'] ?? (string) $resultadoQuiz['conteudo']) ?></h3>
                            <p><?= (int) $resultadoQuiz['acertos'] ?> de <?= (int) $resultadoQuiz['total'] ?> respostas corretas · <?= e(date('d/m/Y H:i', strtotime((string) $resultadoQuiz['criado_em']))) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- LISTA DE AULAS -->
    <div class="ef-plan-lessons">

        <div class="ef-plan-section-heading">
            <div>
                <span>SEU CONTEÚDO</span>
                <h2>Minhas aulas</h2>
            </div>

            <a href="<?= e(url('home/index')) ?>" class="ef-btn">
                + Adicionar conteúdos
            </a>
        </div>

        <?php if (empty($aulas)): ?>

            <div class="ef-none">
                <h3>Seu plano ainda está vazio!</h3>
                <p>
                    Explore as disciplinas e adicione as aulas que deseja estudar.
                </p>
                <a href="<?= e(url('home/index')) ?>" class="ef-btn">
                    Explorar disciplinas
                </a>
            </div>

        <?php else: ?>

            <div class="ef-plan-lesson-list">

                <?php foreach ($aulas as $aula): ?>

                    <article class="ef-plan-lesson">

                        <div class="ef-plan-lesson-info">

                            <span class="ef-plan-lesson-subject">
                                <?= e($aula['disciplina']) ?>
                            </span>

                            <h3><?= e($aula['titulo']) ?></h3>

                            <p>
                                Tempo estimado:
                                <?= e((string) ($aula['tempo'] ?? 'Não informado')) ?>
                            </p>

                            <?php if (!empty($aula['concluido'])): ?>
                                <span class="ef-plan-status">
                                    ✓ Concluída
                                </span>
                            <?php else: ?>
                                <span class="ef-plan-status pending">
                                    Em andamento
                                </span>
                            <?php endif; ?>

                            <?php if (!empty($aula['completed_at'])): ?>
                                <p>
                                    Concluída em:
                                    <?= e(date('d/m/Y', strtotime($aula['completed_at']))) ?>
                                </p>
                            <?php endif; ?>

                        </div>

                        <div class="ef-plan-lesson-actions">

                            <a href="<?= e($aula['url']) ?>" class="ef-btn">
                                Acessar aula
                            </a>

                            <?php if (!empty($aula['concluido'])): ?>

                                <form action="<?= e(url('plano/reabrir/' . (int) $aula['id'])) ?>" method="POST">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="ef-plan-secondary-btn">
                                        Reabrir aula
                                    </button>
                                </form>

                            <?php else: ?>

                                <form action="<?= e(url('plano/concluir/' . (int) $aula['id'])) ?>" method="POST">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <button type="submit" class="ef-plan-complete-btn">
                                        Marcar como concluída
                                    </button>
                                </form>

                            <?php endif; ?>

                            <form
                                action="<?= e(url('plano/remover/' . (int) $aula['id'])) ?>"
                                method="POST"
                                onsubmit="return confirm('Deseja remover esta aula do seu plano?');"
                            >
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <button type="submit" class="ef-plan-remove-btn">
                                    Remover
                                </button>
                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</section>
