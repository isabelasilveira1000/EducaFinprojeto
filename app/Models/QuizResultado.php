<?php

declare(strict_types=1);

namespace App\Models;

class QuizResultado
{
    public static function registrar(
        int $userId,
        string $disciplina,
        string $conteudo,
        int $acertos,
        int $total
    ): void {
        $stmt = Database::connect()->prepare(
            'INSERT INTO quiz_resultados
             (user_id, disciplina, conteudo, acertos, total, criado_em)
             VALUES (?, ?, ?, ?, ?, NOW())'
        );

        $stmt->execute([$userId, $disciplina, $conteudo, $acertos, $total]);
    }

    public static function allByUser(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT disciplina, conteudo, acertos, total, criado_em
             FROM quiz_resultados
             WHERE user_id = ?
             ORDER BY criado_em DESC, id DESC'
        );

        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
