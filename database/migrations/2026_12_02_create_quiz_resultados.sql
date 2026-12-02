-- Armazena cada tentativa de quiz por estudante.
CREATE TABLE IF NOT EXISTS quiz_resultados (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    disciplina VARCHAR(80) NOT NULL,
    conteudo VARCHAR(120) NOT NULL,
    acertos TINYINT UNSIGNED NOT NULL,
    total TINYINT UNSIGNED NOT NULL,
    criado_em DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_quiz_user (user_id, disciplina, conteudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
