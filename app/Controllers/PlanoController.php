<?php

declare(strict_types=1);

namespace App\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use App\Models\User;
use App\Models\Disciplina;
use App\Models\StudyProgress;
use App\Models\StudyActivity;
use App\Models\QuizResultado;

class PlanoController extends BaseController
{
    // Exibe o plano de estudos.
    public function index(): void
    {
        $user = $this->requireLogin();

        $fusoHorario = new DateTimeZone('America/Sao_Paulo');
        $hoje = new DateTimeImmutable('today', $fusoHorario);
        $mesAtual = $hoje->modify('first day of this month');
        $mesSolicitado = (string) ($_GET['mes'] ?? '');
        $mesSelecionado = null;

        if (preg_match('/^\d{4}-\d{2}$/', $mesSolicitado)) {
            $mesSelecionado = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $mesSolicitado . '-01',
                $fusoHorario
            ) ?: null;

            if ($mesSelecionado?->format('Y-m') !== $mesSolicitado) {
                $mesSelecionado = null;
            }
        }

        $mesSelecionado ??= $mesAtual;
        if ($mesSelecionado > $mesAtual) {
            $mesSelecionado = $mesAtual;
        }

        $inicioMes = $mesSelecionado->modify('first day of this month');
        $inicioProximoMes = $inicioMes->modify('+1 month');
        $diasEstudados = StudyActivity::diasNoMes(
            (int) $user['id'],
            $inicioMes->format('Y-m-d'),
            $inicioProximoMes->format('Y-m-d')
        );
        $diasEstudadosMapa = array_fill_keys($diasEstudados, true);

        $celulasCalendario = array_fill(0, (int) $inicioMes->format('N') - 1, null);
        $quantidadeDias = (int) $inicioMes->format('t');
        for ($dia = 1; $dia <= $quantidadeDias; $dia++) {
            $dataDia = $inicioMes->setDate(
                (int) $inicioMes->format('Y'),
                (int) $inicioMes->format('n'),
                $dia
            );
            $chaveDia = $dataDia->format('Y-m-d');
            $celulasCalendario[] = [
                'dia' => $dia,
                'data' => $chaveDia,
                'estudou' => isset($diasEstudadosMapa[$chaveDia]),
                'hoje' => $chaveDia === $hoje->format('Y-m-d'),
            ];
        }
        while (count($celulasCalendario) % 7 !== 0) {
            $celulasCalendario[] = null;
        }

        $nomesMeses = [
            1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março',
            4 => 'Abril', 5 => 'Maio', 6 => 'Junho',
            7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro',
            10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
        ];
        $tituloMes = $nomesMeses[(int) $inicioMes->format('n')] .
            ' de ' . $inicioMes->format('Y');
        $urlMesAnterior = url(
            'plano/index?mes=' . $inicioMes->modify('-1 month')->format('Y-m')
        );
        $urlMesSeguinte = $inicioMes < $mesAtual
            ? url('plano/index?mes=' . $inicioProximoMes->format('Y-m'))
            : null;

        $registros = StudyProgress::allByUser((int) $user['id']);
        $resultadosQuiz = QuizResultado::allByUser((int) $user['id']);

        // Organiza os conteúdos disponíveis por disciplina.
        $disciplinas = Disciplina::all();
        $catalogo = [];

        foreach ($disciplinas as $disciplina) {
            foreach ($disciplina['conteudos'] as $conteudo) {
                $catalogo[
                    $disciplina['slug'] . '/' . $conteudo['slug']
                ] = [
                    'disciplina' => $disciplina['nome'],
                    'titulo' => $conteudo['titulo'],
                    'url' => url(
                        'disciplina/conteudo/' .
                        $disciplina['slug'] . '/' .
                        $conteudo['slug']
                    ),
                    'tempo' => $conteudo['tempo'] ?? 'Não informado',
                ];
            }
        }

        // Monta a lista de aulas adicionadas pelo usuário.
        $aulas = [];

        foreach ($registros as $registro) {
            $chave = $registro['disciplina_slug'] . '/' .
                     $registro['conteudo_slug'];

            if (!isset($catalogo[$chave])) {
                continue;
            }

            $dados = $catalogo[$chave];

            $aulas[] = [
                'id' => (int) $registro['id'],
                'disciplina' => $dados['disciplina'],
                'titulo' => $dados['titulo'],
                'url' => $dados['url'],
                'tempo' => $dados['tempo'],
                'concluido' => !empty($registro['completed_at']),
                'completed_at' => $registro['completed_at'],
            ];
        }

        $total = count($aulas);
        $feitos = count(array_filter(
            $aulas,
            static fn (array $aula): bool => $aula['concluido']
        ));

        $this->render('users/plano', [
            'title' => 'Meu plano de estudos',
            'user' => $user,
            'aulas' => $aulas,
            'resultadosQuiz' => $resultadosQuiz,
            'metaSemanal' => (int) ($user['meta_semanal'] ?? 0),
            'totalAulas' => $total,
            'aulasConcluidas' => $feitos,
            'progresso' => $total > 0
                ? (int) round($feitos / $total * 100)
                : 0,
            'calendarioDias' => $celulasCalendario,
            'calendarioMes' => $tituloMes,
            'calendarioDiasEstudados' => count($diasEstudados),
            'calendarioUrlAnterior' => $urlMesAnterior,
            'calendarioUrlSeguinte' => $urlMesSeguinte,
            'csrf' => $this->csrfToken(),
        ]);
    }

    // Adiciona uma aula ao plano.
    public function adicionar(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $user = $this->requireLogin();

        $disciplinaSlug = trim($_POST['disciplina_slug'] ?? '');
        $conteudoSlug = trim($_POST['conteudo_slug'] ?? '');

        $resultado = Disciplina::findConteudo(
            $disciplinaSlug,
            $conteudoSlug
        );

        if ($resultado === null) {
            http_response_code(404);
            exit('Conteúdo não encontrado.');
        }

        StudyProgress::adicionar(
            (int) $user['id'],
            $disciplinaSlug,
            $conteudoSlug
        );

        header('Location: ' . url('plano/index'));
        exit;
    }

    // Registra no plano a conclusão do quiz de um conteúdo.
    public function concluirQuiz(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $user = $this->requireLogin();
        $disciplinaSlug = trim($_POST['disciplina_slug'] ?? '');
        $conteudoSlug = trim($_POST['conteudo_slug'] ?? '');

        $resultado = Disciplina::findConteudo($disciplinaSlug, $conteudoSlug);
        if ($resultado === null) {
            http_response_code(404);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => 'Conteúdo não encontrado.']);
            return;
        }

        $questoes = $resultado['conteudo']['quiz'] ?? [];
        if (!is_array($questoes) || $questoes === []) {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => 'Este conteúdo não possui quiz.']);
            return;
        }

        $acertos = 0;
        foreach ($questoes as $indice => $questao) {
            $resposta = filter_var(
                $_POST['questao_' . $indice] ?? null,
                FILTER_VALIDATE_INT
            );
            $opcoes = $questao['opcoes'] ?? [];

            if ($resposta === false || !is_array($opcoes) || !array_key_exists($resposta, $opcoes)) {
                http_response_code(422);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => 'Finalize todas as questões do quiz.']);
                return;
            }

            if ($resposta === (int) ($questao['resposta'] ?? -1)) {
                $acertos++;
            }
        }

        QuizResultado::registrar(
            (int) $user['id'],
            $disciplinaSlug,
            $conteudoSlug,
            $acertos,
            count($questoes)
        );

        StudyProgress::concluirConteudo(
            (int) $user['id'],
            $disciplinaSlug,
            $conteudoSlug
        );
        StudyActivity::registrar(
            (int) $user['id'],
            (new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d')
        );

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => true]);
    }

    // Marca uma aula como concluída.
    public function concluir(string $id = ''): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $user = $this->requireLogin();

        if ((int) $id <= 0) {
            http_response_code(400);
            exit('Aula inválida.');
        }

        $userId = (int) $user['id'];
        $registro = StudyProgress::findForUser((int) $id, $userId);

        if ($registro !== null) {
            StudyProgress::concluir((int) $id, $userId);
            StudyActivity::registrar(
                $userId,
                (new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d')
            );
        }

        header('Location: ' . url('plano/index'));
        exit;
    }

    // Retira a conclusão de uma aula.
    public function reabrir(string $id = ''): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $user = $this->requireLogin();

        if ((int) $id <= 0) {
            http_response_code(400);
            exit('Aula inválida.');
        }

        StudyProgress::reabrir(
            (int) $id,
            (int) $user['id']
        );

        header('Location: ' . url('plano/index'));
        exit;
    }

    // Remove uma aula do plano.
    public function remover(string $id = ''): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $user = $this->requireLogin();

        if ((int) $id <= 0) {
            http_response_code(400);
            exit('Aula inválida.');
        }

        StudyProgress::remover(
            (int) $id,
            (int) $user['id']
        );

        header('Location: ' . url('plano/index'));
        exit;
    }

    // Salva a meta semanal escolhida pelo usuário.
    public function salvarMeta(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $user = $this->requireLogin();

        $meta = filter_var(
            $_POST['meta_semanal'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($meta === false || $meta < 1 || $meta > 168) {
            http_response_code(422);
            exit('Escolha uma meta entre 1 e 168 horas por semana.');
        }

        User::atualizarMeta(
            (int) $user['id'],
            $meta
        );

        header('Location: ' . url('plano/index'));
        exit;
    }

    private function requireLogin(): array
    {
        $id = (int) ($_SESSION['user_id'] ?? 0);
        $user = $id > 0 ? User::find($id) : null;

        if (!$user) {
            unset($_SESSION['user_id']);
            header('Location: ' . url('user/login'));
            exit;
        }

        return $user;
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }
    }

    private function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    private function checkCsrf(): void
    {
        if (!hash_equals(
            $_SESSION['csrf'] ?? '',
            $_POST['csrf'] ?? ''
        )) {
            http_response_code(403);
            exit('Token inválido.');
        }
    }
}
