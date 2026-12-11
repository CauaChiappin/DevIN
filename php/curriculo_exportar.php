<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/curriculo_exportar.php
 * Finalidade: curriculo exportar.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ResumeDocument.php'; // Inclui dependência PHP necessária à execução do módulo.

$usuario = requireWebAuth('pessoa'); // Atribui um valor à variável PHP $usuario.
if (requestString($_GET, 'formato') !== 'docx') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    http_response_code(400); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Formato não suportado.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
if (!class_exists(ZipArchive::class)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    http_response_code(503); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('A hospedagem não oferece suporte à exportação DOCX.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$connection = getDatabaseConnection(); // Atribui um valor à variável PHP $connection.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $document = ResumeDocument::find($connection, (int) $usuario['id']); // Atribui um valor à variável PHP $document.
    $resume = json_decode((string) ($document['conteudo_json'] ?? ''), true); // Converte dados entre estrutura interna e representação JSON.
    if (!is_array($resume)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $statement = $connection->prepare('SELECT nome_social, grau_de_escolaridade, cursos, experiencia, idiomas FROM curriculo WHERE id_pessoa = ? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $personId = (int) $usuario['id']; // Atribui um valor à variável PHP $personId.
        $statement->bind_param('i', $personId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $statement->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $legacyResume = $statement->get_result()->fetch_assoc() ?? []; // Executa ou lê resultados de uma consulta ao banco.
        $statement->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        $resume = [ // Atribui um valor à variável PHP $resume.
            'nome' => (string) ($legacyResume['nome_social'] ?? $usuario['nome']), // Declara ou continua um valor literal usado pela instrução em andamento.
            'resumo' => '', // Declara ou continua um valor literal usado pela instrução em andamento.
            'formacao' => (string) ($legacyResume['grau_de_escolaridade'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
            'experiencia' => (string) ($legacyResume['experiencia'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
            'cursos' => (string) ($legacyResume['cursos'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
            'idiomas' => (string) ($legacyResume['idiomas'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
    $connection->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$sections = [ // Atribui um valor à variável PHP $sections.
    'Resumo profissional' => (string) ($resume['resumo'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
    'Formação' => (string) ($resume['formacao'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
    'Experiência profissional' => (string) ($resume['experiencia'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
    'Cursos e certificações' => (string) ($resume['cursos'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
    'Idiomas' => (string) ($resume['idiomas'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
$xmlEscape = static fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8'); // Atribui um valor à variável PHP $xmlEscape.
$paragraph = static function (string $text) use ($xmlEscape): string { // Define função anônima usada como operação ou callback.
    $lines = preg_split('/\R/u', $text) ?: [$text]; // Atribui um valor à variável PHP $lines.
    $runs = ''; // Atribui um valor à variável PHP $runs.
    foreach ($lines as $index => $line) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        if ($index > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $runs .= '<w:r><w:br/></w:r>'; // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $runs .= '<w:r><w:t xml:space="preserve">' . $xmlEscape($line) . '</w:t></w:r>'; // Continua expressão ou bloco pertencente a função anônima.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return '<w:p>' . $runs . '</w:p>'; // Retorna ou produz resultado da função, conforme a expressão informada.
}; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$body = '<w:p><w:pPr><w:pStyle w:val="Title"/></w:pPr><w:r><w:t>' // Atribui um valor à variável PHP $body.
    . $xmlEscape((string) ($resume['nome'] ?? $usuario['nome'])) . '</w:t></w:r></w:p>'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
foreach ($sections as $heading => $content) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    if (trim($content) === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        continue; // Controla a continuação ou saída de laço/seleção.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $body .= '<w:p><w:pPr><w:pStyle w:val="Heading1"/></w:pPr><w:r><w:t>' . $xmlEscape($heading) . '</w:t></w:r></w:p>'; // Continua expressão ou bloco pertencente a função anônima.
    $body .= $paragraph($content); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' // Atribui um valor à variável PHP $documentXml.
    . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . $body // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440"/></w:sectPr>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '</w:body></w:document>'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' // Atribui um valor à variável PHP $stylesXml.
    . '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:rPr><w:sz w:val="22"/></w:rPr></w:style>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<w:style w:type="paragraph" w:styleId="Title"><w:name w:val="Title"/><w:rPr><w:b/><w:sz w:val="36"/></w:rPr></w:style>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="heading 1"/><w:rPr><w:b/><w:sz w:val="26"/></w:rPr></w:style>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '</w:styles>'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$temporaryPath = tempnam(sys_get_temp_dir(), 'devin-resume-'); // Atribui um valor à variável PHP $temporaryPath.
if ($temporaryPath === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    http_response_code(500); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Não foi possível preparar o arquivo.'); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$archive = new ZipArchive(); // Atribui um valor à variável PHP $archive.
if ($archive->open($temporaryPath, ZipArchive::OVERWRITE) !== true) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    @unlink($temporaryPath); // Continua expressão ou bloco pertencente a função anônima.
    http_response_code(500); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Não foi possível gerar o arquivo DOCX.'); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$archive->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' // Continua expressão ou bloco pertencente a função anônima.
    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<Default Extension="xml" ContentType="application/xml"/>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>' // Interage com a página, elementos visíveis ou eventos do navegador.
    . '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '</Types>'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$archive->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' // Continua expressão ou bloco pertencente a função anônima.
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>' // Interage com a página, elementos visíveis ou eventos do navegador.
    . '</Relationships>'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$archive->addFromString('word/document.xml', $documentXml); // Interage com a página, elementos visíveis ou eventos do navegador.
$archive->addFromString('word/styles.xml', $stylesXml); // Continua expressão ou bloco pertencente a função anônima.
$archive->addFromString('word/_rels/document.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' // Interage com a página, elementos visíveis ou eventos do navegador.
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    . '</Relationships>'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$archive->close(); // Continua expressão ou bloco pertencente a função anônima.

header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Content-Disposition: attachment; filename="curriculo.docx"'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Content-Length: ' . (string) filesize($temporaryPath)); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Cache-Control: private, no-store'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
readfile($temporaryPath); // Continua expressão ou bloco pertencente a função anônima.
@unlink($temporaryPath); // Continua expressão ou bloco pertencente a função anônima.