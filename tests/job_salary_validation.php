<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

require_once __DIR__ . '/../php/controllers/JobSchema.php'; // Inclui dependência PHP necessária à execução do módulo.

$validCases = [ // Atribui um valor à variável PHP $validCases.
    '100' => '100.00', // Declara ou continua um valor literal usado pela instrução em andamento.
    '100,5' => '100.50', // Declara ou continua um valor literal usado pela instrução em andamento.
    '1234,56' => '1234.56', // Declara ou continua um valor literal usado pela instrução em andamento.
    '1.234,56' => '1234.56', // Declara ou continua um valor literal usado pela instrução em andamento.
    '1.234' => '1234.00', // Declara ou continua um valor literal usado pela instrução em andamento.
    '100.50' => '100.50', // Declara ou continua um valor literal usado pela instrução em andamento.
    '99.999.999,99' => '99999999.99', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.

foreach ($validCases as $input => $expected) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $actual = validarSalarioMensal((string) $input); // Atribui um valor à variável PHP $actual.
    if ($actual !== $expected) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new RuntimeException("Unexpected normalized salary for {$input}: {$actual}"); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

foreach (['1,234', '1.234,567', '1..234,50', '100000000,00', '-1'] as $input) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        validarSalarioMensal($input); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } catch (InvalidArgumentException) { // Captura exceção ou erro para tratar a falha de execução.
        continue; // Controla a continuação ou saída de laço/seleção.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    throw new RuntimeException("Invalid salary was accepted: {$input}"); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

echo "Salary validation: OK\n"; // Produz saída ou conteúdo da resposta do programa.
