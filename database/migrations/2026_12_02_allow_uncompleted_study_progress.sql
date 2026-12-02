-- Permite que aulas adicionadas ao plano permaneçam pendentes até serem concluídas.
ALTER TABLE study_progress
    MODIFY completed_at DATETIME NULL DEFAULT NULL;
