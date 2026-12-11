<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/csrf.php
 * Finalidade: csrf.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.

header('Content-Type: application/json; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Cache-Control: no-store, no-cache, must-revalidate'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    // Entrega token por JSON para chamadas assíncronas e impede que intermediários o armazenem.
    startSecureSession(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    echo json_encode( // Converte dados entre estrutura interna e representação JSON.
        ['sucesso' => true, 'token' => csrfToken()], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (Throwable $e) { // Captura exceção ou erro para tratar a falha de execução.
    http_response_code(500); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    echo json_encode( // Converte dados entre estrutura interna e representação JSON.
        ['sucesso' => false, 'mensagem' => 'Não foi possível gerar o token CSRF.'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
