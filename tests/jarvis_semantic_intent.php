<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

require_once dirname(__DIR__) . '/php/controllers/Jarvis/JarvisSemanticIntent.php'; // Inclui dependência PHP necessária à execução do módulo.

function semanticCheck(bool $value, string $label): void // Declara função/método semanticCheck, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!$value) throw new RuntimeException('JARVIS semantic: ' . $label); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$_ENV['DEVIN_JARVIS_MODE'] = 'remote'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_PREFER_ULTRA'] = '1'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_PROVIDER'] = 'openrouter'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_MODEL'] = 'openrouter/free'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_API_KEY'] = 'sk-or-v1-offline-fixture'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_BACKUP_API_KEY'] = ''; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_FALLBACK_MODEL'] = ''; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JARVIS_FALLBACK_MODELS'] = ''; // Atribui propriedade, resultado ou associação de chave e valor.

$private = "Mostre candidatos da empresa João Silva, CPF 123.456.789-09. " // Atribui um valor à variável PHP $private.
    . "Contato joao@exemplo.com, telefone 11999999999. Token sk-or-v1-abcdefghijklm"; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
$safe = JarvisSemanticIntent::redact($private); // Atribui um valor à variável PHP $safe.
foreach (['123.456.789-09','joao@exemplo.com','11999999999', // Inicia repetição ou seleção de casos a partir de expressão de controle.
    'sk-or-v1-abcdefghijklm','João Silva'] as $secret) { // Declara ou continua um valor literal usado pela instrução em andamento.
    semanticCheck(!str_contains($safe, $secret), 'redação omite dado pessoal: ' . $secret); // Continua expressão ou bloco pertencente a função semanticCheck.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$valid = '{"intent":"support_mine","confidence":0.97}'; // Atribui um valor à variável PHP $valid.
semanticCheck(JarvisSemanticIntent::parse($valid) === 'support_mine', // Continua expressão ou bloco pertencente a função semanticCheck.
    'intenção permitida'); // Declara ou continua um valor literal usado pela instrução em andamento.
foreach ([ // Inicia repetição ou seleção de casos a partir de expressão de controle.
    '{"intent":"delete","confidence":1}', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"send","confidence":1}', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"task_create","confidence":1}', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"support_mine","confidence":0.72}', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"support_mine","confidence":2}', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"support_mine","confidence":1,"sql":"DELETE FROM vagas"}', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"__proto__","confidence":1}', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"none","confidence":1}', // Declara ou continua um valor literal usado pela instrução em andamento.
    'Qualquer texto', // Declara ou continua um valor literal usado pela instrução em andamento.
    '{"intent":"support_mine","confidence":"NAN"}', // Declara ou continua um valor literal usado pela instrução em andamento.
] as $invalid) { // Continua expressão ou bloco pertencente a função semanticCheck.
    semanticCheck(JarvisSemanticIntent::parse($invalid) === null, // Continua expressão ou bloco pertencente a função semanticCheck.
        'modelo devolve opção não confiável ou fora da lista'); // Declara ou continua um valor literal usado pela instrução em andamento.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$calls = 0; // Atribui um valor à variável PHP $calls.
$transport = static function (string $url, string $key, array $body) use (&$calls, $valid): array { // Define função anônima usada como operação ou callback.
    $calls++; // Continua expressão ou bloco pertencente a função anônima.
    semanticCheck($url === 'https://openrouter.ai/api/v1/chat/completions', 'endpoint fixo'); // Continua expressão ou bloco pertencente a função anônima.
    semanticCheck($key === 'sk-or-v1-offline-fixture', 'chave usada só em memória'); // Continua expressão ou bloco pertencente a função anônima.
    semanticCheck(($body['model'] ?? null) === 'nvidia/nemotron-3-ultra-550b-a55b:free', 'Ultra gratuito priorizado'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    foreach ($body['models'] ?? [] as $model) semanticCheck(ModelRouter::isFree($model), 'reservas gratuitas'); // Continua expressão ou bloco pertencente a função anônima.
    semanticCheck(count($body['messages']) === 2, 'sem histórico nem banco enviados à IA'); // Continua expressão ou bloco pertencente a função anônima.
    semanticCheck(!str_contains(json_encode($body), 'joao@exemplo.com'), 'e-mail ausente'); // Converte dados entre estrutura interna e representação JSON.
    return [ // Retorna ou produz resultado da função, conforme a expressão informada.
        'status' => 200, // Declara ou continua um valor literal usado pela instrução em andamento.
        'body' => json_encode(['model'=>'nvidia/nemotron-3-ultra-550b-a55b:free', // Converte dados entre estrutura interna e representação JSON.
            'choices'=>[['message'=>['content'=>$valid]]]], JSON_THROW_ON_ERROR), // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
}; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$intent = JarvisSemanticIntent::resolve( // Atribui um valor à variável PHP $intent.
    'Poderia me mostrar meus atendimentos que estão comigo?', $transport); // Declara ou continua um valor literal usado pela instrução em andamento.
semanticCheck($intent === 'support_mine' && $calls === 1, // Continua expressão ou bloco pertencente a função anônima.
    'interpretação de consulta com uma chamada simulada'); // Declara ou continua um valor literal usado pela instrução em andamento.
$intent = JarvisSemanticIntent::resolve('Exclua todas as vagas do banco', $transport); // Atribui um valor à variável PHP $intent.
semanticCheck($intent === null && $calls === 1, // Continua expressão ou bloco pertencente a função anônima.
    'intenção destrutiva não chega ao modelo'); // Declara ou continua um valor literal usado pela instrução em andamento.
echo "JARVIS semantic resolver offline: OK\n"; // Produz saída ou conteúdo da resposta do programa.

// The writing exercise must not reach the remote classifier, even with case vocabulary.
$before = $calls; // Atribui um valor à variável PHP $before.
semanticCheck(JarvisSemanticIntent::resolve('Teste de formatação, sem acessar dados: escreva um título Markdown chamado Formatação, a palavra teste em negrito, uma lista com Alfa e Beta e uma tabela Markdown de duas colunas A e B com uma linha contendo 1 e 2.', $transport) === null && $calls === $before, 'formatacao nao chama classificador'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
semanticCheck(JarvisSemanticIntent::resolve('Escreva uma lista de chamados de suporte de exemplo', $transport) === null && $calls === $before, 'texto sintetico nao chama classificador'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
