<?php

declare(strict_types=1);

namespace App\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use App\Models\Disciplina;
use App\Models\StudyActivity;

require_once __DIR__ . '/../Models/Disciplina.php';

class DisciplinaController extends BaseController
{
    // Endereço da lista de conteúdos: disciplina/show/educacao-fiscal
    public function show(string $slug = ''): void
    {
        $disciplina = Disciplina::find($slug);

        if ($disciplina === null) {
            http_response_code(404);
            exit('Disciplina não encontrada.');
        }

        $this->render('diciplinas/show', [
            'title' => $disciplina['nome'] . ' - EducaFin',
            'disciplina' => $disciplina,
            'disciplinaAtiva' => $disciplina['slug'],
        ]);
    }

    // Endereço da aula: disciplina/conteudo/{disciplina}/{conteudo}
    public function conteudo(string $slug = '', string $conteudoSlug = ''): void
    {
        $resultado = Disciplina::findConteudo($slug, $conteudoSlug);

        if ($resultado === null) {
            http_response_code(404);
            exit('Conteúdo não encontrado. Verifique o endereço e tente novamente.');
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId > 0) {
            StudyActivity::registrar(
                $userId,
                (new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d')
            );
        }

        $disciplina = $resultado['disciplina'];
        $conteudo = $resultado['conteudo'];

        $this->render('diciplinas/conteudo', [
            'title' => $conteudo['titulo'] . ' - EducaFin',
            'disciplina' => $disciplina,
            'conteudo' => $conteudo,
            'disciplinaAtiva' => $disciplina['slug'],
        ]);
    }
}
