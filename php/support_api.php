<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/**
 * API do Suporte DevIN. Todas as ações passam por autenticação e controle
 * de proprietário ou perfil administrativo; IDs do navegador não autorizam
 * leitura de outros usuários. As mutações exigem token CSRF da sessão.
 */
require_once __DIR__ . '/middlewares/auth.php'; // Autentica o usuário pela sessão real.
require_once __DIR__ . '/config/security.php'; // Oferece o CSRF obrigatório.
require_once __DIR__ . '/config/database.php'; // Abre MySQL com charset utf8mb4.
require_once __DIR__ . '/controllers/SupportDesk.php'; // Regras de suporte e anexos.
require_once __DIR__ . '/controllers/ChatStorage.php'; // Notificações internas "Suporte DevIN".
require_once __DIR__ . '/MailerHelper.php'; // Correio SMTP configurado no servidor.

header('Cache-Control: no-store, private'); // Respostas têm dados pessoais.
header('X-Content-Type-Options: nosniff'); // Não deixar o navegador inferir HTML em anexo.

// Resposta JSON padronizada, usada tanto para sucesso quanto para erros.
function supportJson(int $status, array $payload): never // Declara função/método supportJson, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    http_response_code($status); // Estado HTTP corresponde à situação real.
    header('Content-Type: application/json; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); // Converte dados entre estrutura interna e representação JSON.
    exit; // Continua expressão ou bloco pertencente a função supportJson.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Permitir leitura apenas a usuário logado e com tipo de conta reconhecido.
$actor = requireWebAuth(); // Atribui um valor à variável PHP $actor.
if (!in_array($actor['tipo'] ?? '', ['pessoa','empresa','adm'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    supportJson(403, ['sucesso'=>false,'mensagem'=>'Perfil sem permissão para suporte.']); // Continua expressão ou bloco pertencente a função supportJson.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Converter IDs da URL/FormData sem coerção de strings arbitrárias.
$idValue = static function (mixed $raw): int { // Define função anônima usada como operação ou callback.
    $value = filter_var($raw, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $value.
    return $value === false || $value < 1 ? 0 : $value; // Retorna ou produz resultado da função, conforme a expressão informada.
}; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    // Controla 20 MiB de arquivo, mais margem para dados multipart.
    if ($_SERVER['REQUEST_METHOD'] === 'POST' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 23 * 1024 * 1024) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        supportJson(413, ['sucesso'=>false,'mensagem'=>'O formulário ultrapassa o limite de 20 MB por anexo.']); // Continua expressão ou bloco pertencente a função anônima.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        if ($_SERVER['REQUEST_METHOD'] === 'GET') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $action = (string)($_GET['action'] ?? 'list'); // Atribui um valor à variável PHP $action.
            if ($action === 'count' && $actor['tipo'] === 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Endpoint mínimo para atualizar o badge do menu administrativo.
                supportJson(200, ['sucesso'=>true,'count'=>SupportDesk::countOpen($db)]); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ($action === 'list') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // A consulta de ADM permite visão geral; usuários veem somente os próprios registros.
                $rows = $actor['tipo'] === 'adm' // Atribui um valor à variável PHP $rows.
                    ? SupportDesk::listAdmin($db, (int) $actor['id']) : SupportDesk::listOwn($db, $actor); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                supportJson(200, ['sucesso'=>true,'tickets'=>$rows]); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ($action === 'detail') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $ticket = SupportDesk::detail($db, $idValue($_GET['id'] ?? null), $actor); // Atribui um valor à variável PHP $ticket.
                supportJson(200, ['sucesso'=>true] + $ticket); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ($action === 'preview') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Same private attachment path and authorization; no public link, no external provider.
                $attachment = SupportDesk::imagePreview($db, $idValue($_GET['id'] ?? null), $actor); // Atribui um valor à variável PHP $attachment.
                header('Content-Type: ' . $attachment['mime']); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header('Content-Length: ' . $attachment['bytes']); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header('Content-Disposition: inline'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header('Cross-Origin-Resource-Policy: same-origin'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header("Content-Security-Policy: default-src 'none'; sandbox"); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header('Referrer-Policy: no-referrer'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                readfile($attachment['path']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ($action === 'download') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Nunca fornecer URL direta; o servidor autentica antes de transmitir bytes.
                $attachment = SupportDesk::attachment($db, $idValue($_GET['id'] ?? null), $actor); // Atribui um valor à variável PHP $attachment.
                header('Content-Type: application/octet-stream'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header('Content-Length: ' . (int)$attachment['bytes']); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header("Content-Disposition: attachment; filename=\"anexo-suporte\"; filename*=UTF-8''" . // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                    rawurlencode((string)$attachment['name'])); // Continua expressão ou bloco pertencente a função anônima.
                readfile((string)$attachment['path']); // Continua expressão ou bloco pertencente a função anônima.
                exit; // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            supportJson(404, ['sucesso'=>false,'mensagem'=>'Consulta não reconhecida.']); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            supportJson(405, ['sucesso'=>false,'mensagem'=>'Método HTTP não permitido.']); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        requireValidCsrf(); // Sem CSRF válido, nenhuma gravação é realizada.
        $action = (string)($_POST['action'] ?? ''); // Atribui um valor à variável PHP $action.
        if ($action === 'create' && $actor['tipo'] !== 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Categoria e descrição são obrigatórias mesmo se o HTML for adulterado.
            $ticketId = SupportDesk::create($db, $actor, // Atribui um valor à variável PHP $ticketId.
                (string)($_POST['category'] ?? ''), // Continua expressão ou bloco pertencente a função anônima.
                (string)($_POST['description'] ?? ''), // Continua expressão ou bloco pertencente a função anônima.
                isset($_FILES['attachment']) && is_array($_FILES['attachment']) // Continua expressão ou bloco pertencente a função anônima.
                    ? $_FILES['attachment'] : null // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            supportJson(201, ['sucesso'=>true,'id'=>$ticketId, // Continua expressão ou bloco pertencente a função anônima.
                'mensagem'=>'Chamado #' . $ticketId . ' recebido pelo Suporte DevIN.']); // Declara ou continua um valor literal usado pela instrução em andamento.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($actor['tipo'] !== 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            supportJson(403, ['sucesso'=>false,'mensagem'=>'Apenas ADMs podem responder ou encerrar chamados.']); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (in_array($action, ['claim', 'takeover', 'release'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // O servidor determina o ADM pela sessão; nunca aceita assignee_id arbitrário.
            $assigned = SupportRepresentative::assign($db, // Atribui um valor à variável PHP $assigned.
                $idValue($_POST['id'] ?? null), (int) $actor['id'], $action); // Continua expressão ou bloco pertencente a função anônima.
            supportJson(200, ['sucesso'=>true] + $assigned + [ // Continua expressão ou bloco pertencente a função anônima.
                'mensagem'=>$action === 'release' ? 'Chamado liberado para outro ADM.' // Declara ou continua um valor literal usado pela instrução em andamento.
                    : 'Você agora é o representante responsável pelo chamado.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ]); // Finaliza expressão, lista, função ou bloco sintático.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($action === 'reply') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // O texto é validado pelo serviço e sua autoria fica registrada pelo ID ADM.
            $result = SupportDesk::reply($db, (int)$actor['id'], // Atribui um valor à variável PHP $result.
                $idValue($_POST['id'] ?? null), (string)($_POST['message'] ?? '')); // Continua expressão ou bloco pertencente a função anônima.
            supportJson(200, ['sucesso'=>true] + $result + [ // Continua expressão ou bloco pertencente a função anônima.
                'mensagem'=>'Resposta registrada. Verifique os estados de entrega.' // Declara ou continua um valor literal usado pela instrução em andamento.
            ]); // Finaliza expressão, lista, função ou bloco sintático.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($action === 'retry') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Reenvia somente canais ainda pendentes, sem duplicar o texto no banco.
            $result = SupportDesk::notify($db, $idValue($_POST['reply_id'] ?? null)); // Atribui um valor à variável PHP $result.
            supportJson(200, ['sucesso'=>true] + $result); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($action === 'close') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            SupportRepresentative::close($db, $idValue($_POST['id'] ?? null), (int) $actor['id']); // Continua expressão ou bloco pertencente a função anônima.
            supportJson(200, ['sucesso'=>true,'mensagem'=>'Chamado encerrado.']); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        supportJson(400, ['sucesso'=>false,'mensagem'=>'Operação inválida para esta conta.']); // Continua expressão ou bloco pertencente a função anônima.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $db->close(); // Fecha conexão mesmo em caso de erro recuperável.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (InvalidArgumentException $error) { // Captura exceção ou erro para tratar a falha de execução.
    supportJson(422, ['sucesso'=>false,'mensagem'=>$error->getMessage()]); // Continua expressão ou bloco pertencente a função anônima.
} catch (DomainException $error) { // Captura exceção ou erro para tratar a falha de execução.
    supportJson(403, ['sucesso'=>false,'mensagem'=>$error->getMessage()]); // Continua expressão ou bloco pertencente a função anônima.
} catch (SupportSchemaMissingException $error) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Falha Suporte DevIN: migração support_tickets/support_replies pendente.'); // Continua expressão ou bloco pertencente a função anônima.
    supportJson(503, ['sucesso'=>false, 'codigo'=>'SUPPORT_SCHEMA_MISSING', // Continua expressão ou bloco pertencente a função anônima.
        'mensagem'=>$actor['tipo'] === 'adm' // Declara ou continua um valor literal usado pela instrução em andamento.
            ? 'As tabelas do suporte não estão instaladas. Execute a migração de suporte.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'A Central de Suporte está temporariamente indisponível. Tente novamente mais tarde.']); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
} catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Falha Suporte DevIN: ' . get_class($error) . ': ' . $error->getMessage()); // Continua expressão ou bloco pertencente a função anônima.
    supportJson(503, ['sucesso'=>false, 'codigo'=>'SUPPORT_UNAVAILABLE', // Continua expressão ou bloco pertencente a função anônima.
        'mensagem'=>'Ocorreu um problema com o servidor. Tente novamente mais tarde.']); // Declara ou continua um valor literal usado pela instrução em andamento.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
