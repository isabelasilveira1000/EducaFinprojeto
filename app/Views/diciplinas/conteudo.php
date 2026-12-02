
<?php
/** @var array<string, mixed> $disciplina Disciplina atual. */
/** @var array<string, mixed> $conteudo Aula atual. */

if (
    !isset($disciplina, $conteudo) ||
    !is_array($disciplina) ||
    !is_array($conteudo)
) {
    http_response_code(500);
    exit('Os dados do conteúdo não foram enviados pelo controller.');
}

$quiz = is_array($conteudo['quiz'] ?? null)
    ? $conteudo['quiz']
    : [];

$exemplos = is_array($conteudo['exemplos'] ?? null)
    ? $conteudo['exemplos']
    : [];

$pontos = is_array($conteudo['pontos'] ?? null)
    ? $conteudo['pontos']
    : [];

$disciplinaSlug = (string) ($disciplina['slug'] ?? '');
$conteudoSlug = (string) ($conteudo['slug'] ?? '');

$disciplinaNome = (string) ($disciplina['nome'] ?? 'Disciplina');
$titulo = (string) ($conteudo['titulo'] ?? 'Conteúdo');
$resumo = (string) ($conteudo['resumo'] ?? '');
$tempo = (string) ($conteudo['tempo'] ?? 'Não informado');
$nivel = (string) ($conteudo['nivel'] ?? 'Não informado');

$conceito = str_replace(
    '\\n',
    "\n",
    (string) ($conteudo['conceito'] ?? '')
);
?>

<div
    class="ef-lesson"
    style="--bg-i:<?= e((string) ($disciplina['bg'] ?? '#0b5d3b')) ?>;--fg-i:<?= e((string) ($disciplina['fg'] ?? '#ffffff')) ?>"
>

    <!-- CABEÇALHO DA AULA -->

    <header class="ef-lesson-hero">

        <div class="ef-lesson-wrap">

            <p class="ef-crumb">

                <a href="<?= e(url('home/index')) ?>">
                    Início
                </a>

                <span aria-hidden="true">/</span>

                <a href="<?= e(url('disciplina/show/' . $disciplinaSlug)) ?>">
                    <?= e($disciplinaNome) ?>
                </a>

                <span aria-hidden="true">/</span>

                <b><?= e($titulo) ?></b>

            </p>

            <span class="ef-lesson-pill">
                <?= e($disciplinaNome) ?>
            </span>

            <h1><?= e($titulo) ?></h1>

            <p class="ef-lesson-intro">
                <?= e($resumo) ?>
            </p>

            <div class="ef-lesson-meta">

                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>

                    <?= e($tempo) ?> de leitura
                </span>

                <span><?= e($nivel) ?></span>

                <span>
                    <?= count($quiz) ?>
                    <?= count($quiz) === 1 ? 'questão' : 'questões' ?> no quiz
                </span>

            </div>

            <!-- ADICIONAR AO PLANO DE ESTUDOS -->

            <?php if (!empty($_SESSION['user_id'])): ?>

                <?php
                $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
                ?>

                <form
                    action="<?= e(url('plano/adicionar')) ?>"
                    method="POST"
                    class="ef-plan-add-form"
                >

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= e($_SESSION['csrf']) ?>"
                    >

                    <input
                        type="hidden"
                        name="disciplina_slug"
                        value="<?= e($disciplinaSlug) ?>"
                    >

                    <input
                        type="hidden"
                        name="conteudo_slug"
                        value="<?= e($conteudoSlug) ?>"
                    >

                    <button type="submit" class="ef-btn ef-lesson-plan-btn">
                        + Adicionar ao meu plano de estudos
                    </button>

                </form>

            <?php else: ?>

                <a
                    href="<?= e(url('user/login')) ?>"
                    class="ef-btn ef-lesson-plan-btn"
                >
                    Entre para adicionar ao plano
                </a>

            <?php endif; ?>

        </div>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->

    <main class="ef-lesson-wrap ef-lesson-main">

        <!-- MENU DA AULA -->

        <nav class="ef-lesson-index" aria-label="Nesta aula">

            <strong>Nesta aula</strong>

            <a href="#conceito">
                O conceito
            </a>

            <?php if ($pontos !== []): ?>

                <a href="#pontos">
                    Pontos para lembrar
                </a>

            <?php endif; ?>

            <a href="#exemplos">
                Exemplos práticos
            </a>

            <a href="#quiz">
                Quiz
            </a>

        </nav>

        <article class="ef-lesson-content">

            <!-- 01 - CONCEITO -->

            <section
                class="ef-lesson-section"
                id="conceito"
            >

                <span class="ef-lesson-step">
                    01 · ENTENDA
                </span>

                <h2>
                    O que é esse conceito?
                </h2>

                <div class="ef-lesson-paragraph">
                    <?= nl2br(e($conceito)) ?>
                </div>

            </section>

            <!-- 02 - PONTOS PARA LEMBRAR -->

            <?php if ($pontos !== []): ?>

                <section
                    class="ef-lesson-section ef-keypoints-section"
                    id="pontos"
                >

                    <span class="ef-lesson-step">
                        02 · REVISE
                    </span>

                    <h2>
                        Pontos para lembrar
                    </h2>

                    <p class="ef-keypoints-intro">
                        Ideias principais para retomar depois da leitura:
                    </p>

                    <ul class="ef-keypoints-list">

                        <?php foreach ($pontos as $ponto): ?>

                            <li>

                                <span
                                    class="ef-keypoint-check"
                                    aria-hidden="true"
                                >
                                    ✓
                                </span>

                                <span>
                                    <?= e((string) $ponto) ?>
                                </span>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </section>

            <?php endif; ?>

            <!-- 03 - EXEMPLOS -->

            <section
                class="ef-lesson-section"
                id="exemplos"
            >

                <span class="ef-lesson-step">
                    03 · VEJA NA PRÁTICA
                </span>

                <h2>
                    Exemplos do dia a dia
                </h2>

                <?php if ($exemplos !== []): ?>

                    <div class="ef-example-list">

                        <?php foreach ($exemplos as $i => $exemplo): ?>

                            <div class="ef-example-card">

                                <span class="ef-example-number">
                                    <?= str_pad(
                                        (string) ($i + 1),
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </span>

                                <p>
                                    <?= e((string) $exemplo) ?>
                                </p>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p>
                        Ainda não há exemplos cadastrados para esta aula.
                    </p>

                <?php endif; ?>

            </section>

            <!-- 04 - QUIZ -->

            <section
                class="ef-lesson-section ef-quiz-section"
                id="quiz"
            >

                <span class="ef-lesson-step">
                    04 · TESTE O QUE APRENDEU
                </span>

                <h2>
                    Hora do quiz!
                </h2>

                <p class="ef-quiz-intro">
                    Responda às questões e confira seu resultado no final.
                    Você pode tentar novamente quantas vezes quiser.
                </p>

                <?php if ($quiz !== []): ?>

                    <form
                        class="ef-quiz-form"
                        data-ef-quiz
                        data-progress-url="<?= !empty($_SESSION['user_id']) ? e(url('plano/concluirQuiz')) : '' ?>"
                    >

                        <?php if (!empty($_SESSION['user_id'])): ?>
                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                            <input type="hidden" name="disciplina_slug" value="<?= e($disciplinaSlug) ?>">
                            <input type="hidden" name="conteudo_slug" value="<?= e($conteudoSlug) ?>">
                        <?php endif; ?>

                        <?php foreach ($quiz as $i => $questao): ?>

                            <?php
                            $pergunta = (string) ($questao['pergunta'] ?? '');
                            $opcoes = is_array($questao['opcoes'] ?? null)
                                ? $questao['opcoes']
                                : [];

                            $resposta = (int) ($questao['resposta'] ?? -1);
                            $explicacao = (string) ($questao['explicacao'] ?? '');
                            ?>

                            <fieldset
                                class="ef-quiz-question"
                                data-correct="<?= $resposta ?>"
                                data-explanation="<?= e($explicacao) ?>"
                            >

                                <legend>

                                    <span>
                                        <?= $i + 1 ?>
                                    </span>

                                    <?= e($pergunta) ?>

                                </legend>

                                <div class="ef-quiz-options">

                                    <?php foreach ($opcoes as $j => $opcao): ?>

                                        <label class="ef-quiz-option">

                                            <input
                                                type="radio"
                                                name="questao_<?= $i ?>"
                                                value="<?= $j ?>"
                                                required
                                            >

                                            <span>
                                                <?= e((string) $opcao) ?>
                                            </span>

                                        </label>

                                    <?php endforeach; ?>

                                </div>

                                <p
                                    class="ef-quiz-feedback"
                                    hidden
                                    aria-live="polite"
                                ></p>

                            </fieldset>

                        <?php endforeach; ?>

                        <div class="ef-quiz-actions">

                            <button
                                class="ef-btn"
                                type="submit"
                            >
                                Ver meu resultado
                            </button>

                            <button
                                class="ef-quiz-reset"
                                type="reset"
                            >
                                Tentar novamente
                            </button>

                        </div>

                        <div
                            class="ef-quiz-result"
                            data-ef-quiz-result
                            role="status"
                            hidden
                        ></div>

                    </form>

                <?php else: ?>

                    <p>
                        Este conteúdo ainda não possui questões cadastradas.
                    </p>

                <?php endif; ?>

            </section>

            <!-- VOLTAR PARA A DISCIPLINA -->

            <div class="ef-lesson-back">

                <a href="<?= e(url('disciplina/show/' . $disciplinaSlug)) ?>">

                    ← Ver todos os conteúdos de
                    <?= e($disciplinaNome) ?>

                </a>

            </div>

        </article>

    </main>

</div>

<!-- FUNCIONAMENTO DO QUIZ -->

<script>
document.querySelectorAll('[data-ef-quiz]').forEach(form => {

    form.addEventListener('submit', function(event) {

        event.preventDefault();

        const questoes = form.querySelectorAll('.ef-quiz-question');

        let acertos = 0;
        let erros = 0;

        // Verifica se todas as questões foram respondidas.

        const incompleta = Array.from(questoes).some(questao => {
            return !questao.querySelector('input:checked');
        });

        if (incompleta) {
            alert('Responda a todas as questões antes de finalizar o quiz.');
            return;
        }

        // Corrige as questões.

        questoes.forEach(questao => {

            const correta = questao.dataset.correct;
            const explicacao = questao.dataset.explanation;

            const selecionada = questao.querySelector('input:checked');

            const feedback = questao.querySelector('.ef-quiz-feedback');

            const alternativaCorreta = questao.querySelector(
                `input[value="${correta}"]`
            );

            const textoCorreto = alternativaCorreta
                ? alternativaCorreta.parentElement.querySelector('span').textContent.trim()
                : '';

            feedback.hidden = false;

            if (selecionada.value === correta) {

                acertos++;

                feedback.textContent =
                    '✓ Você acertou! Muito bem! ' + explicacao;

                feedback.className =
                    'ef-quiz-feedback is-correct';

            } else {

                erros++;

                feedback.textContent =
                    '✗ Você errou! A resposta correta é: ' +
                    textoCorreto + '. ' + explicacao;

                feedback.className =
                    'ef-quiz-feedback is-incorrect';

            }

        });

        // Calcula o resultado.

        const total = questoes.length;

        const porcentagem = total > 0
            ? Math.round((acertos / total) * 100)
            : 0;

        let mensagem = '';

        if (porcentagem === 100) {

            mensagem = 'Excelente! Você acertou todas as questões!';

        } else if (porcentagem >= 70) {

            mensagem = ' Muito bem! Você está aprendendo bastante!';

        } else if (porcentagem >= 50) {

            mensagem = 'Bom trabalho! Continue estudando para melhorar!';

        } else {

            mensagem = ' Não desanime! Revise o conteúdo e tente novamente!';

        }

        const resultado = form.querySelector(
            '[data-ef-quiz-result]'
        );

        resultado.hidden = false;
        resultado.className = 'ef-quiz-result';

        resultado.innerHTML = `
            <div class="ef-result-heading">
                <div class="ef-result-title">
                    <span class="ef-result-kicker">RESULTADO DO QUIZ</span>
                    <h3>Quiz finalizado!</h3>
                </div>
                <div class="ef-result-score">
                ${acertos} <span>/ ${total}</span>
                </div>
            </div>

            <p>
                Você acertou ${acertos} de ${total} questões!
            </p>

            <div class="ef-result-details">
                <span>✓ ${acertos} acertos</span>
                <span>✗ ${erros} erros</span>
            </div>

            <div class="ef-result-progress">
                <div style="width: ${porcentagem}%"></div>
            </div>

            <p class="ef-result-message">
                ${mensagem}
            </p>

            <p class="ef-result-percentage">
                ${porcentagem}% de aproveitamento
            </p>
        `;

        const progressoSalvo = document.createElement('p');
        progressoSalvo.className = 'ef-quiz-progress-save';
        progressoSalvo.setAttribute('role', 'status');

        if (form.dataset.progressUrl) {
            progressoSalvo.textContent = 'Salvando seu progresso no plano...';
            resultado.appendChild(progressoSalvo);

            fetch(form.dataset.progressUrl, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin'
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Não foi possível salvar o progresso.');
                    }
                    return response.json();
                })
                .then(() => {
                    progressoSalvo.textContent =
                        'Conteúdo concluído e salvo no seu plano de estudos.';
                })
                .catch(() => {
                    progressoSalvo.textContent =
                        'Quiz finalizado, mas não foi possível salvar o progresso no plano.';
                });
        } else {
            progressoSalvo.textContent =
                'Entre na sua conta para salvar o progresso no plano de estudos.';
            resultado.appendChild(progressoSalvo);
        }

        resultado.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

    });

    // Reinicia o quiz.

    form.addEventListener('reset', function() {

        form.querySelectorAll('.ef-quiz-feedback').forEach(feedback => {

            feedback.hidden = true;
            feedback.textContent = '';
            feedback.className = 'ef-quiz-feedback';

        });

        const resultado = form.querySelector(
            '[data-ef-quiz-result]'
        );

        resultado.hidden = true;
        resultado.innerHTML = '';

    });

});
</script>
