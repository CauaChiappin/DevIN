<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.

/**
 * Idioma JARVIS: utiliza preferências persistidas por ADM (não o navegador).
 * Esta classe traduz mensagens fixas, rótulos e a instrução do modelo remoto.
 */
final class JarvisLocale // Declara o tipo JarvisLocale e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    public const SUPPORTED = ['pt-BR','en','es']; // Define membro, visibilidade ou método de uma classe.

    public static function normalize(string $code): string // Declara função/método normalize, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return in_array($code, self::SUPPORTED, true) ? $code : 'pt-BR'; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function instruction(string $code): string // Declara função/método instruction, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return match (self::normalize($code)) { // Retorna ou produz resultado da função, conforme a expressão informada.
            'en' => 'Reply entirely in English. Preserve proper names, quotes, record IDs and commands ENVIAR/EXCLUIR exactly.', // Declara ou continua um valor literal usado pela instrução em andamento.
            'es' => 'Responde íntegramente en español. Conserva nombres propios, citas, identificadores y comandos ENVIAR/EXCLUIR.', // Declara ou continua um valor literal usado pela instrução em andamento.
            default => 'Responda integralmente em português brasileiro e preserve nomes, IDs e confirmações ENVIAR/EXCLUIR.', // Atribui propriedade, resultado ou associação de chave e valor.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    public static function summary(string $code, array $counts): string // Declara função/método summary, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $labels = [ // Atribui um valor à variável PHP $labels.
            'pt-BR'=>['title'=>'Resumo atual do DevIN','Candidatos'=>'Candidatos','Empresas'=>'Empresas','Vagas'=>'Vagas','Denúncias de vagas pendentes'=>'Denúncias de vagas pendentes','Denúncias de perfis pendentes'=>'Denúncias de perfis pendentes','indisponível'=>'indisponível'], // Declara ou continua um valor literal usado pela instrução em andamento.
            'en'=>['title'=>'Current DevIN summary','Candidatos'=>'Candidates','Empresas'=>'Companies','Vagas'=>'Jobs','Denúncias de vagas pendentes'=>'Pending job reports','Denúncias de perfis pendentes'=>'Pending profile reports','indisponível'=>'unavailable'], // Declara ou continua um valor literal usado pela instrução em andamento.
            'es'=>['title'=>'Resumen actual de DevIN','Candidatos'=>'Candidatos','Empresas'=>'Empresas','Vagas'=>'Vacantes','Denúncias de vagas pendentes'=>'Denuncias de vacantes pendientes','Denúncias de perfis pendentes'=>'Denuncias de perfiles pendientes','indisponível'=>'no disponible'], // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        $dict=$labels[self::normalize($code)]; // Atribui um valor à variável PHP $dict.
        $lines=[]; // Atribui um valor à variável PHP $lines.
        foreach ($counts as $label=>$value) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $lines[] = ($dict[$label] ?? $label) . ': ' . (is_numeric($value) ? (string)$value : ($dict[$value] ?? $value)); // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $dict['title'] . ":\n" . implode("\n",$lines); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
