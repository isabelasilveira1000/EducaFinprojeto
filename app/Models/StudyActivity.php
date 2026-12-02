<?php

namespace App\Models;

class StudyActivity
{
    public static function registrar(
        int $userId,
        string $estudadoEm
    ): void {
        $stmt = Database::connect()->prepare(
            'INSERT IGNORE INTO estudo_dias (user_id, dia)
             VALUES (?, ?)'
        );

        $stmt->execute([$userId, $estudadoEm]);
    }

    /** @return array<int, string> */
    public static function diasNoMes(
        int $userId,
        string $inicio,
        string $proximoMes
    ): array {
        $stmt = Database::connect()->prepare(
            'SELECT dia
             FROM estudo_dias
             WHERE user_id = ? AND dia >= ? AND dia < ?
             ORDER BY dia'
        );

        $stmt->execute([$userId, $inicio, $proximoMes]);

        return array_map(
            static fn (array $row): string => (string) $row['dia'],
            $stmt->fetchAll()
        );
    }
}
