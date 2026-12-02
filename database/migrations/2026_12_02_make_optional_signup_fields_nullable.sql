-- O cadastro atual não coleta sobrenome, CPF nem data de nascimento.
-- Permite que esses dados permaneçam NULL até serem solicitados pela aplicação.
ALTER TABLE users
    MODIFY last_name VARCHAR(100) NULL DEFAULT NULL,
    MODIFY cpf CHAR(11) NULL DEFAULT NULL,
    MODIFY birth_date DATE NULL DEFAULT NULL;
