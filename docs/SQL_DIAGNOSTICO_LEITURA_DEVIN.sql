-- DevIN: somente leitura; NAO altera contas ou registros.
SELECT DATABASE() AS banco_em_uso, VERSION() AS versao_servidor; -- Seleciona campos ou resultados para uma consulta ao banco.
SHOW TABLES; -- Continua a definição, restrição ou comando SQL do bloco atual.
SHOW COLUMNS FROM administrador; -- Continua a definição, restrição ou comando SQL do bloco atual.
SELECT table_name -- Seleciona campos ou resultados para uma consulta ao banco.
FROM information_schema.tables -- Continua a definição, restrição ou comando SQL do bloco atual.
WHERE table_schema = DATABASE() -- Restringe os registros afetados pela condição SQL.
  AND table_name IN ( -- Continua a definição, restrição ou comando SQL do bloco atual.
      'pessoa','empresa','administrador','vagas','candidatura','curriculo', -- Continua a definição, restrição ou comando SQL do bloco atual.
      'devin_chat_state','devin_employment_confirmations','devin_application_withdrawals', -- Continua a definição, restrição ou comando SQL do bloco atual.
      'support_tickets','support_replies','jarvis_conversations','jarvis_messages', -- Continua a definição, restrição ou comando SQL do bloco atual.
      'jarvis_tasks','jarvis_task_audit','jarvis_action_events','jarvis_platform_outbox', -- Continua a definição, restrição ou comando SQL do bloco atual.
      'jarvis_moderation_audit','audit_logs','privacy_requests' -- Continua a definição, restrição ou comando SQL do bloco atual.
  ) -- Continua a definição, restrição ou comando SQL do bloco atual.
ORDER BY table_name; -- Completa cláusula de consulta ou manipulação SQL.
