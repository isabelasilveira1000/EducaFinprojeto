-- Execute uma vez no banco da aplicação para habilitar o plano de estudos.
CREATE TABLE IF NOT EXISTS study_progress (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    disciplina_slug VARCHAR(100) NOT NULL,
    conteudo_slug VARCHAR(120) NOT NULL,
    completed_at DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_study_progress_user_content (
        user_id,
        disciplina_slug,
        conteudo_slug
    ),
    KEY idx_study_progress_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
