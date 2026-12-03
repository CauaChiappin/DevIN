-- Contagem mensal sem detalhes de vagas ou candidaturas; instalar em homologação.
CREATE TABLE IF NOT EXISTS devin_billing_application_usage ( -- Explicação DevIN: Cria tabela persistente no banco de dados, se aplicável com proteção de existência.
    person_id INT NOT NULL, -- Explicação DevIN: Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    month_start DATE NOT NULL, -- Explicação DevIN: Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    submitted_count INT UNSIGNED NOT NULL DEFAULT 0, -- Explicação DevIN: Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    PRIMARY KEY (person_id, month_start) -- Explicação DevIN: Declara a chave primária para identificar registros sem duplicação.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- Explicação DevIN: Define mecanismo de armazenamento ou conjunto de caracteres da tabela.
