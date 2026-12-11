-- DevIN: propriedade formal dos chamados de Suporte (migração 008).
-- Execute no phpMyAdmin da Hostinger somente depois de backup completo.
-- Não altera status, conteúdo ou remetentes já existentes; chamados antigos permanecem sem responsável.
-- A alteração da coluna é idempotente mesmo quando executada novamente.
SET @devin_008_exists := ( -- Continua a definição, restrição ou comando SQL do bloco atual.
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS -- Seleciona campos ou resultados para uma consulta ao banco.
    WHERE TABLE_SCHEMA = DATABASE() -- Restringe os registros afetados pela condição SQL.
      AND TABLE_NAME = 'support_tickets' -- Continua a definição, restrição ou comando SQL do bloco atual.
      AND COLUMN_NAME = 'assigned_admin_id' -- Continua a definição, restrição ou comando SQL do bloco atual.
); -- Continua a definição, restrição ou comando SQL do bloco atual.
SET @devin_008_sql := IF(@devin_008_exists = 0, -- Continua a definição, restrição ou comando SQL do bloco atual.
    'ALTER TABLE support_tickets ADD COLUMN assigned_admin_id INT NULL DEFAULT NULL AFTER status', -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    'SELECT 1'); -- Continua a definição, restrição ou comando SQL do bloco atual.
PREPARE devin008 FROM @devin_008_sql; -- Continua a definição, restrição ou comando SQL do bloco atual.
EXECUTE devin008; -- Continua a definição, restrição ou comando SQL do bloco atual.
DEALLOCATE PREPARE devin008; -- Continua a definição, restrição ou comando SQL do bloco atual.

SET @devin_008_exists := ( -- Continua a definição, restrição ou comando SQL do bloco atual.
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS -- Seleciona campos ou resultados para uma consulta ao banco.
    WHERE TABLE_SCHEMA = DATABASE() -- Restringe os registros afetados pela condição SQL.
      AND TABLE_NAME = 'support_tickets' -- Continua a definição, restrição ou comando SQL do bloco atual.
      AND COLUMN_NAME = 'assigned_at' -- Continua a definição, restrição ou comando SQL do bloco atual.
); -- Continua a definição, restrição ou comando SQL do bloco atual.
SET @devin_008_sql := IF(@devin_008_exists = 0, -- Continua a definição, restrição ou comando SQL do bloco atual.
    'ALTER TABLE support_tickets ADD COLUMN assigned_at DATETIME NULL DEFAULT NULL AFTER assigned_admin_id', -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    'SELECT 1'); -- Continua a definição, restrição ou comando SQL do bloco atual.
PREPARE devin008 FROM @devin_008_sql; -- Continua a definição, restrição ou comando SQL do bloco atual.
EXECUTE devin008; -- Continua a definição, restrição ou comando SQL do bloco atual.
DEALLOCATE PREPARE devin008; -- Continua a definição, restrição ou comando SQL do bloco atual.

SET @devin_008_exists := ( -- Continua a definição, restrição ou comando SQL do bloco atual.
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS -- Seleciona campos ou resultados para uma consulta ao banco.
    WHERE TABLE_SCHEMA = DATABASE() -- Restringe os registros afetados pela condição SQL.
      AND TABLE_NAME = 'support_tickets' -- Continua a definição, restrição ou comando SQL do bloco atual.
      AND INDEX_NAME = 'idx_support_assigned_admin' -- Continua a definição, restrição ou comando SQL do bloco atual.
); -- Continua a definição, restrição ou comando SQL do bloco atual.
SET @devin_008_sql := IF(@devin_008_exists = 0, -- Continua a definição, restrição ou comando SQL do bloco atual.
    'CREATE INDEX idx_support_assigned_admin ON support_tickets (assigned_admin_id, status, updated_at)', -- Cria índice para auxiliar buscas ou ordenação no banco.
    'SELECT 1'); -- Continua a definição, restrição ou comando SQL do bloco atual.
PREPARE devin008 FROM @devin_008_sql; -- Continua a definição, restrição ou comando SQL do bloco atual.
EXECUTE devin008; -- Continua a definição, restrição ou comando SQL do bloco atual.
DEALLOCATE PREPARE devin008; -- Continua a definição, restrição ou comando SQL do bloco atual.

-- Log de trocas de representante, incluindo a atribuição automática na primeira resposta.
CREATE TABLE IF NOT EXISTS support_assignment_events ( -- Cria tabela persistente no banco de dados, se aplicável com proteção de existência.
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, -- Declara a chave primária para identificar registros sem duplicação.
    ticket_id BIGINT UNSIGNED NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    old_admin_id INT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    new_admin_id INT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    changed_by INT NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    event_type ENUM('claimed','taken_over','released') NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    CONSTRAINT fk_support_assignment_ticket -- Continua a definição, restrição ou comando SQL do bloco atual.
        FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE, -- Declara relação de integridade referencial entre tabelas.
    INDEX idx_support_assignment_ticket (ticket_id, created_at), -- Cria índice para auxiliar buscas ou ordenação no banco.
    INDEX idx_support_assignment_admin (new_admin_id, created_at) -- Cria índice para auxiliar buscas ou ordenação no banco.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- Define mecanismo de armazenamento ou conjunto de caracteres da tabela.

-- Diagnóstico (somente leitura):
-- SELECT id, assigned_admin_id, status FROM support_tickets ORDER BY id DESC LIMIT 10;
