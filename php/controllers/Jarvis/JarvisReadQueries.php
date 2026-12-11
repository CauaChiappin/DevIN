<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/** Consultas determinísticas, somente leitura. Nenhuma instrução SQL vem do modelo. */
final class JarvisReadQueries // Declara o tipo JarvisReadQueries e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    private static function normalized(string $message): string // Declara função/método normalized, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return trim(preg_replace('/\s+/u', ' ', strtr(mb_strtolower($message, 'UTF-8'), // Retorna ou produz resultado da função, conforme a expressão informada.
            ['á'=>'a','à'=>'a','ã'=>'a','â'=>'a','é'=>'e','ê'=>'e','í'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ç'=>'c'])) ?? ''); // Continua expressão ou bloco pertencente a função normalized.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Ranking sem dados pessoais nem inferências de perfil do candidato. */
    public static function rankingIntent(string $message): ?array // Declara função/método rankingIntent, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $text = self::normalized($message); // Atribui um valor à variável PHP $text.
        // Accept only explicit read-only qualifiers; never discard arbitrary trailing instructions.
        $text = preg_replace('/[.!?;,]\s+(?:use (?:a )?consulta (?:do|ao) devin(?: e nao inclua dados pessoais)?|nao inclua dados pessoais|sem dados pessoais|somente dados do devin)[.!?]*$/u', '', $text) ?? $text; // Atribui um valor à variável PHP $text.
        if (preg_match('/\b(?:exclua|excluir|apague|remova|envie|mande|publique|altere|crie|como|explique|para mim|meu perfil)\b/u', $text)) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // Alternate natural order: company before the salary criterion.
        if (preg_match('/^(?:jarvis(?:devin)?[,!: ]*)?(?:qual (?:e )?|quais (?:sao )?)(?:a |as )?vagas? (?:da|do|de|das|dos|na|no) ([\p{L}\p{N}][\p{L}\p{N} &.\x27’-]{0,99}?) (?:tem|possui|possuem|oferece|oferecem|com) (?:o )?maior salario[.!?]?$/u', $text, $companyFirst)) return ['company'=>trim($companyFirst[1])]; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!preg_match('/^(?:jarvis(?:devin)?[,!: ]*)?(?:(?:qual (?:e |sao )?|quais (?:sao )?|mostre |liste |me mostre |encontre |compare |ranking (?:de |das )?)(?:a |as |o |os )?)?(?:(?:melhor(?:es)?|mais bem pagas?) vagas?|vagas? (?:melhor(?:es)? remuneradas?|(?:com|possui|possuem|tem|oferece|oferecem) (?:o )?maior salario|mais bem pagas?))(?: (?:disponivel|disponiveis|ativa|ativas|do devin|no devin))*(?: (?:da|do|de|das|dos|na|no) ([\p{L}\p{N}][\p{L}\p{N} &.\x27’-]{0,99}?))?[.!?]?$/u', $text, $match)) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return ['company'=>isset($match[1]) ? trim($match[1]) : null]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function jobRankingRequested(string $message): bool // Declara função/método jobRankingRequested, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return self::rankingIntent($message) !== null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Resolve only a unique registered name; no approximate or global fallback. */
    public static function resolveCompany(mysqli $db, string $name): array // Declara função/método resolveCompany, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt = $db->prepare('SELECT id_empresa AS id, nome AS name FROM empresa WHERE CONVERT(nome USING utf8mb4) COLLATE utf8mb4_unicode_ci = ? LIMIT 2'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('s', $name); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função resolveCompany.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function rankingAnswer(mysqli $db, array $intent): string // Declara função/método rankingAnswer, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $name = $intent['company']; // Atribui um valor à variável PHP $name.
        if ($name === null) return self::formatRanking(self::rankedJobs($db)); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $companies = self::resolveCompany($db, $name); // Atribui um valor à variável PHP $companies.
        // Treat 'empresa' as a qualifier only if the full registered name did not match.
        if (!$companies && str_starts_with($name, 'empresa ')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $companies = self::resolveCompany($db, substr($name, 8)); // Atribui um valor à variável PHP $companies.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!$companies) return 'Não encontrei uma empresa cadastrada com esse nome: ' . self::singleLine($name) . '. Nenhum ranking global foi executado.'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (count($companies) !== 1) return 'Há mais de uma empresa com esse nome. Consulte a empresa pelo ID antes de comparar vagas. Nenhum ranking global foi executado.'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $company = $companies[0]; // Atribui um valor à variável PHP $company.
        return self::formatRanking(self::rankedJobs($db, (int)$company['id']), (string)$company['name']); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function overviewRequested(string $message): bool // Declara função/método overviewRequested, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $text = self::normalized($message); // Atribui um valor à variável PHP $text.
        return preg_match('/\b(?:analise|avalie|diagnostique)\b.{0,60}\bdevin\b/u', $text) === 1 // Retorna ou produz resultado da função, conforme a expressão informada.
            && !preg_match('/\b(?:exclua|apague|envie|altere|cpf|senha|token)\b/u', $text); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Mesmo critério de disponibilidade do portal, sem chamar migração/UPDATE. */
    public static function rankedJobs(mysqli $db, ?int $companyId = null): array // Declara função/método rankedJobs, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt = $db->prepare("SELECT v.id_vaga AS id, v.titulo AS title, e.nome AS company, v.salario_mensal AS salary
            FROM vagas v INNER JOIN empresa e ON e.id_empresa=v.id_empresa
            WHERE (? IS NULL OR v.id_empresa = ?) AND v.encerrada_em IS NULL
              AND (v.criterio_encerramento NOT IN ('prazo','qualquer') OR v.data_encerramento > CURRENT_TIMESTAMP)
              AND (v.criterio_encerramento NOT IN ('limite','qualquer') OR v.limite_aprovados <= 0
                   OR (SELECT COUNT(*) FROM candidatura c WHERE c.id_vaga=v.id_vaga AND c.status='aprovado') < v.limite_aprovados)
              AND v.salario_mensal > 0
            ORDER BY v.salario_mensal DESC, v.id_vaga DESC LIMIT 5"); // Continua expressão ou bloco pertencente a função rankedJobs.
        $stmt->bind_param('ii', $companyId, $companyId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função rankedJobs.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function formatRanking(array $rows, ?string $company = null): string // Declara função/método formatRanking, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!$rows) return 'Não encontrei vagas disponíveis com salário mensal informado' . ($company !== null ? ' na empresa ' . self::singleLine($company) : '') . '. Isso não significa que não existam vagas abertas.'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $lines = ['## Vagas com maior remuneração' . ($company !== null ? ' — ' . self::singleLine($company) : ''), 'Usei o salário mensal informado como critério objetivo; não é uma avaliação de adequação ao seu perfil, benefícios ou qualidade geral.', '']; // Atribui um valor à variável PHP $lines.
        foreach ($rows as $i => $row) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $lines[] = ($i + 1) . '. #' . (int)$row['id'] . ' — ' . self::singleLine((string)$row['title']) // Atribui propriedade, resultado ou associação de chave e valor.
                . ' | ' . self::singleLine((string)$row['company']) . ' | R$ ' . number_format((float)$row['salary'], 2, ',', '.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $lines[] = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        $lines[] = 'Fonte: banco DevIN. Apenas vagas abertas com remuneração positiva; até 5 resultados.'; // Atribui propriedade, resultado ou associação de chave e valor.
        return implode("\n", $lines); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    private static function singleLine(string $value): string // Declara função/método singleLine, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return mb_substr(trim(preg_replace('/[\r\n\x00-\x1f]+/u', ' ', $value) ?? ''), 0, 120, 'UTF-8'); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Só agregados numéricos; nunca nomes, e-mails, descrições ou registros. */
    public static function aggregateContext(array $overview): string // Declara função/método aggregateContext, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $labels = ['empresas','pessoas','vagas','candidaturas','contratacoes','denuncias_pendentes','suporte_aberto']; // Atribui um valor à variável PHP $labels.
        $safe = []; // Atribui um valor à variável PHP $safe.
        foreach ($labels as $key) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $value = $overview[$key] ?? null; // Atribui um valor à variável PHP $value.
            $safe[$key] = is_int($value) && $value >= 0 ? $value : null; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return json_encode($safe, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
