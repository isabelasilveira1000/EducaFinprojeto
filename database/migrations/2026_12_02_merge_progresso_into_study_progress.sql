-- Une as conclusões com os itens do plano na tabela study_progress.
-- Limpa datas antigas que foram gravadas automaticamente ao adicionar aulas.
UPDATE study_progress SET completed_at = NULL;

INSERT INTO study_progress
    (user_id, disciplina_slug, conteudo_slug, completed_at)
SELECT user_id, disciplina, conteudo, concluido_em
FROM progresso
ON DUPLICATE KEY UPDATE completed_at = VALUES(completed_at);

DROP TABLE progresso;
