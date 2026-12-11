<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Jarvis/ModelProvider.php
 * Finalidade: conectar provedores de IA e tratar respostas.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/ModelRouter.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Erro classificado sem expor resposta bruta, prompt nem chaves da API.
 * O frontend recebe apenas categoria e HTTP status seguro para diagnóstico.
 */
final class JarvisModelException extends RuntimeException // Declara o tipo JarvisModelException e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Método __construct: encapsula uma responsabilidade reutilizável do módulo no contexto de conectar provedores de IA e tratar respostas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public function __construct( // Declara função/método __construct, com seus parâmetros e comportamento.
        public readonly string $reason, // Define membro, visibilidade ou método de uma classe.
        public readonly int $httpStatus = 0 // Define membro, visibilidade ou método de uma classe.
    ) { // Continua expressão ou bloco pertencente a função __construct.
        $labels = [ // Atribui um valor à variável PHP $labels.
            'auth' => 'A credencial do provedor de IA foi recusada.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'credits' => 'O provedor de IA está sem saldo ou orçamento autorizado.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'rate_limit' => 'Limite de uso do provedor de IA atingido.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'network' => 'O servidor não conseguiu se conectar ao provedor de IA.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'provider' => 'O serviço de IA está temporariamente indisponível.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'model' => 'O modelo solicitado não está disponível.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'invalid_response' => 'O provedor retornou uma resposta inválida ou vazia.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'configuration' => 'Configuração de IA incompleta ou inválida.', // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        parent::__construct($labels[$reason] ?? 'A IA não conseguiu responder.'); // Continua expressão ou bloco pertencente a função __construct.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/** Endpoint fixo, modelo(s) em lista, credenciais exclusivamente no servidor. */
final class ModelProvider // Declara o tipo ModelProvider e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Método setting: encapsula uma responsabilidade reutilizável do módulo no contexto de conectar provedores de IA e tratar respostas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function setting(string $name): string // Declara função/método setting, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $value = $_ENV[$name] ?? $_SERVER[$name] ?? getenv($name); // Atribui um valor à variável PHP $value.
        return $value === false ? '' : trim((string) $value); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método configured: encapsula uma responsabilidade reutilizável do módulo no contexto de conectar provedores de IA e tratar respostas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function mode(): string // Declara função/método mode, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $mode = strtolower(self::setting('DEVIN_JARVIS_MODE')); // Atribui um valor à variável PHP $mode.
        return $mode === '' ? 'remote' : $mode; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** The only accepted endpoint path is the OpenAI-compatible chat route. */
    private static function localConfig(): ?array // Declara função/método localConfig, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $url = self::setting('DEVIN_JARVIS_LOCAL_ENDPOINT'); // Atribui um valor à variável PHP $url.
        $model = self::setting('DEVIN_JARVIS_LOCAL_MODEL'); // Atribui um valor à variável PHP $model.
        $key = self::setting('DEVIN_JARVIS_LOCAL_API_KEY'); // Atribui um valor à variável PHP $key.
        $parts = parse_url($url); // Atribui um valor à variável PHP $parts.
        if (!is_array($parts) || !ModelRouter::validModel($model) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || isset($parts['fragment']) || ($parts['path'] ?? '') !== '/v1/chat/completions') { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            return null; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $host = strtolower($parts['host'] ?? ''); // Atribui um valor à variável PHP $host.
        $scheme = strtolower($parts['scheme'] ?? ''); // Atribui um valor à variável PHP $scheme.
        if (preg_match('/[\r\n]/', $key)) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $loopback = in_array($host, ['127.0.0.1', '[::1]'], true); // Atribui um valor à variável PHP $loopback.
        if ($scheme === 'http' && $loopback) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return ['endpoint'=>$url, 'model'=>$model, 'key'=>$key]; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Remote self-hosted servers must use TLS and their own bearer token.
        if ($scheme !== 'https' || $host === '' || $key === '') return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return ['endpoint'=>$url, 'model'=>$model, 'key'=>$key]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function localConfigured(): bool // Declara função/método localConfigured, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return self::localConfig() !== null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function remoteModel(): string // Declara função/método remoteModel, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $model = self::setting('DEVIN_JARVIS_MODEL'); // Atribui um valor à variável PHP $model.
        if (strtolower(self::setting('DEVIN_JARVIS_PROVIDER')) === 'openrouter' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            && $model === 'openrouter/free' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            && in_array(self::setting('DEVIN_JARVIS_PREFER_ULTRA'), ['', '1'], true)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            return 'nvidia/nemotron-3-ultra-550b-a55b:free'; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $model; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    private static function remoteConfigured(): bool // Declara função/método remoteConfigured, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $provider = strtolower(self::setting('DEVIN_JARVIS_PROVIDER')); // Atribui um valor à variável PHP $provider.
        return in_array($provider, ['groq', 'openrouter', 'openai'], true) // Retorna ou produz resultado da função, conforme a expressão informada.
            && self::remoteModel() !== '' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            && self::setting('DEVIN_JARVIS_API_KEY') !== ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function configured(): bool // Declara função/método configured, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return match (self::mode()) { // Retorna ou produz resultado da função, conforme a expressão informada.
            'local' => self::localConfigured(), // Declara ou continua um valor literal usado pela instrução em andamento.
            'hybrid' => self::localConfigured() && self::remoteConfigured() // Declara ou continua um valor literal usado pela instrução em andamento.
                && strtolower(self::setting('DEVIN_JARVIS_PROVIDER')) === 'openrouter' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                && ModelRouter::isFree(self::remoteModel()), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            'remote' => self::remoteConfigured(), // Declara ou continua um valor literal usado pela instrução em andamento.
            default => false, // Atribui propriedade, resultado ou associação de chave e valor.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** No remote key is ever sent to the local endpoint. */
    private static function chatLocal(array $messages, ?callable $transport): array // Declara função/método chatLocal, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $config = self::localConfig(); // Atribui um valor à variável PHP $config.
        if ($config === null || $messages === []) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new JarvisModelException('configuration'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $body = ['model'=>$config['model'], 'messages'=>$messages, // Atribui um valor à variável PHP $body.
            'temperature'=>0.3, 'max_tokens'=>1024, 'stream'=>false]; // Declara ou continua um valor literal usado pela instrução em andamento.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $result = $transport // Atribui um valor à variável PHP $result.
                ? $transport($config['endpoint'], $config['key'], $body) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : self::send($config['endpoint'], $config['key'], // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR), // Converte dados entre estrutura interna e representação JSON.
                    true); // Continua expressão ou bloco pertencente a função chatLocal.
        } catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
            throw new JarvisModelException('network'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $status = (int)($result['status'] ?? 0); // Atribui um valor à variável PHP $status.
        if ($status < 200 || $status >= 300) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new JarvisModelException(self::category($status), $status); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $data = json_decode((string)($result['body'] ?? ''), true, 20); // Converte dados entre estrutura interna e representação JSON.
        $answer = $data['choices'][0]['message']['content'] ?? null; // Atribui um valor à variável PHP $answer.
        if (!is_string($answer) || trim($answer) === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new JarvisModelException('invalid_response', $status); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['reply'=>mb_substr(trim($answer), 0, 12000, 'UTF-8'), // Retorna ou produz resultado da função, conforme a expressão informada.
            'model'=>$config['model'], 'provider'=>'local', 'fallback_used'=>false, // Declara ou continua um valor literal usado pela instrução em andamento.
            'key_used'=>'local']; // Declara ou continua um valor literal usado pela instrução em andamento.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** @return array{status:int,body:string} */
    // Detalhe DevIN: Método send: coordena entrega, limite de uso e tratamento de falhas no contexto de conectar provedores de IA e tratar respostas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function send(string $endpoint, string $key, string $json, bool $local = false): array // Declara função/método send, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!function_exists('curl_init')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new JarvisModelException('configuration'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $curl = curl_init($endpoint); // Atribui um valor à variável PHP $curl.
        if ($curl === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new JarvisModelException('network'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            curl_setopt_array($curl, [ // Continua expressão ou bloco pertencente a função send.
                CURLOPT_POST => true, // Atribui propriedade, resultado ou associação de chave e valor.
                CURLOPT_POSTFIELDS => $json, // Atribui propriedade, resultado ou associação de chave e valor.
                CURLOPT_HTTPHEADER => [ // Atribui propriedade, resultado ou associação de chave e valor.
                    ...($key === '' ? [] : ['Authorization: Bearer ' . $key]), // Declara ou continua um valor literal usado pela instrução em andamento.
                    'Content-Type: application/json', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'Accept: application/json', // Declara ou continua um valor literal usado pela instrução em andamento.
                ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                CURLOPT_RETURNTRANSFER => true, // Atribui propriedade, resultado ou associação de chave e valor.
                CURLOPT_CONNECTTIMEOUT => 5, // Atribui propriedade, resultado ou associação de chave e valor.
                CURLOPT_TIMEOUT => $local ? 20 : 25, // Atribui propriedade, resultado ou associação de chave e valor.
                CURLOPT_SSL_VERIFYPEER => true, // Atribui propriedade, resultado ou associação de chave e valor.
                CURLOPT_SSL_VERIFYHOST => 2, // Atribui propriedade, resultado ou associação de chave e valor.
                CURLOPT_FOLLOWLOCATION => false, // Atribui propriedade, resultado ou associação de chave e valor.
            ]); // Finaliza expressão, lista, função ou bloco sintático.
            if ($local) curl_setopt($curl, CURLOPT_PROXY, ''); // Local traffic never uses an environment proxy.
            $response = curl_exec($curl); // Atribui um valor à variável PHP $response.
            return [ // Retorna ou produz resultado da função, conforme a expressão informada.
                'status' => (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE), // Declara ou continua um valor literal usado pela instrução em andamento.
                'body' => is_string($response) ? $response : '', // Declara ou continua um valor literal usado pela instrução em andamento.
            ]; // Finaliza expressão, lista, função ou bloco sintático.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            curl_close($curl); // Continua expressão ou bloco pertencente a função send.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método category: encapsula uma responsabilidade reutilizável do módulo no contexto de conectar provedores de IA e tratar respostas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function category(int $status): string // Declara função/método category, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return match ($status) { // Retorna ou produz resultado da função, conforme a expressão informada.
            0, 408 => 'network', // Continua expressão ou bloco pertencente a função category.
            401, 403 => 'auth', // Continua expressão ou bloco pertencente a função category.
            402 => 'credits', // Continua expressão ou bloco pertencente a função category.
            429 => 'rate_limit', // Continua expressão ou bloco pertencente a função category.
            400, 404, 413, 422 => 'model', // Continua expressão ou bloco pertencente a função category.
            default => $status >= 500 ? 'provider' : 'provider', // Atribui propriedade, resultado ou associação de chave e valor.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * $transport serve exclusivamente à integração testada sem requisição real.
     * Em produção, o argumento não é passado.
     *
     * @param list<array{role:string,content:string}> $messages
     * @return array{reply:string,model:string,provider:string,fallback_used:bool,key_used:string}
     */
    // Detalhe DevIN: Método chatWithMeta: encapsula uma responsabilidade reutilizável do módulo no contexto de conectar provedores de IA e tratar respostas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function chatWithMeta(array $messages, ?callable $transport = null): array // Declara função/método chatWithMeta, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::configured()) throw new JarvisModelException('configuration'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $mode = self::mode(); // Atribui um valor à variável PHP $mode.
        if ($mode === 'local') return self::chatLocal($messages, $transport); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if ($mode === 'hybrid') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                return self::chatLocal($messages, $transport); // Retorna ou produz resultado da função, conforme a expressão informada.
            } catch (JarvisModelException $error) { // Captura exceção ou erro para tratar a falha de execução.
                // Hybrid mode is an explicit opt-in to external processing.
                // Do not send messages externally on local authorization/configuration errors.
                if (!in_array($error->reason, ['network','provider','rate_limit','invalid_response','model'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw $error; // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $result = self::chatRemote($messages, $transport); // Atribui um valor à variável PHP $result.
                $result['fallback_used'] = true; // Atribui propriedade, resultado ou associação de chave e valor.
                return $result; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return self::chatRemote($messages, $transport); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    private static function chatRemote(array $messages, ?callable $transport): array // Declara função/método chatRemote, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $endpoints = [ // Atribui um valor à variável PHP $endpoints.
            'groq' => 'https://api.groq.com/openai/v1/chat/completions', // Declara ou continua um valor literal usado pela instrução em andamento.
            'openrouter' => 'https://openrouter.ai/api/v1/chat/completions', // Declara ou continua um valor literal usado pela instrução em andamento.
            'openai' => 'https://api.openai.com/v1/chat/completions', // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        $provider = strtolower(self::setting('DEVIN_JARVIS_PROVIDER')); // Atribui um valor à variável PHP $provider.
        $endpoint = $endpoints[$provider] ?? null; // Atribui um valor à variável PHP $endpoint.
        $primaryKey = self::setting('DEVIN_JARVIS_API_KEY'); // Atribui um valor à variável PHP $primaryKey.
        $primary = self::remoteModel(); // Atribui um valor à variável PHP $primary.

        if (!$endpoint || $primaryKey === '' || $primary === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new JarvisModelException('configuration'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $models = ModelRouter::candidates( // Atribui um valor à variável PHP $models.
                $provider, // Continua expressão ou bloco pertencente a função chatWithMeta.
                $primary, // Continua expressão ou bloco pertencente a função chatWithMeta.
                self::setting('DEVIN_JARVIS_FALLBACK_MODEL'), // Continua expressão ou bloco pertencente a função chatWithMeta.
                self::setting('DEVIN_JARVIS_FALLBACK_MODELS') // Continua expressão ou bloco pertencente a função chatWithMeta.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (InvalidArgumentException $exception) { // Captura exceção ou erro para tratar a falha de execução.
            throw new JarvisModelException('configuration'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!is_array($messages) || $messages === []) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new JarvisModelException('configuration'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $body = [ // Atribui um valor à variável PHP $body.
            'model' => $models[0], // Declara ou continua um valor literal usado pela instrução em andamento.
            'messages' => $messages, // Declara ou continua um valor literal usado pela instrução em andamento.
            'temperature' => 0.3, // Declara ou continua um valor literal usado pela instrução em andamento.
            'max_tokens' => 1024, // Declara ou continua um valor literal usado pela instrução em andamento.
            'stream' => false, // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        $strictUltra = $provider === 'openrouter' && $models[0] === 'nvidia/nemotron-3-ultra-550b-a55b:free'; // Atribui um valor à variável PHP $strictUltra.
        if ($provider === 'openrouter' && count($models) > 1 && !$strictUltra) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Fallback nativo: 1 solicitação percorre até 3 modelos, sem
            // executar chamadas por modelo nem incorrer em custo de modelo pago.
            $body['models'] = $models; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $json = json_encode( // Converte dados entre estrutura interna e representação JSON.
            $body, // Continua expressão ou bloco pertencente a função chatWithMeta.
            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR // Continua expressão ou bloco pertencente a função chatWithMeta.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $keys = [['label' => 'primary', 'key' => $primaryKey]]; // Atribui um valor à variável PHP $keys.
        $backup = $provider === 'openrouter' // Atribui um valor à variável PHP $backup.
            ? self::setting('DEVIN_JARVIS_BACKUP_API_KEY') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        // Detalhe DevIN: Compara hashes ou segredos sem diferenças de tempo evitáveis.
        if ($backup !== '' && !hash_equals($primaryKey, $backup)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $keys[] = ['label' => 'backup', 'key' => $backup]; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $lastStatus = 0; // Atribui um valor à variável PHP $lastStatus.
        $lastReason = 'provider'; // Atribui um valor à variável PHP $lastReason.
        // Os modelos gratuitos podem desaparecer. Uma única recuperação usa o
        // roteador gratuito oficial da OpenRouter, sem ativar modelos pagos.
        $attempts = [$body]; // Atribui um valor à variável PHP $attempts.
        if ($provider === 'openrouter' && $models[0] !== 'openrouter/free') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $recovery = $body; // Atribui um valor à variável PHP $recovery.
            $recovery['model'] = 'openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
            if ($strictUltra) $recovery['model'] = $models[1] ?? 'openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
            unset($recovery['models']); // Continua expressão ou bloco pertencente a função chatRemote.
            // Only after a direct Ultra failure can the provider choose a free alternative.
            if ($strictUltra && count($models) > 2) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $recovery['models'] = array_slice($models, 1); // Atribui propriedade, resultado ou associação de chave e valor.
            } // Continua expressão ou bloco pertencente a função chatWithMeta.
            $attempts[] = $recovery; // Atribui propriedade, resultado ou associação de chave e valor.
            // Last resort when all explicitly configured free models disappear.
            if ($strictUltra && !in_array('openrouter/free', $models, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $lastFree = $body; // Atribui um valor à variável PHP $lastFree.
                $lastFree['model'] = 'openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
                unset($lastFree['models']); // Continua expressão ou bloco pertencente a função chatRemote.
                $attempts[] = $lastFree; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        foreach ($keys as $index => $credential) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            foreach ($attempts as $routeIndex => $attemptBody) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                // Não repetir chamadas em erros de conta, cota ou rede.
                if ($routeIndex > 0 && $lastReason !== 'model' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    && !($strictUltra && in_array($lastReason, ['invalid_response','provider','network'], true))) break; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                if ($routeIndex > 1 && !in_array($lastReason, ['model','invalid_response'], true)) break; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                try { // Inicia bloco de operação com tratamento de possíveis falhas.
                    $attemptJson = json_encode($attemptBody, // Converte dados entre estrutura interna e representação JSON.
                        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR); // Continua expressão ou bloco pertencente a função chatWithMeta.
                    $result = $transport // Atribui um valor à variável PHP $result.
                        ? $transport($endpoint, $credential['key'], $attemptBody) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : self::send($endpoint, $credential['key'], $attemptJson); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    $status = (int) ($result['status'] ?? 0); // Atribui um valor à variável PHP $status.
                    $response = (string) ($result['body'] ?? ''); // Atribui um valor à variável PHP $response.
                } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
                    $status = 0; // Atribui um valor à variável PHP $status.
                    $response = ''; // Atribui um valor à variável PHP $response.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if ($status >= 200 && $status < 300) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    try { // Inicia bloco de operação com tratamento de possíveis falhas.
                        $data = json_decode($response, true, 20, JSON_THROW_ON_ERROR); // Converte dados entre estrutura interna e representação JSON.
                    } catch (JsonException $exception) { // Captura exceção ou erro para tratar a falha de execução.
                        $data = null; // Atribui um valor à variável PHP $data.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $answer = is_array($data) // Atribui um valor à variável PHP $answer.
                        ? ($data['choices'][0]['message']['content'] ?? null) : null; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    if (is_string($answer) && trim($answer) !== '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $reportedModel = $data['model'] ?? $attemptBody['model']; // Atribui um valor à variável PHP $reportedModel.
                        $reportedModel = is_string($reportedModel) // Atribui um valor à variável PHP $reportedModel.
                            && ModelRouter::validModel($reportedModel) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            ? $reportedModel : $attemptBody['model']; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        return [ // Retorna ou produz resultado da função, conforme a expressão informada.
                            'reply' => mb_substr(trim($answer), 0, 12000, 'UTF-8'), // Declara ou continua um valor literal usado pela instrução em andamento.
                            'model' => $reportedModel, // Declara ou continua um valor literal usado pela instrução em andamento.
                            'provider' => $provider, // Declara ou continua um valor literal usado pela instrução em andamento.
                            'fallback_used' => $routeIndex > 0 || $reportedModel !== $models[0], // Declara ou continua um valor literal usado pela instrução em andamento.
                            'key_used' => $credential['label'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        ]; // Finaliza expressão, lista, função ou bloco sintático.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $lastStatus = $status; // Atribui um valor à variável PHP $lastStatus.
                    $lastReason = 'invalid_response'; // Atribui um valor à variável PHP $lastReason.
                    error_log('JARVIS provider=' . $provider . ' reason=invalid_response' // Continua expressão ou bloco pertencente a função chatWithMeta.
                        . ' credential=' . $credential['label']); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                } else { // Define ramo alternativo para condição anterior.
                    $lastStatus = $status; // Atribui um valor à variável PHP $lastStatus.
                    $lastReason = self::category($status); // Atribui um valor à variável PHP $lastReason.
                    error_log('JARVIS provider=' . $provider . ' status=' . $status // Continua expressão ou bloco pertencente a função chatWithMeta.
                        . ' reason=' . $lastReason . ' credential=' . $credential['label'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        . ' recovery=' . ($routeIndex > 0 ? 'free' : 'no')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!isset($keys[$index + 1])) break; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if ($lastReason !== 'invalid_response' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                && !ModelRouter::shouldTrySecondKey($lastStatus)) break; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        throw new JarvisModelException($lastReason, $lastStatus); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
