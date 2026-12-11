<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

require_once dirname(__DIR__) . '/php/controllers/Jarvis/JobLanguageAudit.php'; // Inclui dependência PHP necessária à execução do módulo.

function assertAudit(bool $value, string $label): void // Declara função/método assertAudit, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!$value) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new RuntimeException('Falha na triagem: ' . $label); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

assertAudit(JobLanguageAudit::requested('Verifique vagas com linguagem ofensiva'), 'pedido de triagem'); // Continua expressão ou bloco pertencente a função assertAudit.
assertAudit(JobLanguageAudit::requested('Analise vagas discriminatórias'), 'acentos'); // Continua expressão ou bloco pertencente a função assertAudit.
assertAudit(!JobLanguageAudit::requested('Quantas vagas temos?'), 'pergunta comum não deve acionar auditoria'); // Continua expressão ou bloco pertencente a função assertAudit.

$safe = JobLanguageAudit::reviewText('Desenvolvedor PHP', // Atribui um valor à variável PHP $safe.
    'Contratamos pessoas de qualquer gênero e pessoas com deficiência, sem restrição de idade.'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertAudit($safe === [], 'anúncio inclusivo'); // Continua expressão ou bloco pertencente a função assertAudit.

$cases = [ // Atribui um valor à variável PHP $cases.
    ['Buscamos apenas homens', '', 'Possível exclusão por gênero'], // Continua expressão ou bloco pertencente a função assertAudit.
    ['Vaga com idade máxima 25 anos', '', 'Possível exclusão por idade'], // Continua expressão ou bloco pertencente a função assertAudit.
    ['Empresa não aceita PCD', 'Não aceitamos pessoas com deficiência.', 'Possível exclusão por deficiência'], // Continua expressão ou bloco pertencente a função assertAudit.
    ['Vaga para imbecil', '', 'Possível linguagem insultuosa'], // Continua expressão ou bloco pertencente a função assertAudit.
    ['Requisito: boa aparência', '', 'Exigência subjetiva que merece revisão'], // Continua expressão ou bloco pertencente a função assertAudit.
]; // Finaliza expressão, lista, função ou bloco sintático.
foreach ($cases as [$title,$description,$expected]) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $hits = JobLanguageAudit::reviewText($title, $description); // Atribui um valor à variável PHP $hits.
    assertAudit(in_array($expected, array_column($hits, 'categoria'), true), $expected); // Continua expressão ou bloco pertencente a função assertAudit.
    foreach ($hits as $hit) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        assertAudit(mb_strlen($hit['trecho'], 'UTF-8') <= 150, 'trecho limitado'); // Continua expressão ou bloco pertencente a função assertAudit.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$partialReport = JobLanguageAudit::format([ // Atribui um valor à variável PHP $partialReport.
    'total'=>2300, 'analisadas'=>2000, 'sinalizadas'=>1, // Declara ou continua um valor literal usado pela instrução em andamento.
    'amostra'=>[['id'=>31,'titulo'=>'Anúncio de teste','indicadores'=>[ // Declara ou continua um valor literal usado pela instrução em andamento.
        ['categoria'=>'Possível linguagem insultuosa','campo'=>'descrição','trecho'=>'imbecil'] // Continua expressão ou bloco pertencente a função assertAudit.
    ]]], // Finaliza expressão, lista, função ou bloco sintático.
    'parcial'=>true // Declara ou continua um valor literal usado pela instrução em andamento.
]); // Finaliza expressão, lista, função ou bloco sintático.
assertAudit(str_contains($partialReport, 'varredura parcial'), 'alerta de cobertura'); // Continua expressão ou bloco pertencente a função assertAudit.
assertAudit(str_contains($partialReport, 'Nenhuma vaga foi editada'), 'read-only e revisão humana'); // Continua expressão ou bloco pertencente a função assertAudit.

echo "Job Language Audit Extended: OK\n"; // Produz saída ou conteúdo da resposta do programa.
