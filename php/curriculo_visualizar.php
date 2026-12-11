<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/curriculo_visualizar.php
 * Finalidade: curriculo visualizar.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ResumeDocument.php'; // Inclui dependência PHP necessária à execução do módulo.

$usuario = requireWebAuth('pessoa'); // Atribui um valor à variável PHP $usuario.
$connection = getDatabaseConnection(); // Atribui um valor à variável PHP $connection.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $document = ResumeDocument::find($connection, (int) $usuario['id']); // Atribui um valor à variável PHP $document.
} finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
    $connection->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$path = ResumeDocument::absolutePath((string) ($document['arquivo_caminho'] ?? '')); // Atribui um valor à variável PHP $path.
if ($path === null || !is_readable($path)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    http_response_code(404); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit('Arquivo não encontrado.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$extension = strtolower(pathinfo((string) ($document['arquivo_nome'] ?? ''), PATHINFO_EXTENSION)); // Atribui um valor à variável PHP $extension.
if ($extension === 'pdf') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    $content = file_get_contents($path); // Atribui um valor à variável PHP $content.
    if (!is_string($content) || !str_starts_with($content, '%PDF-')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        http_response_code(422); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit('O arquivo PDF não pôde ser exibido.'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    header('Content-Type: application/pdf'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    header('Content-Length: ' . (string) filesize($path)); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    header('Content-Disposition: inline; filename="curriculo.pdf"'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    header('X-Content-Type-Options: nosniff'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    header('Cache-Control: private, no-store'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    readfile($path); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$paragraphs = []; // Atribui um valor à variável PHP $paragraphs.
if ($extension === 'docx' && class_exists(ZipArchive::class) && class_exists(DOMDocument::class)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    $archive = new ZipArchive(); // Atribui um valor à variável PHP $archive.
    if ($archive->open($path) === true) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $documentIndex = $archive->locateName('word/document.xml'); // Interage com a página, elementos visíveis ou eventos do navegador.
        $documentStats = $documentIndex === false ? false : $archive->statIndex($documentIndex); // Atribui um valor à variável PHP $documentStats.
        $xmlContent = is_array($documentStats) && (int) ($documentStats['size'] ?? 0) <= 5 * 1024 * 1024 // Atribui um valor à variável PHP $xmlContent.
            ? $archive->getFromName('word/document.xml') // Interage com a página, elementos visíveis ou eventos do navegador.
            : false; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $archive->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (is_string($xmlContent) && strlen($xmlContent) <= 5 * 1024 * 1024) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $xml = new DOMDocument(); // Atribui um valor à variável PHP $xml.
            $previousLibxmlState = libxml_use_internal_errors(true); // Atribui um valor à variável PHP $previousLibxmlState.
            $loaded = $xml->loadXML($xmlContent, LIBXML_NONET | LIBXML_NOBLANKS); // Atribui um valor à variável PHP $loaded.
            libxml_clear_errors(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            libxml_use_internal_errors($previousLibxmlState); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            if ($loaded) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $xpath = new DOMXPath($xml); // Atribui um valor à variável PHP $xpath.
                $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                foreach ($xpath->query('//w:p') ?: [] as $paragraph) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    $parts = []; // Atribui um valor à variável PHP $parts.
                    foreach ($xpath->query('.//w:t', $paragraph) ?: [] as $textNode) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                        $parts[] = $textNode->textContent; // Atribui propriedade, resultado ou associação de chave e valor.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $text = trim(implode('', $parts)); // Atribui um valor à variável PHP $text.
                    if ($text !== '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $paragraphs[] = $text; // Atribui propriedade, resultado ou associação de chave e valor.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

header('Content-Type: text/html; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('X-Content-Type-Options: nosniff'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Cache-Control: private, no-store'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.

?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->
<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>Prévia do currículo enviado</title> <!-- Declara elemento de marcação. -->
    <style>
        body { max-width: 820px; margin: 0 auto; padding: 32px 22px; color: #24394b; font: 16px/1.65 Georgia, serif; } /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
        h1 { padding-bottom: 14px; border-bottom: 2px solid #187b72; overflow-wrap: anywhere; } /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
        .resume-preview-text { white-space: pre-wrap; } /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
        .resume-preview-note { padding: 14px; background: #edf6f4; font-family: Arial, sans-serif; } /* Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior. */
    </style>
</head> <!-- Fecha elemento head do documento. -->
<body> <!-- Declara corpo visível da página. -->
    <h1><?= htmlspecialchars((string) ($document['arquivo_nome'] ?? 'Currículo'), ENT_QUOTES, 'UTF-8') ?></h1> <!-- Declara título principal. Contém dado dinâmico processado pelo PHP. -->
    <?php if ($extension === 'docx' && $paragraphs !== []): ?>
        <?php foreach ($paragraphs as $paragraph): ?>
            <p class="resume-preview-text"><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
        <?php endforeach; ?>
    <?php else: ?>
        <p class="resume-preview-note">A prévia deste formato não está disponível no navegador. <a href="curriculo_baixar.php">Baixar arquivo original</a>.</p> <!-- Declara parágrafo. A linha reúne múltiplos elementos. -->
    <?php endif; ?>
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->