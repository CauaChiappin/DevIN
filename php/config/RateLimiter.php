<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/config/RateLimiter.php
 * Finalidade: rate limiter.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * Lightweight fixed-window limiter shared by PHP requests on this host.
 * The key is hashed before it is used as a filename, so email addresses and
 * client IPs are not written to disk in plain text.
 */
final class RateLimiter // Declara o tipo RateLimiter e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Método consume: encapsula uma responsabilidade reutilizável do módulo no contexto de rate limiter. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function consume(string $key, int $limit, int $windowSeconds): int // Declara função/método consume, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        /* Conta chamadas em uma janela fixa. O arquivo é travado durante leitura e gravação
         * para que requisições simultâneas não percam incrementos da contagem. */
        // Cada chave tem seu próprio arquivo; o hash não deixa IPs ou e-mails visíveis no nome.
        $directory = dirname(__DIR__, 2) . '/storage/rate-limits'; // Atribui um valor à variável PHP $directory.
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Rate limiter storage is unavailable.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $path = $directory . '/' . hash('sha256', $key) . '.json'; // Atribui um valor à variável PHP $path.
        $handle = fopen($path, 'c+'); // Atribui um valor à variável PHP $handle.
        if ($handle === false || !flock($handle, LOCK_EX)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (is_resource($handle)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                fclose($handle); // Continua expressão ou bloco pertencente a função consume.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            throw new RuntimeException('Rate limiter storage is unavailable.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // O bloqueio exclusivo evita que duas requisições alterem a contagem ao mesmo tempo.
            rewind($handle); // Continua expressão ou bloco pertencente a função consume.
            $contents = stream_get_contents($handle); // Atribui um valor à variável PHP $contents.
            $record = is_string($contents) ? json_decode($contents, true) : null; // Converte dados entre estrutura interna e representação JSON.
            $now = time(); // Atribui um valor à variável PHP $now.

            if (!is_array($record) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                || !isset($record['started'], $record['count']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || !is_int($record['started']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || !is_int($record['count']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || $record['started'] + $windowSeconds <= $now // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ) { // Continua expressão ou bloco pertencente a função consume.
                $record = ['started' => $now, 'count' => 0]; // Atribui um valor à variável PHP $record.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $retryAfter = max(0, $record['started'] + $windowSeconds - $now); // Atribui um valor à variável PHP $retryAfter.
            // Retorna segundos restantes quando o limite já foi atingido; zero significa permitido.
            if ($record['count'] >= $limit) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                return $retryAfter; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $record['count']++; // Continua expressão ou bloco pertencente a função consume.
            rewind($handle); // Continua expressão ou bloco pertencente a função consume.
            ftruncate($handle, 0); // Continua expressão ou bloco pertencente a função consume.
            fwrite($handle, json_encode($record, JSON_THROW_ON_ERROR)); // Converte dados entre estrutura interna e representação JSON.
            fflush($handle); // Continua expressão ou bloco pertencente a função consume.

            return 0; // Retorna ou produz resultado da função, conforme a expressão informada.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            flock($handle, LOCK_UN); // Continua expressão ou bloco pertencente a função consume.
            fclose($handle); // Continua expressão ou bloco pertencente a função consume.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método clear: encapsula uma responsabilidade reutilizável do módulo no contexto de rate limiter. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function clear(string $key): void // Declara função/método clear, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Uma autenticação bem-sucedida pode limpar a contagem para que falhas antigas não mantenham o usuário bloqueado.
        $path = dirname(__DIR__, 2) . '/storage/rate-limits/' . hash('sha256', $key) . '.json'; // Atribui um valor à variável PHP $path.
        if (is_file($path)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            @unlink($path); // Continua expressão ou bloco pertencente a função clear.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método clientIp: encapsula uma responsabilidade reutilizável do módulo no contexto de rate limiter. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function clientIp(): string // Declara função/método clientIp, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Usa REMOTE_ADDR, que o servidor define, em vez de confiar em cabeçalhos encaminhados pelo cliente.
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'); // Atribui um valor à variável PHP $ip.
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'unknown'; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
