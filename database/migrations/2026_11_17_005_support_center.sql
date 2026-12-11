-- Central de Suporte DevIN: executar somente após backup e validação em homologação.
-- As duas tabelas guardam chamados e respostas sem modificar cadastros existentes.
-- Um chamado pertence a uma pessoa OU empresa; IDs são separados por tipo.
-- A ausência proposital de FK polimórfica preserva histórico se a conta sair.
CREATE TABLE IF NOT EXISTS support_tickets ( -- Cria tabela persistente no banco de dados, se aplicável com proteção de existência.
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, -- Declara a chave primária para identificar registros sem duplicação.
    requester_type ENUM('pessoa', 'empresa') NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    requester_id INT NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    requester_name VARCHAR(130) NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    requester_email VARCHAR(190) NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    category ENUM('erro', 'duvida', 'conta', 'vaga', 'seguranca', 'sugestao', 'outro') NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    description TEXT NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    attachment_token CHAR(48) NULL, -- Continua a definição, restrição ou comando SQL do bloco atual.
    attachment_name VARCHAR(180) NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    attachment_mime VARCHAR(90) NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    attachment_bytes INT UNSIGNED NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    status ENUM('aberto', 'respondido', 'fechado') NOT NULL DEFAULT 'aberto', -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    INDEX idx_support_status (status, updated_at), -- Cria índice para auxiliar buscas ou ordenação no banco.
    INDEX idx_support_owner (requester_type, requester_id, created_at) -- Cria índice para auxiliar buscas ou ordenação no banco.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- Define mecanismo de armazenamento ou conjunto de caracteres da tabela.

-- Cada resposta associa um administrador identificado a um chamado.
-- Os estados de entrega são independentes: e-mail pode falhar sem perder a resposta.
CREATE TABLE IF NOT EXISTS support_replies ( -- Cria tabela persistente no banco de dados, se aplicável com proteção de existência.
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, -- Declara a chave primária para identificar registros sem duplicação.
    ticket_id BIGINT UNSIGNED NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    admin_id INT NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    message TEXT NOT NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    chat_sent_at DATETIME NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    email_sent_at DATETIME NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    email_attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    -- Bloqueia tentativas SMTP concorrentes; expira após 2 minutos caso o PHP caia.
    email_claimed_at DATETIME NULL, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, -- Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.
    CONSTRAINT fk_support_reply_ticket FOREIGN KEY (ticket_id) -- Declara relação de integridade referencial entre tabelas.
        REFERENCES support_tickets(id) ON DELETE CASCADE, -- Continua a definição, restrição ou comando SQL do bloco atual.
    INDEX idx_support_reply_ticket (ticket_id, created_at), -- Cria índice para auxiliar buscas ou ordenação no banco.
    INDEX idx_support_delivery (chat_sent_at, email_sent_at) -- Cria índice para auxiliar buscas ou ordenação no banco.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; -- Define mecanismo de armazenamento ou conjunto de caracteres da tabela.
