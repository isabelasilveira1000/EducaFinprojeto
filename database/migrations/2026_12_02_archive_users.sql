-- Arquiva contas sem apagar o cadastro nem os dados relacionados.
ALTER TABLE users
    ADD COLUMN archived_at DATETIME NULL DEFAULT NULL,
    ADD KEY idx_users_archived_at (archived_at);
