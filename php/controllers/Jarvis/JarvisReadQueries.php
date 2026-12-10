<?php
declare(strict_types=1);

/** Consultas determinísticas, somente leitura. Nenhuma instrução SQL vem do modelo. */
final class JarvisReadQueries
{
    private static function normalized(string $message): string
    {
        return trim(preg_replace('/\s+/u', ' ', strtr(mb_strtolower($message, 'UTF-8'),
            ['á'=>'a','à'=>'a','ã'=>'a','â'=>'a','é'=>'e','ê'=>'e','í'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ç'=>'c'])) ?? '');
    }

    /** Ranking sem dados pessoais nem inferências de perfil do candidato. */
    public static function rankingIntent(string $message): ?array
    {
        $text = self::normalized($message);
        // Accept only explicit read-only qualifiers; never discard arbitrary trailing instructions.
        $text = preg_replace('/[.!?;,]\s+(?:use (?:a )?consulta (?:do|ao) devin(?: e nao inclua dados pessoais)?|nao inclua dados pessoais|sem dados pessoais|somente dados do devin)[.!?]*$/u', '', $text) ?? $text;
        if (preg_match('/\b(?:exclua|excluir|apague|remova|envie|mande|publique|altere|crie|como|explique|para mim|meu perfil)\b/u', $text)) return null;
        // Alternate natural order: company before the salary criterion.
        if (preg_match('/^(?:jarvis(?:devin)?[,!: ]*)?(?:qual (?:e )?|quais (?:sao )?)(?:a |as )?vagas? (?:da|do|de|das|dos|na|no) ([\p{L}\p{N}][\p{L}\p{N} &.\x27’-]{0,99}?) (?:tem|possui|possuem|oferece|oferecem|com) (?:o )?maior salario[.!?]?$/u', $text, $companyFirst)) return ['company'=>trim($companyFirst[1])];
        if (!preg_match('/^(?:jarvis(?:devin)?[,!: ]*)?(?:(?:qual (?:e |sao )?|quais (?:sao )?|mostre |liste |me mostre |encontre |compare |ranking (?:de |das )?)(?:a |as |o |os )?)?(?:(?:melhor(?:es)?|mais bem pagas?) vagas?|vagas? (?:melhor(?:es)? remuneradas?|(?:com|possui|possuem|tem|oferece|oferecem) (?:o )?maior salario|mais bem pagas?))(?: (?:disponivel|disponiveis|ativa|ativas|do devin|no devin))*(?: (?:da|do|de|das|dos|na|no) ([\p{L}\p{N}][\p{L}\p{N} &.\x27’-]{0,99}?))?[.!?]?$/u', $text, $match)) return null;
        return ['company'=>isset($match[1]) ? trim($match[1]) : null];
    }

    public static function jobRankingRequested(string $message): bool
    {
        return self::rankingIntent($message) !== null;
    }

    /** Resolve only a unique registered name; no approximate or global fallback. */
    public static function resolveCompany(mysqli $db, string $name): array
    {
        $stmt = $db->prepare('SELECT id_empresa AS id, nome AS name FROM empresa WHERE CONVERT(nome USING utf8mb4) COLLATE utf8mb4_unicode_ci = ? LIMIT 2');
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public static function rankingAnswer(mysqli $db, array $intent): string
    {
        $name = $intent['company'];
        if ($name === null) return self::formatRanking(self::rankedJobs($db));
        $companies = self::resolveCompany($db, $name);
        // Treat 'empresa' as a qualifier only if the full registered name did not match.
        if (!$companies && str_starts_with($name, 'empresa ')) {
            $companies = self::resolveCompany($db, substr($name, 8));
        }
        if (!$companies) return 'Não encontrei uma empresa cadastrada com esse nome: ' . self::singleLine($name) . '. Nenhum ranking global foi executado.';
        if (count($companies) !== 1) return 'Há mais de uma empresa com esse nome. Consulte a empresa pelo ID antes de comparar vagas. Nenhum ranking global foi executado.';
        $company = $companies[0];
        return self::formatRanking(self::rankedJobs($db, (int)$company['id']), (string)$company['name']);
    }

    public static function overviewRequested(string $message): bool
    {
        $text = self::normalized($message);
        return preg_match('/\b(?:analise|avalie|diagnostique)\b.{0,60}\bdevin\b/u', $text) === 1
            && !preg_match('/\b(?:exclua|apague|envie|altere|cpf|senha|token)\b/u', $text);
    }

    /** Mesmo critério de disponibilidade do portal, sem chamar migração/UPDATE. */
    public static function rankedJobs(mysqli $db, ?int $companyId = null): array
    {
        $stmt = $db->prepare("SELECT v.id_vaga AS id, v.titulo AS title, e.nome AS company, v.salario_mensal AS salary
            FROM vagas v INNER JOIN empresa e ON e.id_empresa=v.id_empresa
            WHERE (? IS NULL OR v.id_empresa = ?) AND v.encerrada_em IS NULL
              AND (v.criterio_encerramento NOT IN ('prazo','qualquer') OR v.data_encerramento > CURRENT_TIMESTAMP)
              AND (v.criterio_encerramento NOT IN ('limite','qualquer') OR v.limite_aprovados <= 0
                   OR (SELECT COUNT(*) FROM candidatura c WHERE c.id_vaga=v.id_vaga AND c.status='aprovado') < v.limite_aprovados)
              AND v.salario_mensal > 0
            ORDER BY v.salario_mensal DESC, v.id_vaga DESC LIMIT 5");
        $stmt->bind_param('ii', $companyId, $companyId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public static function formatRanking(array $rows, ?string $company = null): string
    {
        if (!$rows) return 'Não encontrei vagas disponíveis com salário mensal informado' . ($company !== null ? ' na empresa ' . self::singleLine($company) : '') . '. Isso não significa que não existam vagas abertas.';
        $lines = ['## Vagas com maior remuneração' . ($company !== null ? ' — ' . self::singleLine($company) : ''), 'Usei o salário mensal informado como critério objetivo; não é uma avaliação de adequação ao seu perfil, benefícios ou qualidade geral.', ''];
        foreach ($rows as $i => $row) {
            $lines[] = ($i + 1) . '. #' . (int)$row['id'] . ' — ' . self::singleLine((string)$row['title'])
                . ' | ' . self::singleLine((string)$row['company']) . ' | R$ ' . number_format((float)$row['salary'], 2, ',', '.');
        }
        $lines[] = '';
        $lines[] = 'Fonte: banco DevIN. Apenas vagas abertas com remuneração positiva; até 5 resultados.';
        return implode("\n", $lines);
    }

    private static function singleLine(string $value): string
    {
        return mb_substr(trim(preg_replace('/[\r\n\x00-\x1f]+/u', ' ', $value) ?? ''), 0, 120, 'UTF-8');
    }

    /** Só agregados numéricos; nunca nomes, e-mails, descrições ou registros. */
    public static function aggregateContext(array $overview): string
    {
        $labels = ['empresas','pessoas','vagas','candidaturas','contratacoes','denuncias_pendentes','suporte_aberto'];
        $safe = [];
        foreach ($labels as $key) {
            $value = $overview[$key] ?? null;
            $safe[$key] = is_int($value) && $value >= 0 ? $value : null;
        }
        return json_encode($safe, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
