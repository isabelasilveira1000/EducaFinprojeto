-- Guarda as aulas que o estudante concluiu.
CREATE TABLE IF NOT EXISTS progresso (
    user_id INT NOT NULL,
    disciplina VARCHAR(80) NOT NULL,
    conteudo VARCHAR(120) NOT NULL,
    concluido_em DATETIME NOT NULL,
    PRIMARY KEY (user_id, disciplina, conteudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
