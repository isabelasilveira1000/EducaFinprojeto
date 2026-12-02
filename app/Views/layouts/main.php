
<?php
/** @var string|null $title */
/** @var string|null $content */
/** @var string|null $disciplinaAtiva */

$pageTitle = isset($title) && is_string($title)
    ? $title
    : 'EducaFin - Educação Financeira';

$pageContent = isset($content) && is_string($content)
    ? $content
    : '';

require_once __DIR__ . '/../../Models/Disciplina.php';

$disciplinasMenu = \App\Models\Disciplina::all();

$ativa = isset($disciplinaAtiva) && is_string($disciplinaAtiva)
    ? $disciplinaAtiva
    : '';

$temaAtivo = $disciplinasMenu[$ativa] ?? null;

$logado = !empty($_SESSION['user_id']);

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

// Gera o endereço da primeira aula de cada disciplina.
$linkDisciplina = static function (array $d): string {
    $slug = (string) ($d['slug'] ?? '');
    $conteudos = $d['conteudos'] ?? [];

    if ($slug === '' || !is_array($conteudos) || empty($conteudos[0]['slug'])) {
        return url('home/index');
    }

    return url('disciplina/conteudo/' . $slug . '/' . $conteudos[0]['slug']);
};
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#073e2b">

    <title><?= e($pageTitle) ?></title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <!-- Fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,700;12..96,800&family=Source+Serif+4:opsz,wght@8..60,400;8..60,500&display=swap"
        rel="stylesheet"
    >

    <!-- CSS -->
    <link rel="stylesheet" href="<?= asset('css/styles.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/estilo.css') ?>">
    <link rel="stylesheet" href="<?= e(asset('css/educafin.css')) ?>?v=<?= filemtime(__DIR__ . '/../../../public/css/educafin.css') ?>">

</head>

<body id="page-top" class="ef-body">

    <!-- =====================================
         CABEÇALHO DO EDUCAFIN
    ====================================== -->

    <header
        class="ef-site-header"
        <?= is_array($temaAtivo)
            ? 'style="--header-bg:' . e($temaAtivo['bg']) .
              ';--header-fg:' . e($temaAtivo['fg']) . '"'
            : ''
        ?>
    >

        <!-- PARTE SUPERIOR -->
        <div class="ef-top">

            <!-- LOGO -->
            <a
                class="ef-brand"
                href="<?= e(url('home/index')) ?>"
                aria-label="EducaFin - Página inicial"
            >
                <span class="ef-logo" aria-hidden="true">Ef</span>

                <span>EducaFin</span>
            </a>

            <!-- PESQUISA -->
            <form
                class="ef-search"
                role="search"
                data-busca
                data-home="<?= e(url('home/index')) ?>"
            >

                <i class="fa-solid fa-magnifying-glass"
                   aria-hidden="true"></i>

                <input
                    type="search"
                    placeholder="Buscar um assunto: inflação, IPCA, orçamento..."
                    aria-label="Buscar um assunto"
                >

            </form>

        </div>


        <!-- MENU DE NAVEGAÇÃO -->
        <nav class="ef-nav" aria-label="Menu principal">

            <ul>

                <?php if (!$logado): ?>
                    <li>
                        <a class="ef-nav-auth ef-nav-auth-login" href="<?= e(url('user/login')) ?>">
                            <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                            Entrar
                        </a>
                    </li>
                    <li>
                        <a class="ef-nav-auth ef-nav-auth-register" href="<?= e(url('user/create')) ?>">
                            <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                            Cadastrar
                        </a>
                    </li>
                <?php endif; ?>

                <!-- DISCIPLINAS -->
                <?php foreach ($disciplinasMenu as $d): ?>

                    <?php
                    $slugDisciplina = (string) ($d['slug'] ?? '');
                    $nomeDisciplina = (string) ($d['nome'] ?? '');

                    if ($slugDisciplina === '' || $nomeDisciplina === '') {
                        continue;
                    }

                    $selecionada = $ativa === $slugDisciplina;
                    ?>

                    <li>

                        <a
                            href="<?= e($linkDisciplina($d)) ?>"
                            class="<?= $selecionada ? 'is-active' : '' ?>"
                            <?= $selecionada ? 'aria-current="page"' : '' ?>
                        >
                            <?= e($nomeDisciplina) ?>
                        </a>

                    </li>

                <?php endforeach; ?>


                <!-- ÁREA DO USUÁRIO -->
                <?php if ($logado): ?>

                    <li class="ef-right">

                        <a href="<?= e(url('user/perfil')) ?>">

                            <i class="fa-regular fa-user"
                               aria-hidden="true"></i>

                            Usuário

                        </a>

                    </li>

                    <!-- SAIR -->
                    <li>

                        <form
                            class="ef-logout"
                            method="post"
                            action="<?= e(url('user/logout')) ?>"
                        >

                            <input
                                type="hidden"
                                name="csrf"
                                value="<?= e($_SESSION['csrf']) ?>"
                            >

                            <button type="submit">

                                <i class="fa-solid fa-arrow-right-from-bracket"
                                   aria-hidden="true"></i>

                                Sair

                            </button>

                        </form>

                    </li>

                <?php endif; ?>

            </ul>

        </nav>

    </header>


    <!-- =====================================
         CONTEÚDO PRINCIPAL
    ====================================== -->

    <main class="ef-main" style="min-height: 70vh;">

        <?= $pageContent ?>

    </main>


    <!-- =====================================
         RODAPÉ
    ====================================== -->

    <footer class="ef-footer">

        <div class="ef-footer-decoration"></div>

        <div class="ef-foot-in">

            <!-- IDENTIDADE DO SITE -->
            <div class="ef-footer-about">

                <a
                    class="ef-footer-brand"
                    href="<?= e(url('home/index')) ?>"
                >

                    <span class="ef-footer-logo">Ef</span>

                    <span>EducaFin</span>

                </a>

                <p>
                    Aprender hoje para transformar o amanhã.
                    Educação fiscal e financeira para construir
                    escolhas mais conscientes e um futuro melhor.
                </p>

                <div class="ef-footer-social">

                    <span>
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <span>
                        <i class="fa-solid fa-coins"></i>
                    </span>

                    <span>
                        <i class="fa-solid fa-graduation-cap"></i>
                    </span>

                </div>

            </div>


            <!-- DISCIPLINAS -->
            <div class="ef-fcol">

                <h4>Explore as disciplinas</h4>

                <ul>

                    <?php foreach ($disciplinasMenu as $d): ?>

                        <li>

                            <a href="<?= e($linkDisciplina($d)) ?>">
                                <?= e($d['nome'] ?? '') ?>
                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>


            <!-- SOBRE -->
            <div class="ef-fcol">

                <h4>Conheça o EducaFin</h4>

                <ul>

                    <li><a href="#">Sobre o projeto</a></li>

                    <li><a href="#">Nossa proposta</a></li>

                    <li><a href="#">Fale conosco</a></li>

                </ul>

            </div>


            <!-- DESTAQUE -->
            <div class="ef-footer-message">

                <span class="ef-footer-message-icon">

                    <i class="fa-solid fa-lightbulb"></i>

                </span>

                <h4>Conhecimento é investimento!</h4>

                <p>
                    Quanto mais você aprende, melhores
                    escolhas pode fazer.
                </p>

            </div>

        </div>


        <!-- DIREITOS AUTORAIS -->
        <div class="ef-copy">

            <span>
                © <?= date('Y') ?> EducaFin
            </span>

            <span>
                Educação que transforma. Conhecimento que liberta.
            </span>

        </div>

    </footer>


    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="<?= asset('js/scripts.js') ?>" defer></script>

    <script src="<?= asset('js/educafin.js') ?>" defer></script>

    <script src="<?= asset('js/quiz-conteudo.js') ?>" defer></script>

</body>
</html>
