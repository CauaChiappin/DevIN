<?php // Abre código PHP interpretado no servidor.
/**
 * REVISÃO DETALHADA DEVIN — php/auth/Jwt.php
 * Finalidade: jwt.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/../config/auth.php'; // Inclui dependência PHP necessária à execução do módulo.

class Jwt // Declara o tipo Jwt e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Método encode: encapsula uma responsabilidade reutilizável do módulo no contexto de jwt. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function encode(array $payload, string $secret): string // Declara função/método encode, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        /* Serializa cabeçalho e dados em Base64 URL-safe e assina as duas partes com HMAC-SHA256.
         * A assinatura detecta alterações, mas não criptografa o conteúdo do payload. */
        $header = [ // Atribui um valor à variável PHP $header.
            'alg' => 'HS256', // Declara ou continua um valor literal usado pela instrução em andamento.
            'typ' => 'JWT', // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.

        $headerJson = json_encode( // Converte dados entre estrutura interna e representação JSON.
            $header, // Continua expressão ou bloco pertencente a função encode.
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES // Continua expressão ou bloco pertencente a função encode.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $payloadJson = json_encode( // Converte dados entre estrutura interna e representação JSON.
            $payload, // Continua expressão ou bloco pertencente a função encode.
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES // Continua expressão ou bloco pertencente a função encode.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($headerJson === false || $payloadJson === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Erro ao criar o token JWT.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $headerEncoded = self::base64UrlEncode($headerJson); // Atribui um valor à variável PHP $headerEncoded.
        $payloadEncoded = self::base64UrlEncode($payloadJson); // Atribui um valor à variável PHP $payloadEncoded.

        // Assina header e payload juntos para detectar qualquer alteração no token.
        $signature = hash_hmac( // Atribui um valor à variável PHP $signature.
            'sha256', // Declara ou continua um valor literal usado pela instrução em andamento.
            $headerEncoded . '.' . $payloadEncoded, // Continua expressão ou bloco pertencente a função encode.
            $secret, // Continua expressão ou bloco pertencente a função encode.
            true // Continua expressão ou bloco pertencente a função encode.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $signatureEncoded = self::base64UrlEncode($signature); // Atribui um valor à variável PHP $signatureEncoded.

        return $headerEncoded . '.' . $payloadEncoded . '.' . $signatureEncoded; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método decode: encapsula uma responsabilidade reutilizável do módulo no contexto de jwt. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function decode(string $token, string $secret): array // Declara função/método decode, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Um JWT tem exatamente três partes separadas por ponto: cabeçalho, dados e assinatura.
        $parts = explode('.', $token); // Atribui um valor à variável PHP $parts.

        if (count($parts) !== 3) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Token inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        [ // Continua expressão ou bloco pertencente a função decode.
            $headerEncoded, // Continua expressão ou bloco pertencente a função decode.
            $payloadEncoded, // Continua expressão ou bloco pertencente a função decode.
            $signatureEncoded // Continua expressão ou bloco pertencente a função decode.
        ] = $parts; // Continua expressão ou bloco pertencente a função decode.

        if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $headerEncoded === '' || // Atribui um valor à variável PHP $headerEncoded.
            $payloadEncoded === '' || // Atribui um valor à variável PHP $payloadEncoded.
            $signatureEncoded === '' // Atribui um valor à variável PHP $signatureEncoded.
        ) { // Continua expressão ou bloco pertencente a função decode.
            throw new RuntimeException('Token JWT inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // Recalcula a assinatura esperada com o segredo do servidor antes de confiar nos claims.
        $signature = self::base64UrlDecode($signatureEncoded); // Atribui um valor à variável PHP $signature.

        $expectedSignature = hash_hmac( // Atribui um valor à variável PHP $expectedSignature.
            'sha256', // Declara ou continua um valor literal usado pela instrução em andamento.
            $headerEncoded . '.' . $payloadEncoded, // Continua expressão ou bloco pertencente a função decode.
            $secret, // Continua expressão ou bloco pertencente a função decode.
            true // Continua expressão ou bloco pertencente a função decode.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // Só interpreta os dados depois de confirmar a assinatura com comparação segura.
        // Detalhe DevIN: Compara hashes ou segredos sem diferenças de tempo evitáveis.
        if (!hash_equals($expectedSignature, $signature)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Assinatura do token inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $headerJson = self::base64UrlDecode($headerEncoded); // Atribui um valor à variável PHP $headerJson.
        $payloadJson = self::base64UrlDecode($payloadEncoded); // Atribui um valor à variável PHP $payloadJson.

        $header = json_decode($headerJson, true); // Converte dados entre estrutura interna e representação JSON.
        $payload = json_decode($payloadJson, true); // Converte dados entre estrutura interna e representação JSON.

        if (!is_array($header)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Header do token inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (!is_array($payload)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Payload do token inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            !isset($header['alg']) || // Continua expressão ou bloco pertencente a função decode.
            $header['alg'] !== 'HS256' // Continua expressão ou bloco pertencente a função decode.
        ) { // Continua expressão ou bloco pertencente a função decode.
            throw new RuntimeException('Algoritmo do token inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            !isset($header['typ']) || // Continua expressão ou bloco pertencente a função decode.
            $header['typ'] !== 'JWT' // Continua expressão ou bloco pertencente a função decode.
        ) { // Continua expressão ou bloco pertencente a função decode.
            throw new RuntimeException('Tipo do token inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // Confere emissor, campos obrigatórios e datas para rejeitar token alterado ou expirado.
        // Detalhe DevIN: Compara hashes ou segredos sem diferenças de tempo evitáveis.
        if (!isset($payload['iss']) || !hash_equals(JWT_ISSUER, (string) $payload['iss'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Emissor do token inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (!isset($payload['iat'], $payload['exp'], $payload['sub'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Claims obrigatórias ausentes no token.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $now = time(); // Atribui um valor à variável PHP $now.
        if ((int) $payload['iat'] > $now + 30) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Token com data inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($now >= (int) $payload['exp']) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Token expirado.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        return $payload; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método base64UrlEncode: encapsula uma responsabilidade reutilizável do módulo no contexto de jwt. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function base64UrlEncode(string $data): string // Declara função/método base64UrlEncode, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // JWT troca caracteres do Base64 padrão e remove padding para ser seguro em URLs e cabeçalhos.
        return rtrim( // Retorna ou produz resultado da função, conforme a expressão informada.
            strtr(base64_encode($data), '+/', '-_'), // Continua expressão ou bloco pertencente a função base64UrlEncode.
            '=' // Declara ou continua um valor literal usado pela instrução em andamento.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método base64UrlDecode: encapsula uma responsabilidade reutilizável do módulo no contexto de jwt. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function base64UrlDecode(string $data): string // Declara função/método base64UrlDecode, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Restaura o alfabeto e o padding exigido pelo decodificador estrito do PHP.
        $data = strtr($data, '-_', '+/'); // Atribui um valor à variável PHP $data.

        $remainder = strlen($data) % 4; // Atribui um valor à variável PHP $remainder.

        if ($remainder > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $data .= str_repeat('=', 4 - $remainder); // Continua expressão ou bloco pertencente a função base64UrlDecode.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $decoded = base64_decode($data, true); // Atribui um valor à variável PHP $decoded.

        if ($decoded === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Base64 inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        return $decoded; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
