-- Registra os dias em que cada pessoa estudou para exibir no calendário.
CREATE TABLE IF NOT EXISTS estudo_dias (
    user_id INT NOT NULL,
    dia DATE NOT NULL,
    PRIMARY KEY (user_id, dia),
    KEY idx_estudo_dias_dia (dia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
