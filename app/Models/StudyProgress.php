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
            'SELECT sp.id, sp.disciplina_slug, sp.conteudo_slug,
                    p.concluido_em AS completed_at
             FROM study_progress sp
             LEFT JOIN progresso p
               ON p.user_id = sp.user_id
              AND p.disciplina = sp.disciplina_slug
              AND p.conteudo = sp.conteudo_slug
             WHERE sp.user_id = ?
             ORDER BY sp.id DESC'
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

    // Marca a aula como concluída na tabela de progresso.
    public static function concluir(int $id, int $userId): void
    {
        $registro = self::findForUser($id, $userId);
        if ($registro !== null) {
            self::registrarConclusao(
                $userId,
                $registro['disciplina_slug'],
                $registro['conteudo_slug']
            );
        }
    }

    // Adiciona ao plano e registra a conclusão do quiz em progresso.
    public static function concluirConteudo(
        int $userId,
        string $disciplinaSlug,
        string $conteudoSlug
    ): void {
        $stmt = Database::connect()->prepare(
            'INSERT INTO study_progress
             (user_id, disciplina_slug, conteudo_slug, completed_at)
             VALUES (?, ?, ?, NULL)
             ON DUPLICATE KEY UPDATE disciplina_slug = VALUES(disciplina_slug)'
        );

        $stmt->execute([
            $userId,
            $disciplinaSlug,
            $conteudoSlug,
        ]);

        self::registrarConclusao($userId, $disciplinaSlug, $conteudoSlug);
    }

    // Reabre uma aula concluída.
    public static function reabrir(int $id, int $userId): void
    {
        $registro = self::findForUser($id, $userId);
        if ($registro === null) {
            return;
        }

        $stmt = Database::connect()->prepare(
            'DELETE FROM progresso
             WHERE user_id = ? AND disciplina = ? AND conteudo = ?'
        );
        $stmt->execute([
            $userId,
            $registro['disciplina_slug'],
            $registro['conteudo_slug'],
        ]);
    }

    // Remove uma aula do plano.
    public static function remover(int $id, int $userId): void
    {
        $registro = self::findForUser($id, $userId);
        if ($registro === null) {
            return;
        }

        $stmt = Database::connect()->prepare(
            'DELETE FROM progresso
             WHERE user_id = ? AND disciplina = ? AND conteudo = ?'
        );
        $stmt->execute([
            $userId,
            $registro['disciplina_slug'],
            $registro['conteudo_slug'],
        ]);

        $stmt = Database::connect()->prepare(
            'DELETE FROM study_progress
             WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([$id, $userId]);
    }

    private static function registrarConclusao(
        int $userId,
        string $disciplinaSlug,
        string $conteudoSlug
    ): void {
        $stmt = Database::connect()->prepare(
            'INSERT INTO progresso (user_id, disciplina, conteudo, concluido_em)
             VALUES (?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE concluido_em = NOW()'
        );

        $stmt->execute([$userId, $disciplinaSlug, $conteudoSlug]);
    }
}
