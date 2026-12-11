<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — tests/jarvis_openrouter_router.php
 * Finalidade: jarvis openrouter router.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


// Teste offline: NUNCA usa credenciais reais ou faz requisições de rede.
require_once dirname(__DIR__) . '/php/controllers/Jarvis/ModelProvider.php'; // Inclui dependência PHP necessária à execução do módulo.

// Detalhe DevIN: Método assertRouter: encapsula uma responsabilidade reutilizável do módulo no contexto de jarvis openrouter router. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function assertRouter(bool $condition, string $message): void // Declara função/método assertRouter, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!$condition) throw new RuntimeException('Roteador OpenRouter: ' . $message); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$primaryKey = 'DUMMY_PRIMARY_NOT_A_REAL_KEY'; // Atribui um valor à variável PHP $primaryKey.
$backupKey = 'DUMMY_BACKUP_NOT_A_REAL_KEY'; // Atribui um valor à variável PHP $backupKey.
$_ENV['DEVIN_JARVIS_MODE'] = 'remote'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_PREFER_ULTRA'] = '0'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_PROVIDER'] = 'openrouter'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_MODEL'] = 'z-ai/glm-5.3-flash:free'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_API_KEY'] = $primaryKey; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_BACKUP_API_KEY'] = $backupKey; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_FALLBACK_MODEL'] = 'sk-or-v1-invalid-field-not-a-real-secret'; // Atribui propriedade, resultado ou associação de chave e valor.
unset($_ENV['DEVIN_JARVIS_FALLBACK_MODELS']); // Continua expressão ou bloco pertencente a função assertRouter.
$messages = [['role'=>'user', 'content'=>'Oi']]; // Atribui um valor à variável PHP $messages.

$calls = []; // Atribui um valor à variável PHP $calls.
$transport = static function (string $url, string $key, array $body) use (&$calls, $primaryKey, $backupKey): array { // Define função anônima usada como operação ou callback.
    $calls[] = ['key' => $key, 'models' => $body['models'] ?? [], 'url' => $url]; // Atribui propriedade, resultado ou associação de chave e valor.
    assertRouter($url === 'https://openrouter.ai/api/v1/chat/completions', 'somente endpoint fixo'); // Continua expressão ou bloco pertencente a função anônima.
    assertRouter($body['model'] === 'z-ai/glm-5.3-flash:free', 'principal mantido'); // Continua expressão ou bloco pertencente a função anônima.
    assertRouter(count($body['models']) === 3, 'até 2 reservas ativadas por padrão'); // Continua expressão ou bloco pertencente a função anônima.
    assertRouter(!str_contains(json_encode($body), 'sk-or-v1-invalid-field'), 'segredo não vira modelo'); // Converte dados entre estrutura interna e representação JSON.
    if ($key === $primaryKey) return ['status'=>401,'body'=>'{}']; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if ($key === $backupKey) return ['status'=>200,'body'=>json_encode([ // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        'model'=>'google/gemma-4-31b-it:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'choices'=>[['message'=>['content'=>'Resposta de teste']]], // Declara ou continua um valor literal usado pela instrução em andamento.
    ])]; // Finaliza expressão, lista, função ou bloco sintático.
    throw new RuntimeException('Chave desconhecida.'); // Interrompe o fluxo atual levantando exceção ou erro.
}; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$result = ModelProvider::chatWithMeta($messages, $transport); // Atribui um valor à variável PHP $result.
assertRouter(count($calls) === 2, 'uma chamada por chave, sem 11 chamadas por modelo'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter($result['key_used'] === 'backup', 'chave reserva indicada'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter($result['fallback_used'] === true, 'modelo reserva detectado'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter($result['model'] === 'google/gemma-4-31b-it:free', 'retornar modelo real'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter($result['reply'] === 'Resposta de teste', 'resposta preservada'); // Continua expressão ou bloco pertencente a função anônima.

$calls = 0; // Atribui um valor à variável PHP $calls.
$result = ModelProvider::chatWithMeta($messages, static function ($url, $key, $body) use (&$calls): array { // Define função anônima usada como operação ou callback.
    $calls++; // Continua expressão ou bloco pertencente a função anônima.
    return ['status'=>200,'body'=>'{"model":"z-ai/glm-5.3-flash:free","choices":[{"message":{"content":"OK"}}]}']; // Retorna ou produz resultado da função, conforme a expressão informada.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter($calls === 1 && $result['key_used'] === 'primary' // Continua expressão ou bloco pertencente a função anônima.
    && $result['fallback_used'] === false, 'chave principal usada normalmente'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

$calls = 0; // Atribui um valor à variável PHP $calls.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    ModelProvider::chatWithMeta($messages, static function ($url, $key, $body) use (&$calls): array { // Define função anônima usada como operação ou callback.
        $calls++; // Continua expressão ou bloco pertencente a função anônima.
        return ['status'=>400,'body'=>'{"error":"wrong model"}']; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    throw new RuntimeException('HTTP 400 deveria falhar.'); // Interrompe o fluxo atual levantando exceção ou erro.
} catch (JarvisModelException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    assertRouter($exception->reason === 'model' && $exception->httpStatus === 400, // Continua expressão ou bloco pertencente a função anônima.
        'classificação de erro do modelo'); // Declara ou continua um valor literal usado pela instrução em andamento.
    assertRouter($calls === 2, 'reconsulta somente uma vez pelo roteador gratuito, sem trocar a chave'); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$calls = 0; // Atribui um valor à variável PHP $calls.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    ModelProvider::chatWithMeta($messages, static function ($url, $key, $body) use (&$calls): array { // Define função anônima usada como operação ou callback.
        $calls++; // Continua expressão ou bloco pertencente a função anônima.
        return ['status'=>429,'body'=>'{"error":"rate limit"}']; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    throw new RuntimeException('HTTP 429 deveria falhar.'); // Interrompe o fluxo atual levantando exceção ou erro.
} catch (JarvisModelException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    assertRouter($exception->reason === 'rate_limit' && $exception->httpStatus === 429, // Continua expressão ou bloco pertencente a função anônima.
        'cota claramente identificada'); // Declara ou continua um valor literal usado pela instrução em andamento.
    assertRouter($calls === 2, 'faz apenas uma tentativa por chave'); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Um ID gratuito encerrado recebe 404; openrouter/free deve recuperar a conversa.
$_ENV['DEVIN_JARVIS_BACKUP_API_KEY'] = $backupKey; // Atribui propriedade, resultado ou associação de chave e valor.
$calls = []; // Atribui um valor à variável PHP $calls.
$result = ModelProvider::chatWithMeta($messages, // Atribui um valor à variável PHP $result.
    static function ($url, $key, $body) use (&$calls, $primaryKey): array { // Define função anônima usada como operação ou callback.
        $calls[] = $body; // Atribui propriedade, resultado ou associação de chave e valor.
        assertRouter($key === $primaryKey, 'fallback do modelo usa a mesma chave principal'); // Continua expressão ou bloco pertencente a função anônima.
        if (count($calls) === 1) return ['status'=>404, 'body'=>'{"error":"No endpoints found"}']; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        assertRouter($body['model'] === 'openrouter/free', 'roteador gratuito usado como recuperação'); // Continua expressão ou bloco pertencente a função anônima.
        assertRouter(!isset($body['models']), 'recuperação evita repetir a lista de modelos desativados'); // Continua expressão ou bloco pertencente a função anônima.
        return ['status'=>200,'body'=>'{"model":"openrouter/free","choices":[{"message":{"content":"Atendimento recuperado"}}]}']; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter(count($calls) === 2, 'no máximo uma recuperação 404 adicional'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter($result['reply'] === 'Atendimento recuperado' && $result['fallback_used'] === true, // Continua expressão ou bloco pertencente a função anônima.
    'retorna texto do modelo de reserva sem custo de modelo pago'); // Declara ou continua um valor literal usado pela instrução em andamento.

$_ENV['DEVIN_JARVIS_MODEL'] = 'openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
$calls = 0; // Atribui um valor à variável PHP $calls.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    ModelProvider::chatWithMeta($messages, static function ($url, $key, $body) use (&$calls): array { // Define função anônima usada como operação ou callback.
        $calls++; // Continua expressão ou bloco pertencente a função anônima.
        return ['status'=>404,'body'=>'{"error":"Free router unavailable"}']; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    throw new RuntimeException('Roteador gratuito deveria reportar erro.'); // Interrompe o fluxo atual levantando exceção ou erro.
} catch (JarvisModelException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    assertRouter($exception->reason === 'model' && $calls === 1, // Continua expressão ou bloco pertencente a função anônima.
        'não repete o próprio roteador gratuito.'); // Declara ou continua um valor literal usado pela instrução em andamento.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$_ENV['DEVIN_JARVIS_MODEL'] = 'z-ai/glm-5.3-flash:free'; // Atribui propriedade, resultado ou associação de chave e valor.

$_ENV['DEVIN_JARVIS_BACKUP_API_KEY'] = $primaryKey; // Atribui propriedade, resultado ou associação de chave e valor.
$calls = 0; // Atribui um valor à variável PHP $calls.
ModelProvider::chatWithMeta($messages, static function ($url, $key, $body) use (&$calls): array { // Define função anônima usada como operação ou callback.
    $calls++; // Continua expressão ou bloco pertencente a função anônima.
    return ['status'=>200,'body'=>'{"choices":[{"message":{"content":"Certo"}}]}']; // Retorna ou produz resultado da função, conforme a expressão informada.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter($calls === 1, 'não duplica chamada quando as duas chaves são iguais'); // Continua expressão ou bloco pertencente a função anônima.

$_ENV['DEVIN_JARVIS_FALLBACK_MODELS'] = 'google/gemma-4-31b-it:free,openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_BACKUP_API_KEY'] = $backupKey; // Atribui propriedade, resultado ou associação de chave e valor.
$calls = 0; // Atribui um valor à variável PHP $calls.
ModelProvider::chatWithMeta($messages, static function ($url, $key, $body) use (&$calls): array { // Define função anônima usada como operação ou callback.
    $calls++; // Continua expressão ou bloco pertencente a função anônima.
    assertRouter(count($body['models']) === 3, 'lista configurada manualmente tem prioridade'); // Continua expressão ou bloco pertencente a função anônima.
    return ['status'=>200,'body'=>'{"choices":[{"message":{"content":"Tudo certo"}}]}']; // Retorna ou produz resultado da função, conforme a expressão informada.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter($calls === 1, 'modelo configurado usa uma chamada'); // Continua expressão ou bloco pertencente a função anônima.

echo "JARVIS OpenRouter dual-key mock: OK\n"; // Produz saída ou conteúdo da resposta do programa.


// Offline tests for the local/hybrid boundary; dummy credentials only.
$_ENV['DEVIN_JARVIS_MODE'] = 'local'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_LOCAL_ENDPOINT'] = 'http://127.0.0.1:11434/v1/chat/completions'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_LOCAL_MODEL'] = 'qwen3:4b'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_LOCAL_API_KEY'] = ''; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_PREFER_ULTRA'] = '0'; // Atribui propriedade, resultado ou associação de chave e valor.
$calls = []; // Atribui um valor à variável PHP $calls.
$result = ModelProvider::chatWithMeta($messages, static function ($url,$key,$body) use (&$calls) { // Define função anônima usada como operação ou callback.
    $calls[] = [$url,$key,$body['model']]; // Atribui propriedade, resultado ou associação de chave e valor.
    return ['status'=>200,'body'=>'{"choices":[{"message":{"content":"Local OK"}}]}']; // Retorna ou produz resultado da função, conforme a expressão informada.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter($calls === [['http://127.0.0.1:11434/v1/chat/completions','','qwen3:4b']], 'local without remote credentials'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter($result['provider'] === 'local' && $result['reply'] === 'Local OK', 'local metadata'); // Continua expressão ou bloco pertencente a função anônima.
$calls = 0; // Atribui um valor à variável PHP $calls.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    ModelProvider::chatWithMeta($messages, static function ($url,$key,$body) use (&$calls) { // Define função anônima usada como operação ou callback.
        ++$calls; // Continua expressão ou bloco pertencente a função anônima.
        return ['status'=>503,'body'=>'{}']; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    throw new RuntimeException('Local mode should fail without fallback'); // Interrompe o fluxo atual levantando exceção ou erro.
} catch (JarvisModelException $e) { // Captura exceção ou erro para tratar a falha de execução.
    assertRouter($calls === 1 && $e->reason === 'provider', 'local-only cannot leak to remote'); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$_ENV['DEVIN_JARVIS_LOCAL_ENDPOINT'] = 'http://192.168.1.2:11434/v1/chat/completions'; // Atribui propriedade, resultado ou associação de chave e valor.
assertRouter(!ModelProvider::configured(), 'unencrypted network server rejected'); // Continua expressão ou bloco pertencente a função anônima.
$_ENV['DEVIN_JARVIS_LOCAL_ENDPOINT'] = 'https://llm.example.test/v1/chat/completions'; // Atribui propriedade, resultado ou associação de chave e valor.
assertRouter(!ModelProvider::configured(), 'remote local server needs its own token'); // Continua expressão ou bloco pertencente a função anônima.
$_ENV['DEVIN_JARVIS_LOCAL_API_KEY'] = 'DUMMY_LOCAL_TOKEN'; // Atribui propriedade, resultado ou associação de chave e valor.
assertRouter(ModelProvider::configured(), 'authenticated TLS accepted'); // Continua expressão ou bloco pertencente a função anônima.
$_ENV['DEVIN_JARVIS_MODE'] = 'hybrid'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_MODEL'] = 'openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
unset($_ENV['DEVIN_JARVIS_PREFER_ULTRA'], $_SERVER['DEVIN_JARVIS_PREFER_ULTRA']); // Continua expressão ou bloco pertencente a função anônima.
putenv('DEVIN_JARVIS_PREFER_ULTRA'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter(ModelProvider::remoteModel() === 'nvidia/nemotron-3-ultra-550b-a55b:free', 'existing free router automatically prefers Ultra'); // Continua expressão ou bloco pertencente a função anônima.
$calls = []; // Atribui um valor à variável PHP $calls.
$result = ModelProvider::chatWithMeta($messages, static function ($url,$key,$body) use (&$calls) { // Define função anônima usada como operação ou callback.
    $calls[] = [$url,$key,$body['model']]; // Atribui propriedade, resultado ou associação de chave e valor.
    return count($calls) === 1 // Retorna ou produz resultado da função, conforme a expressão informada.
        ? ['status'=>503,'body'=>'{}'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        : ['status'=>200,'body'=>'{"choices":[{"message":{"content":"Ultra OK"}}]}']; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter(count($calls) === 2 && $calls[0][1] === 'DUMMY_LOCAL_TOKEN' // Continua expressão ou bloco pertencente a função anônima.
    && $calls[1][1] === $primaryKey && $calls[1][2] === 'nvidia/nemotron-3-ultra-550b-a55b:free', // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    'hybrid credentials isolated and Ultra preferred'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertRouter($result['provider'] === 'openrouter' && $result['fallback_used'], 'fallback metadata'); // Continua expressão ou bloco pertencente a função anônima.
$calls = 0; // Atribui um valor à variável PHP $calls.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    ModelProvider::chatWithMeta($messages, static function ($url,$key,$body) use (&$calls) { // Define função anônima usada como operação ou callback.
        ++$calls; // Continua expressão ou bloco pertencente a função anônima.
        return ['status'=>401,'body'=>'{}']; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    throw new RuntimeException('Local authorization error must not trigger remote'); // Interrompe o fluxo atual levantando exceção ou erro.
} catch (JarvisModelException $e) { // Captura exceção ou erro para tratar a falha de execução.
    assertRouter($calls === 1 && $e->reason === 'auth', 'authorization failure stays local'); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$_ENV['DEVIN_JARVIS_MODEL'] = 'openai/gpt-6'; // Atribui propriedade, resultado ou associação de chave e valor.
assertRouter(!ModelProvider::configured(), 'paid hybrid model rejected'); // Continua expressão ou bloco pertencente a função anônima.
$_ENV['DEVIN_JARVIS_MODE'] = 'unknown'; // Atribui propriedade, resultado ou associação de chave e valor.
assertRouter(!ModelProvider::configured(), 'unknown mode fails closed'); // Continua expressão ou bloco pertencente a função anônima.
// Ultra must be requested alone; alternatives are allowed only after a failure.
$_ENV['DEVIN_JARVIS_MODE'] = 'remote'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_MODEL'] = 'openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_PREFER_ULTRA'] = '1'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_FALLBACK_MODELS'] = 'google/gemma-4-31b-it:free,openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
$ultra = 'nvidia/nemotron-3-ultra-550b-a55b:free'; // Atribui um valor à variável PHP $ultra.
$calls = []; // Atribui um valor à variável PHP $calls.
$result = ModelProvider::chatWithMeta($messages, static function ($url,$key,$body) use (&$calls,$ultra) { // Define função anônima usada como operação ou callback.
    $calls[] = $body; // Atribui propriedade, resultado ou associação de chave e valor.
    return ['status'=>200,'body'=>json_encode(['model'=>$ultra,'choices'=>[['message'=>['content'=>'OK']]]])]; // Retorna ou produz resultado da função, conforme a expressão informada.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter(count($calls) === 1 && $calls[0]['model'] === $ultra && !isset($calls[0]['models']), // Continua expressão ou bloco pertencente a função anônima.
    'Ultra receives an exclusive first request'); // Declara ou continua um valor literal usado pela instrução em andamento.
assertRouter($result['model'] === $ultra && !$result['fallback_used'], 'direct Ultra success'); // Continua expressão ou bloco pertencente a função anônima.
foreach ([404,503,200] as $failure) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $calls = []; // Atribui um valor à variável PHP $calls.
    $result = ModelProvider::chatWithMeta($messages, static function ($url,$key,$body) use (&$calls,$failure) { // Define função anônima usada como operação ou callback.
        $calls[] = $body; // Atribui propriedade, resultado ou associação de chave e valor.
        if (count($calls) === 1) return ['status'=>$failure,'body'=>'{}']; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return ['status'=>200,'body'=>'{"model":"google/gemma-4-31b-it:free","choices":[{"message":{"content":"OK"}}]}']; // Retorna ou produz resultado da função, conforme a expressão informada.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    assertRouter(count($calls) === 2 && !isset($calls[0]['models']) && $calls[0]['model'] === $ultra, // Continua expressão ou bloco pertencente a função anônima.
        'fallback occurs only after direct Ultra failure'); // Declara ou continua um valor literal usado pela instrução em andamento.
    assertRouter($calls[1]['model'] === 'google/gemma-4-31b-it:free' && !in_array($ultra,$calls[1]['models'] ?? [],true), // Continua expressão ou bloco pertencente a função anônima.
        'fallback excludes failed primary and respects configured alternatives'); // Declara ou continua um valor literal usado pela instrução em andamento.
    assertRouter($result['fallback_used'] && $result['model'] === 'google/gemma-4-31b-it:free', // Continua expressão ou bloco pertencente a função anônima.
        'fallback metadata reflects actual response'); // Declara ou continua um valor literal usado pela instrução em andamento.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
echo "JARVIS hybrid routing mock: OK\n"; // Produz saída ou conteúdo da resposta do programa.


// All named alternatives may disappear at once. The free router gets one final chance.
$_ENV['DEVIN_JARVIS_FALLBACK_MODELS'] = 'google/gemma-4-31b-it:free'; // Atribui propriedade, resultado ou associação de chave e valor.
$calls = []; // Atribui um valor à variável PHP $calls.
$result = ModelProvider::chatWithMeta($messages, static function ($url,$key,$body) use (&$calls) { // Define função anônima usada como operação ou callback.
    $calls[] = $body['model']; // Atribui propriedade, resultado ou associação de chave e valor.
    return count($calls)<3 ? ['status'=>404,'body'=>'{}'] : // Retorna ou produz resultado da função, conforme a expressão informada.
        ['status'=>200,'body'=>'{"model":"openrouter/free","choices":[{"message":{"content":"OK"}}]}']; // Continua expressão ou bloco pertencente a função anônima.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertRouter($calls === [$ultra,'google/gemma-4-31b-it:free','openrouter/free'], 'one final free router recovery'); // Continua expressão ou bloco pertencente a função anônima.
assertRouter($result['fallback_used'], 'final recovery marked'); // Continua expressão ou bloco pertencente a função anônima.
echo "JARVIS last free recovery: OK\n"; // Produz saída ou conteúdo da resposta do programa.
