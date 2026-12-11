<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Jarvis/JobLanguageAudit.php
 * Finalidade: identificar termos potencialmente ofensivos sem alterar anúncios.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * Triagem somente de leitura de linguagem de vagas para o JARVIS Admin.
 * Não classifica conteúdo como ilícito, não altera vagas e não usa o modelo
 * para executar consultas. Resultados são INDÍCIOS para revisão humana.
 */
final class JobLanguageAudit // Declara o tipo JobLanguageAudit e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    private const BATCH_SIZE = 200; // Define membro, visibilidade ou método de uma classe.
    private const MAX_SCANNED = 2000; // Define membro, visibilidade ou método de uma classe.
    private const MAX_REPORTED = 20; // Define membro, visibilidade ou método de uma classe.

    /** Padrões intencionalmente conservadores; termos isolados podem gerar falso positivo. */
    private const RULES = [ // Define membro, visibilidade ou método de uma classe.
        'Possível linguagem insultuosa' => '~\b(?:idiota|imbecil|burro|burra|vagabund[oa]s?|in[uú]te(?:is|l)|ot[aá]ri[oa]s?|retardad[oa]s?)\b~iu', // Declara ou continua um valor literal usado pela instrução em andamento.
        'Possível palavrão ou ataque pessoal' => '~\b(?:merda|porra|filh[oa]s? da puta|fdp)\b~iu', // Declara ou continua um valor literal usado pela instrução em andamento.
        'Possível exclusão por gênero' => '~\b(?:s[oó] homens|somente homens|apenas homens|s[oó] mulheres|somente mulheres|apenas mulheres|n[aã]o (?:aceitamos|contratamos) (?:homens|mulheres))\b~iu', // Declara ou continua um valor literal usado pela instrução em andamento.
        'Possível exclusão por idade' => '~\b(?:idade m[aá]xima|at[eé] \d{2} anos|menores de \d{2} anos n[aã]o)\b~iu', // Declara ou continua um valor literal usado pela instrução em andamento.
        'Possível exclusão por deficiência' => '~\b(?:sem deficientes|n[aã]o (?:aceitamos|contratamos) (?:pcd|pessoas com defici[eê]ncia))\b~iu', // Declara ou continua um valor literal usado pela instrução em andamento.
        'Exigência subjetiva que merece revisão' => '~\b(?:boa apar[eê]ncia|apar[eê]ncia impec[aá]vel)\b~iu', // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Detalhe DevIN: Método requested: encapsula uma responsabilidade reutilizável do módulo no contexto de identificar termos potencialmente ofensivos sem alterar anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function requested(string $message): bool // Declara função/método requested, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $normalized = mb_strtolower($message, 'UTF-8'); // Atribui um valor à variável PHP $normalized.
        $normalized = strtr($normalized, ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','é'=>'e','ê'=>'e','í'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ç'=>'c']); // Atribui um valor à variável PHP $normalized.
        return preg_match('~\b(?:vaga|vagas|anuncio|anuncios)\b~u', $normalized) === 1 // Retorna ou produz resultado da função, conforme a expressão informada.
            && preg_match('~\b(?:ofensiv\w*|inapropriad\w*|inadequad\w*|discriminatori\w*|preconceituos\w*|abusiv\w*|assedi\w*|toxic\w*|impropri\w*)\b~u', $normalized) === 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            && preg_match('~\b(?:verifi\w*|analis\w*|revis\w*|procur\w*|busc\w*|detect\w*|encontr\w*|identific\w*|varr\w*|examin\w*|exist\w*|tem|ha)\b~u', $normalized) === 1; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** @return list<array{categoria:string,trecho:string,campo:string}> */
    // Detalhe DevIN: Método reviewText: encapsula uma responsabilidade reutilizável do módulo no contexto de identificar termos potencialmente ofensivos sem alterar anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function reviewText(string $title, string $description): array // Declara função/método reviewText, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $matches = []; // Atribui um valor à variável PHP $matches.
        foreach (['título' => $title, 'descrição' => $description] as $field => $text) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            foreach (self::RULES as $label => $regex) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                if (preg_match($regex, $text, $found, PREG_OFFSET_CAPTURE) !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    continue; // Controla a continuação ou saída de laço/seleção.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $byteOffset = (int) $found[0][1]; // Atribui um valor à variável PHP $byteOffset.
                $start = max(0, mb_strlen(substr($text, 0, $byteOffset), 'UTF-8') - 55); // Atribui um valor à variável PHP $start.
                $snippet = mb_substr($text, $start, 150, 'UTF-8'); // Atribui um valor à variável PHP $snippet.
                $snippet = trim(preg_replace('/\s+/u', ' ', $snippet) ?? ''); // Atribui um valor à variável PHP $snippet.
                $matches[] = [ // Atribui propriedade, resultado ou associação de chave e valor.
                    'categoria' => $label, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'trecho' => $snippet, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'campo' => $field, // Declara ou continua um valor literal usado pela instrução em andamento.
                ]; // Finaliza expressão, lista, função ou bloco sintático.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $matches; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método scan: encapsula uma responsabilidade reutilizável do módulo no contexto de identificar termos potencialmente ofensivos sem alterar anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function scan(mysqli $db): array // Declara função/método scan, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $total = (int) $db->query('SELECT COUNT(*) FROM vagas')->fetch_row()[0]; // Executa ou lê resultados de uma consulta ao banco.
        $cursor = PHP_INT_MAX; // Atribui um valor à variável PHP $cursor.
        $scanned = 0; // Atribui um valor à variável PHP $scanned.
        $flagged = 0; // Atribui um valor à variável PHP $flagged.
        $results = []; // Atribui um valor à variável PHP $results.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $statement = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'SELECT id_vaga, titulo, descricao FROM vagas ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . 'WHERE id_vaga < ? ORDER BY id_vaga DESC LIMIT ' . self::BATCH_SIZE // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            while ($scanned < self::MAX_SCANNED) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $statement->bind_param('i', $cursor); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $statement->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $rows = $statement->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
                if ($rows === []) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    break; // Controla a continuação ou saída de laço/seleção.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                foreach ($rows as $row) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    $cursor = (int) $row['id_vaga']; // Atribui um valor à variável PHP $cursor.
                    $scanned++; // Continua expressão ou bloco pertencente a função scan.
                    $indicators = self::reviewText((string) $row['titulo'], (string) ($row['descricao'] ?? '')); // Atribui um valor à variável PHP $indicators.
                    if ($indicators !== []) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $flagged++; // Continua expressão ou bloco pertencente a função scan.
                        if (count($results) < self::MAX_REPORTED) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                            $results[] = [ // Atribui propriedade, resultado ou associação de chave e valor.
                                'id' => $cursor, // Declara ou continua um valor literal usado pela instrução em andamento.
                                'titulo' => mb_substr((string) $row['titulo'], 0, 100, 'UTF-8'), // Declara ou continua um valor literal usado pela instrução em andamento.
                                'indicadores' => array_slice($indicators, 0, 3), // Declara ou continua um valor literal usado pela instrução em andamento.
                            ]; // Finaliza expressão, lista, função ou bloco sintático.
                        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if (count($rows) < self::BATCH_SIZE) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    break; // Controla a continuação ou saída de laço/seleção.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            $statement->close(); // Continua expressão ou bloco pertencente a função scan.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['total' => $total, 'analisadas' => $scanned, 'sinalizadas' => $flagged, // Retorna ou produz resultado da função, conforme a expressão informada.
            'amostra' => $results, 'parcial' => $scanned < $total]; // Declara ou continua um valor literal usado pela instrução em andamento.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método format: transforma ou normaliza dados para o formato esperado no contexto de identificar termos potencialmente ofensivos sem alterar anúncios. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function format(array $scan): string // Declara função/método format, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $out = 'Triagem de linguagem de vagas (consulta real ao MySQL, somente leitura).' . "\n" // Atribui um valor à variável PHP $out.
            . 'Vagas verificadas: ' . $scan['analisadas'] . ' de ' . $scan['total'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . '. Com indícios: ' . $scan['sinalizadas'] . '.' . "\n"; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if ($scan['parcial']) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $out .= 'ATENÇÃO: varredura parcial; limite de 2.000 vagas por solicitação. ' // Continua expressão ou bloco pertencente a função format.
                . 'Não é possível concluir sobre as demais.' . "\n"; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($scan['sinalizadas'] === 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $out .= 'Nenhum termo das regras atuais foi encontrado nas vagas verificadas. ' // Continua expressão ou bloco pertencente a função format.
                . 'Isso NÃO comprova ausência de conteúdo ofensivo ou discriminatório.' . "\n"; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        foreach ($scan['amostra'] as $job) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $out .= "\n" . 'Vaga #' . $job['id'] . ' — ' . $job['titulo'] . "\n"; // Continua expressão ou bloco pertencente a função format.
            foreach ($job['indicadores'] as $indicator) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $out .= '- ' . $indicator['categoria'] . ' (' . $indicator['campo'] // Continua expressão ou bloco pertencente a função format.
                    . '): “' . $indicator['trecho'] . '”' . "\n"; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($scan['sinalizadas'] > count($scan['amostra'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $out .= "\n" . 'Exibidas apenas as primeiras ' . count($scan['amostra']) // Continua expressão ou bloco pertencente a função format.
                . ' vagas sinalizadas para manter o relatório legível.' . "\n"; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $out . "\n" . 'Atenção: triagem por expressões, sujeita a falsos positivos e negativos. ' // Retorna ou produz resultado da função, conforme a expressão informada.
            . 'Examine o contexto e a legalidade com revisão humana. ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'Nenhuma vaga foi editada, suspensa ou excluída.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
