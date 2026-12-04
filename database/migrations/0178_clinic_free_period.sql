-- Migration: 0178_clinic_free_period
-- Periodo gratuito concedido pelo Super Admin: a clinica mantem o plano escolhido,
-- nao paga ate free_period_ends_at e depois disso o gateway volta a cobrar sozinho.
--   free_period_duration_value/unit: duracao concedida (hours | days | months | years), para exibicao.
SET NAMES utf8mb4;
ALTER TABLE clinic_subscriptions
    ADD COLUMN free_period_starts_at DATETIME NULL,
    ADD COLUMN free_period_ends_at DATETIME NULL,
    ADD COLUMN free_period_duration_value INT UNSIGNED NULL,
    ADD COLUMN free_period_duration_unit VARCHAR(10) NULL;
