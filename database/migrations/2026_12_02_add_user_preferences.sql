-- Campos opcionais do perfil e meta semanal usados pelo EducaFin.
ALTER TABLE usuario
    ADD COLUMN objetivo VARCHAR(30) NULL DEFAULT NULL AFTER photo,
    ADD COLUMN nivel VARCHAR(20) NULL DEFAULT NULL AFTER objetivo,
    ADD COLUMN meta_semanal TINYINT UNSIGNED NOT NULL DEFAULT 3 AFTER nivel;
