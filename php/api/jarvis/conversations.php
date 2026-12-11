<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/api/jarvis/conversations.php
 * Finalidade: conversations.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/../../controllers/Jarvis/Api.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../../controllers/Jarvis/ConversationRepository.php'; // Inclui dependência PHP necessária à execução do módulo.

$adminId = jarvisAdmin(); // Atribui um valor à variável PHP $adminId.
$method = $_SERVER['REQUEST_METHOD'] ?? ''; // Atribui um valor à variável PHP $method.
if ($method === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    jarvisCsrf(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    jarvisLimit($adminId, 'conversations-write', 60); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $body = jarvisBody(); // Atribui um valor à variável PHP $body.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
if (!in_array($method, ['GET', 'POST'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Allow: GET, POST'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    jarvisJson(405, ['success' => false, 'message' => 'Método não permitido.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
session_write_close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        if ($method === 'GET') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
            if ($id !== null && $id !== false && $id > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $messages = ConversationRepository::latest($db, $adminId, $id); // Atribui um valor à variável PHP $messages.
                jarvisJson(200, ['success' => true, 'conversation_id' => $id, 'messages' => $messages]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $search = is_string($_GET['q'] ?? null) ? $_GET['q'] : ''; // Atribui um valor à variável PHP $search.
            $list = ConversationRepository::list($db, $adminId, $search); // Atribui um valor à variável PHP $list.
            jarvisJson(200, ['success' => true, 'conversations' => $list]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $action = $body['action'] ?? null; // Atribui um valor à variável PHP $action.
        if ($action === 'create') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $id = ConversationRepository::create($db, $adminId); // Atribui um valor à variável PHP $id.
            jarvisJson(200, ['success' => true, 'conversation_id' => $id]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Logs de chat local (chamados, respostas em tela e falhas): não são auditoria de ações oficiais.
        if ($action === 'append') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $entries = $body['entries'] ?? null; // Atribui um valor à variável PHP $entries.
            if (!is_array($entries) || !array_is_list($entries) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                || count($entries) < 1 || count($entries) > 4) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                jarvisJson(400, ['success' => false, 'message' => 'Mensagens de histórico inválidas.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $clean = []; // Atribui um valor à variável PHP $clean.
            foreach ($entries as $entry) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                if (!is_array($entry) || !in_array($entry['role'] ?? null, ['user', 'assistant'], true) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    || !is_string($entry['content'] ?? null)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    jarvisJson(400, ['success' => false, 'message' => 'Formato de mensagem inválido.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $content = trim($entry['content']); // Atribui um valor à variável PHP $content.
                if ($content === '' || mb_strlen($content, 'UTF-8') > 5000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    jarvisJson(400, ['success' => false, 'message' => 'Mensagem fora do limite de 5.000 caracteres.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $clean[] = ['role' => $entry['role'], 'content' => $content]; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $given = $body['conversation_id'] ?? null; // Atribui um valor à variável PHP $given.
            $conversationId = $given === null ? null : filter_var($given, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $conversationId.
            if ($given !== null && (!$conversationId || $conversationId < 1)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                jarvisJson(400, ['success' => false, 'message' => 'ID de conversa inválido.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ($conversationId !== null && !ConversationRepository::belongsTo($db, $adminId, $conversationId)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                jarvisJson(404, ['success' => false, 'message' => 'Conversa não encontrada.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $db->begin_transaction(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                if ($conversationId === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    $title = is_string($body['title'] ?? null) // Atribui um valor à variável PHP $title.
                        ? mb_substr(trim($body['title']), 0, 80, 'UTF-8') : ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    $conversationId = ConversationRepository::create($db, $adminId, // Atribui um valor à variável PHP $conversationId.
                        $title !== '' ? $title : 'Atendimento JARVIS'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                foreach ($clean as $entry) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    ConversationRepository::append($db, $conversationId, $entry['role'], $entry['content']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $db->commit(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
                $db->rollback(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            jarvisJson(200, ['success' => true, 'conversation_id' => (int) $conversationId]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($action === 'delete') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $id = filter_var($body['conversation_id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
            if (!$id || $id < 1 || !ConversationRepository::delete($db, $adminId, $id)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                jarvisJson(404, ['success' => false, 'message' => 'Conversa não encontrada.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            jarvisJson(200, ['success' => true]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        jarvisJson(400, ['success' => false, 'message' => 'Ação desconhecida.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $db->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (InvalidArgumentException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    jarvisJson(404, ['success' => false, 'message' => 'Conversa não encontrada.']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('JARVIS conversations: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    jarvisJson(503, ['success' => false, 'message' => 'Histórico indisponível. A migração SQL já foi aplicada?']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
