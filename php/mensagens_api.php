<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/mensagens_api.php
 * Finalidade: operar mensagens do sistema.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ProfileLanguagePreference.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ChatStorage.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ProfileReports.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/MailerHelper.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/helpers.php'; // Inclui dependência PHP necessária à execução do módulo.

header('Content-Type: application/json; charset=utf-8'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
header('Cache-Control: no-store, private'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.

// Detalhe DevIN: Método responderMensagens: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function responderMensagens(array $dados, int $status = 200): void // Declara função/método responderMensagens, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    http_response_code($status); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); // Converte dados entre estrutura interna e representação JSON.
    exit; // Continua expressão ou bloco pertencente a função responderMensagens.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método validarTipoChat: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function validarTipoChat(string $tipo): bool // Declara função/método validarTipoChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return in_array($tipo, ['pessoa', 'empresa'], true); // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método chaveAtorChat: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function chaveAtorChat(array $ator): string // Declara função/método chaveAtorChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return $ator['tipo'] . ':' . $ator['id']; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método registrarConversaChat: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function registrarConversaChat(array $ator, string $tipo, int $id): void // Declara função/método registrarConversaChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $participantes = [chaveAtorChat($ator), $tipo . ':' . $id]; // Atribui um valor à variável PHP $participantes.
    sort($participantes, SORT_STRING); // Continua expressão ou bloco pertencente a função registrarConversaChat.
    $chaveAtor = chaveAtorChat($ator); // Atribui um valor à variável PHP $chaveAtor.

    acessarArmazenamentoMensagens(static function (array &$conversas) use ($participantes, $chaveAtor): void { // Define função anônima usada como operação ou callback.
        foreach ($conversas as &$conversa) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            if (($conversa['participantes'] ?? null) !== $participantes) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                continue; // Controla a continuação ou saída de laço/seleção.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $ocultadaPara = $conversa['ocultada_para'] ?? []; // Atribui um valor à variável PHP $ocultadaPara.
            $conversa['ocultada_para'] = array_values(array_filter( // Atribui propriedade, resultado ou associação de chave e valor.
                $ocultadaPara, // Continua expressão ou bloco pertencente a função anônima.
                static fn ($participante): bool => $participante !== $chaveAtor // Continua expressão ou bloco pertencente a função anônima.
            )); // Finaliza expressão, lista, função ou bloco sintático.
            unset($conversa); // Continua expressão ou bloco pertencente a função anônima.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        unset($conversa); // Continua expressão ou bloco pertencente a função anônima.

        $conversas[] = [ // Atribui propriedade, resultado ou associação de chave e valor.
            'participantes' => $participantes, // Declara ou continua um valor literal usado pela instrução em andamento.
            'ocultada_para' => [], // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
    }, 'conversas'); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método mensagemOcultaParaAtor: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function mensagemOcultaParaAtor(array $mensagem, array $ator): bool // Declara função/método mensagemOcultaParaAtor, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return in_array(chaveAtorChat($ator), $mensagem['ocultada_para'] ?? [], true); // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método traduzirMensagemMyMemory: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function traduzirMensagemMyMemory(string $texto, string $idioma): string // Declara função/método traduzirMensagemMyMemory, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!function_exists('curl_init')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        responderMensagens([ // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
            'sucesso' => false, // Declara ou continua um valor literal usado pela instrução em andamento.
            'mensagem' => 'A extensão cURL do PHP é necessária para traduzir mensagens.', // Declara ou continua um valor literal usado pela instrução em andamento.
        ], 503); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $idiomasMyMemory = ['pt-BR' => 'pt-BR', 'en' => 'en', 'es' => 'es']; // Atribui um valor à variável PHP $idiomasMyMemory.
    $idiomaAlvo = $idiomasMyMemory[$idioma] ?? null; // Atribui um valor à variável PHP $idiomaAlvo.
    if ($idiomaAlvo === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new RuntimeException('O idioma selecionado para tradução é inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $restante = $texto; // Atribui um valor à variável PHP $restante.
    $trechos = []; // Atribui um valor à variável PHP $trechos.
    while (strlen($restante) > 450) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        $trecho = mb_strcut($restante, 0, 450, 'UTF-8'); // Atribui um valor à variável PHP $trecho.
        $ultimoEspaco = mb_strrpos($trecho, ' '); // Atribui um valor à variável PHP $ultimoEspaco.
        $tamanhoTrecho = $ultimoEspaco !== false && $ultimoEspaco > 0 // Atribui um valor à variável PHP $tamanhoTrecho.
            ? $ultimoEspaco + 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : mb_strlen($trecho, 'UTF-8'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $trechos[] = mb_substr($restante, 0, $tamanhoTrecho, 'UTF-8'); // Atribui propriedade, resultado ou associação de chave e valor.
        $restante = mb_substr($restante, $tamanhoTrecho, null, 'UTF-8'); // Atribui um valor à variável PHP $restante.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ($restante !== '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $trechos[] = $restante; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $traducao = ''; // Atribui um valor à variável PHP $traducao.
    foreach ($trechos as $trecho) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        $url = 'https://api.mymemory.translated.net/get?' . http_build_query([ // Atribui um valor à variável PHP $url.
            'q' => $trecho, // Declara ou continua um valor literal usado pela instrução em andamento.
            'langpair' => 'autodetect|' . $idiomaAlvo, // Declara ou continua um valor literal usado pela instrução em andamento.
        ]); // Finaliza expressão, lista, função ou bloco sintático.
        $curl = curl_init($url); // Atribui um valor à variável PHP $curl.
        if ($curl === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Não foi possível iniciar a conexão com o serviço de tradução.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        curl_setopt_array($curl, [ // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
            CURLOPT_RETURNTRANSFER => true, // Atribui propriedade, resultado ou associação de chave e valor.
            CURLOPT_CONNECTTIMEOUT => 5, // Atribui propriedade, resultado ou associação de chave e valor.
            CURLOPT_TIMEOUT => 12, // Atribui propriedade, resultado ou associação de chave e valor.
            CURLOPT_SSL_VERIFYPEER => true, // Atribui propriedade, resultado ou associação de chave e valor.
            CURLOPT_SSL_VERIFYHOST => 2, // Atribui propriedade, resultado ou associação de chave e valor.
        ]); // Finaliza expressão, lista, função ou bloco sintático.

        $resposta = curl_exec($curl); // Atribui um valor à variável PHP $resposta.
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE); // Atribui um valor à variável PHP $status.
        $erro = curl_error($curl); // Atribui um valor à variável PHP $erro.
        curl_close($curl); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.

        if (!is_string($resposta) || $status < 200 || $status >= 300) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            error_log('Falha no serviço MyMemory: HTTP ' . $status . ($erro !== '' ? ' (' . $erro . ')' : '')); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
            responderMensagens([ // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
                'sucesso' => false, // Declara ou continua um valor literal usado pela instrução em andamento.
                'mensagem' => 'Não foi possível traduzir agora. Tente novamente.', // Declara ou continua um valor literal usado pela instrução em andamento.
            ], 503); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $dados = json_decode($resposta, true, 512, JSON_THROW_ON_ERROR); // Converte dados entre estrutura interna e representação JSON.
        } catch (JsonException $exception) { // Captura exceção ou erro para tratar a falha de execução.
            error_log('Resposta inválida do serviço MyMemory.'); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
            throw new RuntimeException('O serviço de tradução retornou uma resposta inválida.', 0, $exception); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (!empty($dados['quotaFinished'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            responderMensagens([ // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
                'sucesso' => false, // Declara ou continua um valor literal usado pela instrução em andamento.
                'mensagem' => 'Limite gratuito diário de tradução atingido. Tente novamente amanhã.', // Declara ou continua um valor literal usado pela instrução em andamento.
            ], 429); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $statusTraducao = (int) ($dados['responseStatus'] ?? 0); // Atribui um valor à variável PHP $statusTraducao.
        $textoTraduzido = $dados['responseData']['translatedText'] ?? null; // Atribui um valor à variável PHP $textoTraduzido.
        if ($statusTraducao !== 200 || !is_string($textoTraduzido) || $textoTraduzido === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            error_log('MyMemory não retornou tradução válida: ' . (string) ($dados['responseDetails'] ?? '')); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
            responderMensagens([ // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
                'sucesso' => false, // Declara ou continua um valor literal usado pela instrução em andamento.
                'mensagem' => 'Não foi possível traduzir agora. Tente novamente.', // Declara ou continua um valor literal usado pela instrução em andamento.
            ], 503); // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $traducao .= $textoTraduzido; // Continua expressão ou bloco pertencente a função traduzirMensagemMyMemory.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return $traducao; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método resumirConversasChat: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function resumirConversasChat(array $mensagens, array $ator, array $conversas = []): array // Declara função/método resumirConversasChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $contatos = []; // Atribui um valor à variável PHP $contatos.

    foreach ($conversas as $conversa) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        $participantes = $conversa['participantes'] ?? []; // Atribui um valor à variável PHP $participantes.
        if (!is_array($participantes) || mensagemOcultaParaAtor($conversa, $ator)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            continue; // Controla a continuação ou saída de laço/seleção.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $atorChave = chaveAtorChat($ator); // Atribui um valor à variável PHP $atorChave.
        if (!in_array($atorChave, $participantes, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            continue; // Controla a continuação ou saída de laço/seleção.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $outroParticipante = array_values(array_filter( // Atribui um valor à variável PHP $outroParticipante.
            $participantes, // Continua expressão ou bloco pertencente a função resumirConversasChat.
            static fn ($participante): bool => is_string($participante) && $participante !== $atorChave // Continua expressão ou bloco pertencente a função resumirConversasChat.
        ))[0] ?? ''; // Continua expressão ou bloco pertencente a função resumirConversasChat.
        [$tipoContato, $idContato] = array_pad(explode(':', $outroParticipante, 2), 2, ''); // Continua expressão ou bloco pertencente a função resumirConversasChat.
        $idContatoNumerico = (int) $idContato; // Atribui um valor à variável PHP $idContatoNumerico.
        $contatoSistema = $tipoContato === 'sistema' && $idContatoNumerico === 0; // Atribui um valor à variável PHP $contatoSistema.
        $contatoUsuario = in_array($tipoContato, ['pessoa', 'empresa'], true) && $idContatoNumerico > 0; // Atribui um valor à variável PHP $contatoUsuario.
        if (!$contatoSistema && !$contatoUsuario) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            continue; // Controla a continuação ou saída de laço/seleção.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $chave = $tipoContato . ':' . $idContatoNumerico; // Atribui um valor à variável PHP $chave.
        $contatos[$chave] = ['ultima_mensagem_id' => 0, 'nao_lidas' => 0]; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    foreach ($mensagens as $mensagem) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        if (!isset($mensagem['remetente_tipo'], $mensagem['destinatario_tipo']) || mensagemOcultaParaAtor($mensagem, $ator)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            continue; // Controla a continuação ou saída de laço/seleção.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (!empty($mensagem['apagada_para_todos']) || trim((string) ($mensagem['mensagem'] ?? '')) === '') { // Mensagens apagadas não devem gerar notificações.
            continue; // Controla a continuação ou saída de laço/seleção.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $remetenteEhAtor = $mensagem['remetente_tipo'] === $ator['tipo'] // Atribui um valor à variável PHP $remetenteEhAtor.
            && (int) $mensagem['remetente_id'] === $ator['id']; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $destinatarioEhAtor = $mensagem['destinatario_tipo'] === $ator['tipo'] // Atribui um valor à variável PHP $destinatarioEhAtor.
            && (int) $mensagem['destinatario_id'] === $ator['id']; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if (!$remetenteEhAtor && !$destinatarioEhAtor) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            continue; // Controla a continuação ou saída de laço/seleção.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $tipoContato = $remetenteEhAtor ? $mensagem['destinatario_tipo'] : $mensagem['remetente_tipo']; // Atribui um valor à variável PHP $tipoContato.
        $idContato = (int) ($remetenteEhAtor ? $mensagem['destinatario_id'] : $mensagem['remetente_id']); // Atribui um valor à variável PHP $idContato.
        $chave = $tipoContato . ':' . $idContato; // Atribui um valor à variável PHP $chave.
        $idMensagem = (int) $mensagem['id']; // Atribui um valor à variável PHP $idMensagem.
        if (!isset($contatos[$chave])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $contatos[$chave] = ['ultima_mensagem_id' => 0, 'nao_lidas' => 0]; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $contatos[$chave]['ultima_mensagem_id'] = max($contatos[$chave]['ultima_mensagem_id'], $idMensagem); // Atribui propriedade, resultado ou associação de chave e valor.
        if ($destinatarioEhAtor && ($mensagem['lida_em'] ?? null) === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $contatos[$chave]['nao_lidas']++; // Continua expressão ou bloco pertencente a função resumirConversasChat.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return [ // Retorna ou produz resultado da função, conforme a expressão informada.
        'contatos' => $contatos, // Declara ou continua um valor literal usado pela instrução em andamento.
        'nao_lidas' => array_sum(array_column($contatos, 'nao_lidas')), // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método resumirArmazenamentoChat: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function resumirArmazenamentoChat(mysqli $conn, array $ator): array // Declara função/método resumirArmazenamentoChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $mensagens = acessarArmazenamentoMensagens(static fn (array &$armazenadas): array => $armazenadas); // Atribui um valor à variável PHP $mensagens.
    $conversas = acessarArmazenamentoMensagens( // Atribui um valor à variável PHP $conversas.
        static fn (array &$armazenadas): array => $armazenadas, // Continua expressão ou bloco pertencente a função resumirArmazenamentoChat.
        'conversas' // Declara ou continua um valor literal usado pela instrução em andamento.
    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $resumo = resumirConversasChat($mensagens, $ator, $conversas); // Resume as conversas existentes no armazenamento.
    $resumo['nao_lidas'] = array_sum(array_column($resumo['contatos'], 'nao_lidas')); // Atribui propriedade, resultado ou associação de chave e valor.
    return $resumo; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método buscarUsuarioChat: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function buscarUsuarioChat(mysqli $conn, string $tipo, int $id): ?array // Declara função/método buscarUsuarioChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ($tipo === 'sistema' && $id === 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return ['id' => 0, 'nome' => 'Suporte DevIN']; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (!validarTipoChat($tipo) || $id < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $tabela = $tipo === 'pessoa' ? 'pessoa' : 'empresa'; // Atribui um valor à variável PHP $tabela.
    $coluna = $tipo === 'pessoa' ? 'id_pessoa' : 'id_empresa'; // Atribui um valor à variável PHP $coluna.
    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
    $stmt = $conn->prepare("SELECT {$coluna} AS id, nome FROM {$tabela} WHERE {$coluna} = ? LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $usuario = $stmt->get_result()->fetch_assoc() ?: null; // Executa ou lê resultados de uma consulta ao banco.
    $stmt->close(); // Continua expressão ou bloco pertencente a função buscarUsuarioChat.

    return $usuario; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método destinatarioValido: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function destinatarioValido(mysqli $conn, array $ator, string $tipo, int $id): array // Declara função/método destinatarioValido, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!validarTipoChat($tipo) || $id < 1 || ($tipo === $ator['tipo'] && $id === $ator['id'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Destinatário inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $destinatario = buscarUsuarioChat($conn, $tipo, $id); // Atribui um valor à variável PHP $destinatario.
    if ($destinatario === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Este usuário não está disponível para conversa.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return $destinatario; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método atorTemConversaChat: encapsula uma responsabilidade reutilizável do módulo no contexto de operar mensagens do sistema. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function atorTemConversaChat(mysqli $conn, array $ator, string $tipo, int $id): bool // Declara função/método atorTemConversaChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $resumo = resumirArmazenamentoChat($conn, $ator); // Atribui um valor à variável PHP $resumo.
    return isset($resumo['contatos'][$tipo . ':' . $id]); // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

function validarConversaChat(mysqli $conn, array $ator, string $tipo, int $id): void // Declara função/método validarConversaChat, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!validarTipoChat($tipo) || $id < 1 || ($tipo === $ator['tipo'] && $id === $ator['id'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Parâmetros da conversa inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (buscarUsuarioChat($conn, $tipo, $id) === null && !atorTemConversaChat($conn, $ator, $tipo, $id)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        responderMensagens(['sucesso' => false, 'mensagem' => 'Este perfil não está disponível.'], 404); // Continua expressão ou bloco pertencente a função validarConversaChat.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $ator = requireWebAuth(); // Atribui um valor à variável PHP $ator.
    if (!in_array($ator['tipo'], ['pessoa', 'empresa'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        responderMensagens(['sucesso' => false, 'mensagem' => 'Mensagens não estão disponíveis para este perfil.'], 403); // Continua expressão ou bloco pertencente a função atorTemConversaChat.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        if ($_SERVER['REQUEST_METHOD'] === 'GET') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $acao = requestString($_GET, 'acao'); // Atribui um valor à variável PHP $acao.

            if ($acao === 'perfil') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $tipo = requestString($_GET, 'tipo'); // Atribui um valor à variável PHP $tipo.
                $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
                if ($id === false || $id < 1 || !validarTipoChat($tipo)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new InvalidArgumentException('Perfil inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    ($tipo === $ator['tipo'] && $id === $ator['id']) // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    || !atorTemConversaChat($conn, $ator, $tipo, $id) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ) { // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    responderMensagens(['sucesso' => false, 'mensagem' => 'Este perfil não está disponível.'], 404); // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $perfil = buscarUsuarioChat($conn, $tipo, $id); // Atribui um valor à variável PHP $perfil.
                $contaExcluida = $perfil === null; // Atribui um valor à variável PHP $contaExcluida.

                responderMensagens([ // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    'sucesso' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'perfil' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
                        'id' => $id, // Declara ou continua um valor literal usado pela instrução em andamento.
                        'tipo' => $tipo, // Declara ou continua um valor literal usado pela instrução em andamento.
                        'nome' => $contaExcluida ? 'Conta excluída' : (string) $perfil['nome'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'rotulo' => $tipo === 'pessoa' ? 'Pessoa' : 'Empresa', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'excluida' => $contaExcluida, // Declara ou continua um valor literal usado pela instrução em andamento.
                    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                ]); // Finaliza expressão, lista, função ou bloco sintático.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if ($acao === 'foto') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $tipo = requestString($_GET, 'tipo'); // Atribui um valor à variável PHP $tipo.
                $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
                $perfis = [ // Atribui um valor à variável PHP $perfis.
                    'pessoa' => ['pessoa', 'id_pessoa'], // Declara ou continua um valor literal usado pela instrução em andamento.
                    'empresa' => ['empresa', 'id_empresa'], // Declara ou continua um valor literal usado pela instrução em andamento.
                ]; // Finaliza expressão, lista, função ou bloco sintático.
                if (!isset($perfis[$tipo]) || $id === false || $id < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new InvalidArgumentException('Perfil inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    ($tipo !== $ator['tipo'] || $id !== $ator['id']) // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    && !atorTemConversaChat($conn, $ator, $tipo, $id) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ) { // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    http_response_code(404); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                    exit; // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                [$tabela, $colunaId] = $perfis[$tipo]; // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                $stmt = $conn->prepare("SELECT foto FROM {$tabela} WHERE {$colunaId} = ? LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $resultadoFoto = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
                $foto = $resultadoFoto['foto'] ?? null; // Atribui um valor à variável PHP $foto.
                $stmt->close(); // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                $conn->close(); // Continua expressão ou bloco pertencente a função atorTemConversaChat.

                if (!is_string($foto) || $foto === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    http_response_code(404); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                    exit; // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $conteudoFoto = $foto; // Atribui um valor à variável PHP $conteudoFoto.
                $caminhoFoto = profilePhotoFilePath($foto, $tipo, $id); // Atribui um valor à variável PHP $caminhoFoto.
                if ($caminhoFoto !== null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    $conteudoFoto = file_get_contents($caminhoFoto); // Atribui um valor à variável PHP $conteudoFoto.
                    if ($conteudoFoto === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        http_response_code(404); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                        exit; // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($conteudoFoto); // Atribui um valor à variável PHP $mime.
                if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    http_response_code(404); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                    exit; // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $etag = '"' . hash('sha256', $conteudoFoto) . '"'; // Atribui um valor à variável PHP $etag.
                header('ETag: ' . $etag); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header('Cache-Control: private, no-cache, must-revalidate'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                $etagsSolicitadas = array_map( // Atribui um valor à variável PHP $etagsSolicitadas.
                    'trim', // Declara ou continua um valor literal usado pela instrução em andamento.
                    explode(',', $_SERVER['HTTP_IF_NONE_MATCH'] ?? '') // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if (in_array($etag, $etagsSolicitadas, true) || in_array('*', $etagsSolicitadas, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    http_response_code(304); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                    exit; // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                header('Content-Type: ' . $mime); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                header('X-Content-Type-Options: nosniff'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                echo $conteudoFoto; // Produz saída ou conteúdo da resposta do programa.
                exit; // Continua expressão ou bloco pertencente a função atorTemConversaChat.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if ($acao === 'buscar_contatos') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $termo = requestString($_GET, 'termo'); // Atribui um valor à variável PHP $termo.
                if (mb_strlen($termo) < 2 || mb_strlen($termo) > 100) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    responderMensagens(['sucesso' => true, 'contatos' => []]); // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $contatosEncontrados = []; // Atribui um valor à variável PHP $contatosEncontrados.
                $busca = '%' . $termo . '%'; // Atribui um valor à variável PHP $busca.
                foreach ([ // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    'pessoa' => ['pessoa', 'id_pessoa', 'Pessoa'], // Declara ou continua um valor literal usado pela instrução em andamento.
                    'empresa' => ['empresa', 'id_empresa', 'Empresa'], // Declara ou continua um valor literal usado pela instrução em andamento.
                ] as $tipo => [$tabela, $colunaId, $rotulo]) { // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                    $stmt = $conn->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                        "SELECT {$colunaId} AS id, nome FROM {$tabela}
                         WHERE (nome LIKE ? OR email LIKE ?)
                           AND NOT ({$colunaId} = ? AND ? = ?)
                         ORDER BY nome LIMIT 25" // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $stmt->bind_param('ssiss', $busca, $busca, $ator['id'], $tipo, $ator['tipo']); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $usuario) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                        $contatosEncontrados[] = [ // Atribui propriedade, resultado ou associação de chave e valor.
                            'id' => (int) $usuario['id'], // Declara ou continua um valor literal usado pela instrução em andamento.
                            'tipo' => $tipo, // Declara ou continua um valor literal usado pela instrução em andamento.
                            'nome' => (string) $usuario['nome'], // Declara ou continua um valor literal usado pela instrução em andamento.
                            'rotulo' => $rotulo, // Declara ou continua um valor literal usado pela instrução em andamento.
                            'nao_lidas' => 0, // Declara ou continua um valor literal usado pela instrução em andamento.
                            'ultima_mensagem_id' => 0, // Declara ou continua um valor literal usado pela instrução em andamento.
                        ]; // Finaliza expressão, lista, função ou bloco sintático.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $stmt->close(); // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                usort($contatosEncontrados, static fn (array $a, array $b): int => // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    strnatcasecmp($a['nome'], $b['nome']) // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                responderMensagens(['sucesso' => true, 'contatos' => array_slice($contatosEncontrados, 0, 30)]); // Continua expressão ou bloco pertencente a função atorTemConversaChat.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if ($acao === 'contatos') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $resumo = resumirArmazenamentoChat($conn, $ator); // Atribui um valor à variável PHP $resumo.
                $contatos = []; // Atribui um valor à variável PHP $contatos.
                foreach ($resumo['contatos'] as $chave => $infoContato) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    [$tipoContato, $idContato] = explode(':', $chave, 2); // Continua expressão ou bloco pertencente a função atorTemConversaChat.
                    $usuario = buscarUsuarioChat($conn, $tipoContato, (int) $idContato); // Atribui um valor à variável PHP $usuario.
                    $contaExcluida = $usuario === null; // Atribui um valor à variável PHP $contaExcluida.
                    switch ($tipoContato) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                        case 'pessoa': // Define um dos caminhos possíveis de uma seleção de casos.
                            $rotuloContato = 'Pessoa'; // Atribui um valor à variável PHP $rotuloContato.
                            break; // Controla a continuação ou saída de laço/seleção.
                        case 'empresa': // Define um dos caminhos possíveis de uma seleção de casos.
                            $rotuloContato = 'Empresa'; // Atribui um valor à variável PHP $rotuloContato.
                            break; // Controla a continuação ou saída de laço/seleção.
                        case 'sistema': // Define um dos caminhos possíveis de uma seleção de casos.
                            $rotuloContato = 'Notificação da plataforma'; // Atribui um valor à variável PHP $rotuloContato.
                            break; // Controla a continuação ou saída de laço/seleção.
                        default: // Define um dos caminhos possíveis de uma seleção de casos.
                            $rotuloContato = 'Contato'; // Atribui um valor à variável PHP $rotuloContato.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $contatos[] = [ // Atribui propriedade, resultado ou associação de chave e valor.
                        'id' => (int) $idContato, // Declara ou continua um valor literal usado pela instrução em andamento.
                        'tipo' => $tipoContato, // Declara ou continua um valor literal usado pela instrução em andamento.
                        'nome' => $contaExcluida ? 'Conta excluída' : (string) $usuario['nome'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'rotulo' => $rotuloContato, // Declara ou continua um valor literal usado pela instrução em andamento.
                        'ultima_mensagem_id' => $infoContato['ultima_mensagem_id'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'nao_lidas' => $infoContato['nao_lidas'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'excluida' => $contaExcluida, // Declara ou continua um valor literal usado pela instrução em andamento.
                    ]; // Finaliza expressão, lista, função ou bloco sintático.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                usort($contatos, static function (array $a, array $b): int { // Define função anônima usada como operação ou callback.
                    $recencia = $b['ultima_mensagem_id'] <=> $a['ultima_mensagem_id']; // Atribui um valor à variável PHP $recencia.
                    return $recencia !== 0 ? $recencia : strnatcasecmp($a['nome'], $b['nome']); // Retorna ou produz resultado da função, conforme a expressão informada.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                responderMensagens([ // Continua expressão ou bloco pertencente a função anônima.
                    'sucesso' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'contatos' => $contatos, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'nao_lidas' => $resumo['nao_lidas'], // Declara ou continua um valor literal usado pela instrução em andamento.
                ]); // Finaliza expressão, lista, função ou bloco sintático.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if ($acao === 'nao_lidas') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $resumo = resumirArmazenamentoChat($conn, $ator); // Atribui um valor à variável PHP $resumo.
                responderMensagens(['sucesso' => true, 'nao_lidas' => $resumo['nao_lidas']]); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if ($acao === 'conversa') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $tipo = requestString($_GET, 'tipo'); // Atribui um valor à variável PHP $tipo.
                $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
                $depoisDe = filter_var($_GET['depois_de'] ?? 0, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $depoisDe.
                if ($id === false || $depoisDe === false || $depoisDe < 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new InvalidArgumentException('Parâmetros da conversa inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if (!($tipo === 'sistema' && $id === 0)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    validarConversaChat($conn, $ator, $tipo, $id); // Continua expressão ou bloco pertencente a função validarConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $resultado = acessarArmazenamentoMensagens(static function (array &$armazenadas) use ($ator, $tipo, $id, $depoisDe): array { // Define função anônima usada como operação ou callback.
                    $conversa = array_values(array_filter($armazenadas, static function (array $mensagem) use ($ator, $tipo, $id): bool { // Define função anônima usada como operação ou callback.
                        if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                            !isset($mensagem['remetente_tipo'], $mensagem['remetente_id'], $mensagem['destinatario_tipo'], $mensagem['destinatario_id']) // Continua expressão ou bloco pertencente a função anônima.
                            || mensagemOcultaParaAtor($mensagem, $ator) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        ) { // Continua expressão ou bloco pertencente a função anônima.
                            return false; // Retorna ou produz resultado da função, conforme a expressão informada.
                        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                        return ( // Retorna ou produz resultado da função, conforme a expressão informada.
                            $mensagem['remetente_tipo'] === $ator['tipo'] // Atribui propriedade, resultado ou associação de chave e valor.
                            && (int) $mensagem['remetente_id'] === $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && $mensagem['destinatario_tipo'] === $tipo // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && (int) $mensagem['destinatario_id'] === $id // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        ) || ( // Continua expressão ou bloco pertencente a função anônima.
                            $mensagem['remetente_tipo'] === $tipo // Atribui propriedade, resultado ou associação de chave e valor.
                            && (int) $mensagem['remetente_id'] === $id // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && $mensagem['destinatario_tipo'] === $ator['tipo'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && (int) $mensagem['destinatario_id'] === $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    })); // Finaliza expressão, lista, função ou bloco sintático.
                    usort($conversa, static fn (array $a, array $b): int => $a['id'] <=> $b['id']); // Continua expressão ou bloco pertencente a função anônima.

                    foreach ($armazenadas as &$mensagem) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                        if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                            !isset($mensagem['remetente_tipo'], $mensagem['remetente_id'], $mensagem['destinatario_tipo'], $mensagem['destinatario_id']) // Continua expressão ou bloco pertencente a função anônima.
                        ) { // Continua expressão ou bloco pertencente a função anônima.
                            continue; // Controla a continuação ou saída de laço/seleção.
                        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                        if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                            !mensagemOcultaParaAtor($mensagem, $ator) // Continua expressão ou bloco pertencente a função anônima.
                            && $mensagem['remetente_tipo'] === $tipo // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && (int) $mensagem['remetente_id'] === $id // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && $mensagem['destinatario_tipo'] === $ator['tipo'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && (int) $mensagem['destinatario_id'] === $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            && ($mensagem['lida_em'] ?? null) === null // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        ) { // Continua expressão ou bloco pertencente a função anônima.
                            $mensagem['lida_em'] = date(DATE_ATOM); // Atribui propriedade, resultado ou associação de chave e valor.
                        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    unset($mensagem); // Continua expressão ou bloco pertencente a função anônima.

                    if ($depoisDe === 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $conversa = array_slice($conversa, -50); // Atribui um valor à variável PHP $conversa.
                    } else { // Define ramo alternativo para condição anterior.
                        $recentes = array_slice($conversa, -50); // Atribui um valor à variável PHP $recentes.
                        $novas = array_values(array_filter( // Atribui um valor à variável PHP $novas.
                            $conversa, // Continua expressão ou bloco pertencente a função anônima.
                            static fn (array $mensagem): bool => $mensagem['id'] > $depoisDe // Continua expressão ou bloco pertencente a função anônima.
                        )); // Finaliza expressão, lista, função ou bloco sintático.
                        $atualizadas = array_values(array_filter( // Atribui um valor à variável PHP $atualizadas.
                            $recentes, // Continua expressão ou bloco pertencente a função anônima.
                            static fn (array $mensagem): bool => !empty($mensagem['apagada_para_todos']) // Continua expressão ou bloco pertencente a função anônima.
                        )); // Finaliza expressão, lista, função ou bloco sintático.
                        $porId = []; // Atribui um valor à variável PHP $porId.
                        foreach (array_merge(array_slice($novas, 0, 50), $atualizadas) as $mensagem) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                            $porId[(int) $mensagem['id']] = $mensagem; // Continua expressão ou bloco pertencente a função anônima.
                        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                        $conversa = array_values($porId); // Atribui um valor à variável PHP $conversa.
                        usort($conversa, static fn (array $a, array $b): int => $a['id'] <=> $b['id']); // Continua expressão ou bloco pertencente a função anônima.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    return array_map(static fn (array $mensagem): array => [ // Retorna ou produz resultado da função, conforme a expressão informada.
                        'id' => (int) $mensagem['id'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'mensagem' => !empty($mensagem['apagada_para_todos']) // Declara ou continua um valor literal usado pela instrução em andamento.
                            ? '' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            : (string) $mensagem['mensagem'], // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        'enviada_em' => $mensagem['enviada_em'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'minha' => $mensagem['remetente_tipo'] === $ator['tipo'] // Declara ou continua um valor literal usado pela instrução em andamento.
                            && (int) $mensagem['remetente_id'] === $ator['id'], // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        'apagada_para_todos' => !empty($mensagem['apagada_para_todos']), // Declara ou continua um valor literal usado pela instrução em andamento.
                    ], $conversa); // Continua expressão ou bloco pertencente a função anônima.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                responderMensagens(['sucesso' => true, 'mensagens' => $resultado]); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            responderMensagens(['sucesso' => false, 'mensagem' => 'Ação não reconhecida.'], 400); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            header('Allow: GET, POST'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            responderMensagens(['sucesso' => false, 'mensagem' => 'Método não permitido.'], 405); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        requireValidCsrf(); // Continua expressão ou bloco pertencente a função anônima.
        $entrada = json_decode((string) file_get_contents('php://input'), true); // Converte dados entre estrutura interna e representação JSON.
        if (!is_array($entrada)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Não foi possível ler os dados da mensagem.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $acao = is_string($entrada['acao'] ?? null) ? $entrada['acao'] : ''; // Atribui um valor à variável PHP $acao.
        if ($acao === 'denunciar_perfil') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $tipo = is_string($entrada['tipo'] ?? null) ? $entrada['tipo'] : ''; // Atribui um valor à variável PHP $tipo.
            $id = filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
            $motivo = is_string($entrada['motivo'] ?? null) ? trim($entrada['motivo']) : ''; // Atribui um valor à variável PHP $motivo.
            $detalhes = is_string($entrada['detalhes'] ?? null) ? trim($entrada['detalhes']) : ''; // Atribui um valor à variável PHP $detalhes.
            if ($id === false || $id < 1 || !validarTipoChat($tipo)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Perfil inválido para denúncia.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                ($tipo === $ator['tipo'] && $id === $ator['id']) // Continua expressão ou bloco pertencente a função anônima.
                || !atorTemConversaChat($conn, $ator, $tipo, $id) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ) { // Continua expressão ou bloco pertencente a função anônima.
                responderMensagens(['sucesso' => false, 'mensagem' => 'Este perfil não está disponível para denúncia.'], 404); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            ensureProfileReportsSchema($conn); // Continua expressão ou bloco pertencente a função anônima.
            $language = ProfileLanguagePreference::load($conn, $ator['tipo'], (int) $ator['id']); // Atribui um valor à variável PHP $language.
            $submittedReport = submitProfileReport($conn, $ator, $tipo, $id, $motivo, $detalhes); // Atribui um valor à variável PHP $submittedReport.
            $reportId = $submittedReport['id']; // Atribui um valor à variável PHP $reportId.
            $reportedName = $submittedReport['nome']; // Atribui um valor à variável PHP $reportedName.
            $warnings = []; // Atribui um valor à variável PHP $warnings.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                appendPlatformChatNotification( // Continua expressão ou bloco pertencente a função anônima.
                    'profile-report-submitted:' . $reportId, // Declara ou continua um valor literal usado pela instrução em andamento.
                    (string) $ator['tipo'], // Continua expressão ou bloco pertencente a função anônima.
                    (int) $ator['id'], // Continua expressão ou bloco pertencente a função anônima.
                    'Support DevIN: Recebemos sua denúncia sobre o perfil "' . $reportedName . '". Ela está sob análise da nossa equipe. Você receberá outra mensagem quando a análise for concluída.' // Declara ou continua um valor literal usado pela instrução em andamento.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
                error_log('Falha ao enviar confirmação interna da denúncia de perfil: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função anônima.
                $warnings[] = 'Não foi possível enviar a confirmação na aba de mensagens.'; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!MailerHelper::enviarConfirmacaoDenuncia( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                (string) $ator['email'], // Continua expressão ou bloco pertencente a função anônima.
                (string) $ator['nome'], // Continua expressão ou bloco pertencente a função anônima.
                'perfil', // Declara ou continua um valor literal usado pela instrução em andamento.
                $reportedName, // Continua expressão ou bloco pertencente a função anônima.
                $language // Continua expressão ou bloco pertencente a função anônima.
            )) { // Continua expressão ou bloco pertencente a função anônima.
                $warnings[] = 'Não foi possível enviar o e-mail de confirmação.'; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $response = [ // Atribui um valor à variável PHP $response.
                'sucesso' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
                'mensagem' => 'Denúncia enviada para análise da equipe DevIN.', // Declara ou continua um valor literal usado pela instrução em andamento.
            ]; // Finaliza expressão, lista, função ou bloco sintático.
            if ($warnings !== []) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $response['avisos'] = $warnings; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            responderMensagens($response, 201); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($acao === 'iniciar_conversa') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $tipo = is_string($entrada['tipo'] ?? null) ? $entrada['tipo'] : ''; // Atribui um valor à variável PHP $tipo.
            $id = filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
            if ($id === false || $id < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Parâmetros da conversa inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $destinatario = buscarUsuarioChat($conn, $tipo, $id); // Atribui um valor à variável PHP $destinatario.
            $contaExcluida = $destinatario === null; // Atribui um valor à variável PHP $contaExcluida.
            if ($contaExcluida) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                if (!atorTemConversaChat($conn, $ator, $tipo, $id)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    responderMensagens(['sucesso' => false, 'mensagem' => 'Este perfil não está disponível.'], 404); // Continua expressão ou bloco pertencente a função validarConversaChat.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $destinatario = ['nome' => 'Conta excluída']; // Atribui um valor à variável PHP $destinatario.
            } else { // Define ramo alternativo para condição anterior.
                $destinatario = destinatarioValido($conn, $ator, $tipo, $id); // Atribui um valor à variável PHP $destinatario.
                registrarConversaChat($ator, $tipo, $id); // Continua expressão ou bloco pertencente a função validarConversaChat.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            responderMensagens([ // Continua expressão ou bloco pertencente a função anônima.
                'sucesso' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
                'contato' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
                    'id' => $id, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'tipo' => $tipo, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'nome' => (string) $destinatario['nome'], // Declara ou continua um valor literal usado pela instrução em andamento.
                    'rotulo' => $tipo === 'pessoa' ? 'Pessoa' : 'Empresa', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'nao_lidas' => 0, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'ultima_mensagem_id' => 0, // Declara ou continua um valor literal usado pela instrução em andamento.
                    'excluida' => $contaExcluida, // Declara ou continua um valor literal usado pela instrução em andamento.
                ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            ]); // Finaliza expressão, lista, função ou bloco sintático.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($acao === 'traduzir') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $texto = is_string($entrada['texto'] ?? null) ? trim($entrada['texto']) : ''; // Atribui um valor à variável PHP $texto.
            if ($texto === '' || mb_strlen($texto) > 2000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('A mensagem precisa ter entre 1 e 2.000 caracteres para ser traduzida.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $idioma = ProfileLanguagePreference::load($conn, $ator['tipo'], $ator['id']); // Atribui um valor à variável PHP $idioma.
            responderMensagens([ // Continua expressão ou bloco pertencente a função anônima.
                'sucesso' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
                'traducao' => traduzirMensagemMyMemory($texto, $idioma), // Declara ou continua um valor literal usado pela instrução em andamento.
                'idioma' => $idioma, // Declara ou continua um valor literal usado pela instrução em andamento.
            ]); // Finaliza expressão, lista, função ou bloco sintático.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($acao === 'excluir_mensagem') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $idMensagem = filter_var($entrada['id_mensagem'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $idMensagem.
            if ($idMensagem === false || $idMensagem < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Mensagem inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $excluida = acessarArmazenamentoMensagens(static function (array &$armazenadas) use ($ator, $idMensagem): bool { // Define função anônima usada como operação ou callback.
                foreach ($armazenadas as &$mensagem) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    if ((int) ($mensagem['id'] ?? 0) !== $idMensagem) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        continue; // Controla a continuação ou saída de laço/seleção.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    $atorEhParticipante = ( // Atribui um valor à variável PHP $atorEhParticipante.
                        $mensagem['remetente_tipo'] === $ator['tipo'] // Atribui propriedade, resultado ou associação de chave e valor.
                        && (int) $mensagem['remetente_id'] === $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ) || ( // Continua expressão ou bloco pertencente a função anônima.
                        $mensagem['destinatario_tipo'] === $ator['tipo'] // Atribui propriedade, resultado ou associação de chave e valor.
                        && (int) $mensagem['destinatario_id'] === $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    if (!$atorEhParticipante) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        return false; // Retorna ou produz resultado da função, conforme a expressão informada.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    $chaveAtor = chaveAtorChat($ator); // Atribui um valor à variável PHP $chaveAtor.
                    $ocultadaPara = $mensagem['ocultada_para'] ?? []; // Atribui um valor à variável PHP $ocultadaPara.
                    if (!in_array($chaveAtor, $ocultadaPara, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $ocultadaPara[] = $chaveAtor; // Atribui propriedade, resultado ou associação de chave e valor.
                        $mensagem['ocultada_para'] = $ocultadaPara; // Atribui propriedade, resultado ou associação de chave e valor.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    return true; // Retorna ou produz resultado da função, conforme a expressão informada.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                unset($mensagem); // Continua expressão ou bloco pertencente a função anônima.

                return false; // Retorna ou produz resultado da função, conforme a expressão informada.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!$excluida) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                responderMensagens(['sucesso' => false, 'mensagem' => 'Mensagem não encontrada.'], 404); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            responderMensagens(['sucesso' => true]); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($acao === 'excluir_para_todos') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $idMensagem = filter_var($entrada['id_mensagem'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $idMensagem.
            if ($idMensagem === false || $idMensagem < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Mensagem inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $excluida = acessarArmazenamentoMensagens(static function (array &$armazenadas) use ($ator, $idMensagem): bool { // Define função anônima usada como operação ou callback.
                foreach ($armazenadas as &$mensagem) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        (int) ($mensagem['id'] ?? 0) !== $idMensagem // Continua expressão ou bloco pertencente a função anônima.
                        || $mensagem['remetente_tipo'] !== $ator['tipo'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        || (int) $mensagem['remetente_id'] !== $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        || !empty($mensagem['apagada_para_todos']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ) { // Continua expressão ou bloco pertencente a função anônima.
                        continue; // Controla a continuação ou saída de laço/seleção.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    $mensagem['mensagem'] = ''; // Atribui propriedade, resultado ou associação de chave e valor.
                    $mensagem['apagada_para_todos'] = true; // Atribui propriedade, resultado ou associação de chave e valor.
                    return true; // Retorna ou produz resultado da função, conforme a expressão informada.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                unset($mensagem); // Continua expressão ou bloco pertencente a função anônima.

                return false; // Retorna ou produz resultado da função, conforme a expressão informada.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!$excluida) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                responderMensagens(['sucesso' => false, 'mensagem' => 'Mensagem não encontrada ou não pode ser excluída para todos.'], 404); // Continua expressão ou bloco pertencente a função anônima.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            responderMensagens(['sucesso' => true]); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($acao === 'excluir_conversa') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $tipo = is_string($entrada['tipo'] ?? null) ? $entrada['tipo'] : ''; // Atribui um valor à variável PHP $tipo.
            $id = filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
            if ($id === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Parâmetros da conversa inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!($tipo === 'sistema' && $id === 0)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                validarConversaChat($conn, $ator, $tipo, $id); // Continua expressão ou bloco pertencente a função validarConversaChat.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            acessarArmazenamentoMensagens(static function (array &$armazenadas) use ($ator, $tipo, $id): void { // Define função anônima usada como operação ou callback.
                $chaveAtor = chaveAtorChat($ator); // Atribui um valor à variável PHP $chaveAtor.
                foreach ($armazenadas as &$mensagem) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        !isset($mensagem['remetente_tipo'], $mensagem['remetente_id'], $mensagem['destinatario_tipo'], $mensagem['destinatario_id']) // Continua expressão ou bloco pertencente a função anônima.
                    ) { // Continua expressão ou bloco pertencente a função anônima.
                        continue; // Controla a continuação ou saída de laço/seleção.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $mensagemPertenceAConversa = ( // Atribui um valor à variável PHP $mensagemPertenceAConversa.
                        $mensagem['remetente_tipo'] === $ator['tipo'] // Atribui propriedade, resultado ou associação de chave e valor.
                        && (int) $mensagem['remetente_id'] === $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        && $mensagem['destinatario_tipo'] === $tipo // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        && (int) $mensagem['destinatario_id'] === $id // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ) || ( // Continua expressão ou bloco pertencente a função anônima.
                        $mensagem['remetente_tipo'] === $tipo // Atribui propriedade, resultado ou associação de chave e valor.
                        && (int) $mensagem['remetente_id'] === $id // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        && $mensagem['destinatario_tipo'] === $ator['tipo'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        && (int) $mensagem['destinatario_id'] === $ator['id'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    if (!$mensagemPertenceAConversa) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        continue; // Controla a continuação ou saída de laço/seleção.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    $ocultadaPara = $mensagem['ocultada_para'] ?? []; // Atribui um valor à variável PHP $ocultadaPara.
                    if (!in_array($chaveAtor, $ocultadaPara, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $ocultadaPara[] = $chaveAtor; // Atribui propriedade, resultado ou associação de chave e valor.
                        $mensagem['ocultada_para'] = $ocultadaPara; // Atribui propriedade, resultado ou associação de chave e valor.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                unset($mensagem); // Continua expressão ou bloco pertencente a função anônima.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            acessarArmazenamentoMensagens(static function (array &$conversas) use ($ator, $tipo, $id): void { // Define função anônima usada como operação ou callback.
                $participantes = [chaveAtorChat($ator), $tipo . ':' . $id]; // Atribui um valor à variável PHP $participantes.
                sort($participantes, SORT_STRING); // Continua expressão ou bloco pertencente a função anônima.
                $chaveAtor = chaveAtorChat($ator); // Atribui um valor à variável PHP $chaveAtor.
                foreach ($conversas as &$conversa) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                    if (($conversa['participantes'] ?? null) !== $participantes) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        continue; // Controla a continuação ou saída de laço/seleção.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $ocultadaPara = $conversa['ocultada_para'] ?? []; // Atribui um valor à variável PHP $ocultadaPara.
                    if (!in_array($chaveAtor, $ocultadaPara, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $ocultadaPara[] = $chaveAtor; // Atribui propriedade, resultado ou associação de chave e valor.
                        $conversa['ocultada_para'] = $ocultadaPara; // Atribui propriedade, resultado ou associação de chave e valor.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                unset($conversa); // Continua expressão ou bloco pertencente a função anônima.
            }, 'conversas'); // Continua expressão ou bloco pertencente a função anônima.

            responderMensagens(['sucesso' => true]); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($acao !== 'enviar') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            responderMensagens(['sucesso' => false, 'mensagem' => 'Ação não reconhecida.'], 400); // Continua expressão ou bloco pertencente a função anônima.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $tipo = is_string($entrada['tipo'] ?? null) ? $entrada['tipo'] : ''; // Atribui um valor à variável PHP $tipo.
        $id = filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $id.
        $mensagem = is_string($entrada['mensagem'] ?? null) ? trim($entrada['mensagem']) : ''; // Atribui um valor à variável PHP $mensagem.
        if ($id === false || $mensagem === '' || mb_strlen($mensagem) > 2000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Escreva uma mensagem de até 2.000 caracteres.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        destinatarioValido($conn, $ator, $tipo, $id); // Continua expressão ou bloco pertencente a função anônima.
        registrarConversaChat($ator, $tipo, $id); // Continua expressão ou bloco pertencente a função anônima.
        $novaMensagem = acessarArmazenamentoMensagens(static function (array &$armazenadas) use ($ator, $tipo, $id, $mensagem): array { // Define função anônima usada como operação ou callback.
            $proximoId = 1; // Atribui um valor à variável PHP $proximoId.
            foreach ($armazenadas as $armazenada) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $proximoId = max($proximoId, (int) $armazenada['id'] + 1); // Atribui um valor à variável PHP $proximoId.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $novaMensagem = [ // Atribui um valor à variável PHP $novaMensagem.
                'id' => $proximoId, // Declara ou continua um valor literal usado pela instrução em andamento.
                'remetente_tipo' => $ator['tipo'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'remetente_id' => $ator['id'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'destinatario_tipo' => $tipo, // Declara ou continua um valor literal usado pela instrução em andamento.
                'destinatario_id' => $id, // Declara ou continua um valor literal usado pela instrução em andamento.
                'mensagem' => $mensagem, // Declara ou continua um valor literal usado pela instrução em andamento.
                'enviada_em' => date(DATE_ATOM), // Declara ou continua um valor literal usado pela instrução em andamento.
                'lida_em' => null, // Declara ou continua um valor literal usado pela instrução em andamento.
            ]; // Finaliza expressão, lista, função ou bloco sintático.
            $armazenadas[] = $novaMensagem; // Atribui propriedade, resultado ou associação de chave e valor.

            return $novaMensagem; // Retorna ou produz resultado da função, conforme a expressão informada.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        responderMensagens([ // Continua expressão ou bloco pertencente a função anônima.
            'sucesso' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
            'mensagem' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
                'id' => $novaMensagem['id'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'mensagem' => $mensagem, // Declara ou continua um valor literal usado pela instrução em andamento.
                'enviada_em' => $novaMensagem['enviada_em'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'minha' => true, // Declara ou continua um valor literal usado pela instrução em andamento.
            ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        ], 201); // Continua expressão ou bloco pertencente a função anônima.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Continua expressão ou bloco pertencente a função anônima.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (InvalidArgumentException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    responderMensagens(['sucesso' => false, 'mensagem' => $exception->getMessage()], 400); // Continua expressão ou bloco pertencente a função anônima.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Erro na API de mensagens: ' . $exception->getMessage()); // Continua expressão ou bloco pertencente a função anônima.
    responderMensagens(['sucesso' => false, 'mensagem' => 'Não foi possível concluir a operação de mensagens.'], 500); // Continua expressão ou bloco pertencente a função anônima.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
