<?php

namespace App\Models;

class StudyProgress
{
    public static function findForUser(int $id, int $userId): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT disciplina_slug, conteudo_slug
             FROM study_progress
             WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    // Busca todas as aulas adicionadas pelo usuário.
    public static function allByUser(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, disciplina_slug, conteudo_slug, completed_at
             FROM study_progress
             WHERE user_id = ?
             ORDER BY id DESC'
        );

        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    // Adiciona uma aula ao plano.
    public static function adicionar(
        int $userId,
        string $disciplinaSlug,
        string $conteudoSlug
    ): void {
        $stmt = Database::connect()->prepare(
            'INSERT IGNORE INTO study_progress
             (user_id, disciplina_slug, conteudo_slug, completed_at)
             VALUES (?, ?, ?, NULL)'
        );

        $stmt->execute([
            $userId,
            $disciplinaSlug,
            $conteudoSlug
        ]);
    }

    // Marca a aula como concluída.
    public static function concluir(int $id, int $userId): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE study_progress SET completed_at = NOW()
             WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$id, $userId]);
    }

    // Adiciona ao plano e marca como concluído após finalizar o quiz.
    public static function concluirConteudo(
        int $userId,
        string $disciplinaSlug,
        string $conteudoSlug
    ): void {
        $stmt = Database::connect()->prepare(
            'INSERT INTO study_progress
             (user_id, disciplina_slug, conteudo_slug, completed_at)
             VALUES (?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE completed_at = NOW()'
        );

        $stmt->execute([
            $userId,
            $disciplinaSlug,
            $conteudoSlug,
        ]);

    }

    // Reabre uma aula concluída.
    public static function reabrir(int $id, int $userId): void
    {
        $registro = self::findForUser($id, $userId);
        if ($registro === null) {
            return;
        }

        $stmt = Database::connect()->prepare(
            'UPDATE study_progress SET completed_at = NULL
             WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$id, $userId]);
    }

    // Remove uma aula do plano.
    public static function remover(int $id, int $userId): void
    {
        $registro = self::findForUser($id, $userId);
        if ($registro === null) {
            return;
        }

        $stmt = Database::connect()->prepare(
            'DELETE FROM study_progress
             WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([$id, $userId]);
    }
}
