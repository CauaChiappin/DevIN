<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/** Teste local sem MySQL ou chamadas de rede para o contexto enviado ao JARVIS. */
require_once __DIR__ . '/../php/controllers/Jarvis/SupportAiAssistant.php'; // Inclui dependência PHP necessária à execução do módulo.

$detail = [ // Atribui um valor à variável PHP $detail.
    'ticket' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
        'category' => 'erro', // Declara ou continua um valor literal usado pela instrução em andamento.
        'requester_name' => 'NomePrivado', // Declara ou continua um valor literal usado pela instrução em andamento.
        'requester_email' => 'privado@example.com', // Declara ou continua um valor literal usado pela instrução em andamento.
        'description' => 'Olá, meu email é teste@example.com e o telefone +55 (11) 98765-4321. Token: segredo123. Não consigo anexar currículo.', // Declara ou continua um valor literal usado pela instrução em andamento.
    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    'replies' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
        ['message' => 'Enviei o comprovante para atendimento@example.org'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
]; // Finaliza expressão, lista, função ou bloco sintático.
$messages = SupportAiAssistant::messages($detail); // Atribui um valor à variável PHP $messages.
if (count($messages) !== 2 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    || $messages[0]['role'] !== 'system' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    || $messages[1]['role'] !== 'user') { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    throw new RuntimeException('Contrato de mensagens do JARVIS inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$payload = $messages[1]['content']; // Atribui um valor à variável PHP $payload.
foreach (['NomePrivado', 'privado@example.com', 'teste@example.com', 'atendimento@example.org', 'segredo123', '98765-4321'] as $private) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    if (str_contains($payload, $private)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new RuntimeException('Dado privado não foi ocultado: ' . $private); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
if (!str_contains($payload, '[dado ocultado]') // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    || !str_contains($payload, 'Não consigo anexar currículo.') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    || !str_contains($messages[0]['content'], 'RASCUNHO')) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    throw new RuntimeException('Contexto anonimizado ou instruções de segurança ausentes.'); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
echo "SupportAiAssistant: OK\n"; // Produz saída ou conteúdo da resposta do programa.
