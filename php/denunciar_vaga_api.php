<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/denunciar_vaga_api.php
 * Finalidade: denunciar vaga api.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ProfileLanguagePreference.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/MailerHelper.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/JobReports.php'; // Inclui dependência PHP necessária à execução do módulo.

header('Content-Type: application/json; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Cache-Control: no-store, private'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.

// Detalhe DevIN: Método responderDenunciaVaga: encapsula uma responsabilidade reutilizável do módulo no contexto de denunciar vaga api. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function responderDenunciaVaga(array $data, int $status = 200): void // Declara função/método responderDenunciaVaga, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    http_response_code($status); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); // Converte dados entre estrutura interna e representação JSON.
    exit; // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        header('Allow: POST'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        responderDenunciaVaga(['sucesso' => false, 'mensagem' => 'Método não permitido.'], 405); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $reporter = requireWebAuth(); // Atribui um valor à variável PHP $reporter.
    if (!in_array($reporter['tipo'], ['pessoa', 'empresa'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        responderDenunciaVaga(['sucesso' => false, 'mensagem' => 'Este perfil não pode denunciar vagas.'], 403); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    requireValidCsrf(); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
    $input = json_decode((string) file_get_contents('php://input'), true); // Converte dados entre estrutura interna e representação JSON.
    if (!is_array($input)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Não foi possível ler os dados da denúncia.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $jobId = filter_var($input['id_vaga'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $jobId.
    if ($jobId === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Vaga inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        ensureJobReportsSchema($conn); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
        $language = ProfileLanguagePreference::load($conn, $reporter['tipo'], (int) $reporter['id']); // Atribui um valor à variável PHP $language.
        $submittedReport = submitJobReport( // Atribui um valor à variável PHP $submittedReport.
            $conn, // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
            $reporter, // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
            $jobId, // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
            is_string($input['motivo'] ?? null) ? trim($input['motivo']) : '', // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
            is_string($input['detalhes'] ?? null) ? trim($input['detalhes']) : '' // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $reportId = $submittedReport['id']; // Atribui um valor à variável PHP $reportId.
        $jobTitle = $submittedReport['titulo']; // Atribui um valor à variável PHP $jobTitle.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $warnings = []; // Atribui um valor à variável PHP $warnings.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        appendPlatformChatNotification( // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
            'job-report-submitted:' . $reportId, // Declara ou continua um valor literal usado pela instrução em andamento.
            (string) $reporter['tipo'], // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
            (int) $reporter['id'], // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
            'Support DevIN: Recebemos sua denúncia sobre a vaga "' . $jobTitle . '". Ela está sob análise da nossa equipe. Você receberá outra mensagem quando a análise for concluída.' // Declara ou continua um valor literal usado pela instrução em andamento.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('Falha ao enviar confirmação interna da denúncia de vaga: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
        $warnings[] = 'Não foi possível enviar a confirmação na aba de mensagens.'; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!MailerHelper::enviarConfirmacaoDenuncia( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        (string) $reporter['email'], // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
        (string) $reporter['nome'], // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
        'vaga', // Declara ou continua um valor literal usado pela instrução em andamento.
        $jobTitle, // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
        $language // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
    )) { // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
        $warnings[] = 'Não foi possível enviar o e-mail de confirmação.'; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $response = [ // Atribui um valor à variável PHP $response.
        'sucesso' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
        'mensagem' => 'Denúncia enviada para análise da equipe DevIN.', // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
    if ($warnings !== []) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $response['avisos'] = $warnings; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    responderDenunciaVaga($response, 201); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
} catch (InvalidArgumentException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    responderDenunciaVaga(['sucesso' => false, 'mensagem' => $exception->getMessage()], 400); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
} catch (mysqli_sql_exception $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Falha ao salvar denúncia de vaga: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
    responderDenunciaVaga(['sucesso' => false, 'mensagem' => 'Não foi possível registrar a denúncia agora. Tente novamente.'], 500); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Erro ao receber denúncia de vaga: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
    responderDenunciaVaga(['sucesso' => false, 'mensagem' => 'Não foi possível registrar a denúncia agora. Tente novamente.'], 500); // Continua expressão ou bloco pertencente a função responderDenunciaVaga.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
