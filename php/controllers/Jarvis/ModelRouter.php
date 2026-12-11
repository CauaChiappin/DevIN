<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Jarvis/ModelRouter.php
 * Finalidade: escolher modelos e aplicar regras de fallback.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * Roteador de modelos do JARVIS Admin. Para OpenRouter somente modelos gratuitos,
 * com no máximo 2 reservas em ordem, e fallback nativo em uma chamada HTTP.
 */
final class ModelRouter // Declara o tipo ModelRouter e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    private const DEFAULT_FREE_BACKUPS = [ // Define membro, visibilidade ou método de uma classe.
        'google/gemma-4-26b-a4b-it:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'google/gemma-4-31b-it:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'nvidia/nemotron-3.5-lightning:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'nvidia/nemotron-3.5-super-vl:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'dots-studio/dots-3-note-preview:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'cohere/north-mini-code:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'recursive/flint-v1.0:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'liquid/lfm-3-1.7b:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'nvidia/nemotron-3-ultra-550b-a55b:free', // Declara ou continua um valor literal usado pela instrução em andamento.
        'openrouter/free', // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Detalhe DevIN: Método validModel: encapsula uma responsabilidade reutilizável do módulo no contexto de escolher modelos e aplicar regras de fallback. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function validModel(string $id): bool // Declara função/método validModel, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return preg_match('~^[a-zA-Z0-9._:/-]{1,120}$~D', $id) === 1; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método isFree: verifica condições antes de liberar o próximo passo no contexto de escolher modelos e aplicar regras de fallback. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function isFree(string $id): bool // Declara função/método isFree, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $id === 'openrouter/free' || str_ends_with($id, ':free'); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * @return list<string> 1 modelo principal + no máximo 2 backups.
     * $legacy é compatível com a variável antiga DEVIN_JARVIS_FALLBACK_MODEL.
     * O CSV novo tem prioridade sobre o legado.
     */
    // Detalhe DevIN: Método candidates: verifica condições antes de liberar o próximo passo no contexto de escolher modelos e aplicar regras de fallback. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function candidates( // Declara função/método candidates, com seus parâmetros e comportamento.
        string $provider, // Continua expressão ou bloco pertencente a função candidates.
        string $primary, // Continua expressão ou bloco pertencente a função candidates.
        ?string $legacy = null, // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ?string $csv = null // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    ): array { // Continua expressão ou bloco pertencente a função candidates.
        if (!self::validModel($primary)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Modelo principal inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($provider !== 'openrouter') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return [$primary]; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::isFree($primary)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Modelo principal precisa ser gratuito.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $ids = self::DEFAULT_FREE_BACKUPS; // Atribui um valor à variável PHP $ids.
        if (is_string($csv) && trim($csv) !== '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $ids = preg_split('/[,\s]+/', trim($csv), -1, PREG_SPLIT_NO_EMPTY) ?: []; // Atribui um valor à variável PHP $ids.
        } elseif (is_string($legacy) && trim($legacy) !== '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $old = trim($legacy); // Atribui um valor à variável PHP $old.
            if (self::validModel($old) && self::isFree($old)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $ids = [$old]; // Atribui um valor à variável PHP $ids.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            // Valores inválidos (inclusive segredos inseridos por engano)
            // são ignorados; mantém os backups seguros padrão.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $result = [$primary]; // Atribui um valor à variável PHP $result.
        foreach ($ids as $id) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $id = trim((string) $id); // Atribui um valor à variável PHP $id.
            if (!self::validModel($id) || !self::isFree($id) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                || in_array($id, $result, true)) continue; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            $result[] = $id; // Atribui propriedade, resultado ou associação de chave e valor.
            if (count($result) >= 3) break; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $result; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** A chave de reserva só é tentada em falhas recuperáveis ou da chave primária. */
    // Detalhe DevIN: Método shouldTrySecondKey: encapsula uma responsabilidade reutilizável do módulo no contexto de escolher modelos e aplicar regras de fallback. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function shouldTrySecondKey(int $status): bool // Declara função/método shouldTrySecondKey, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $status === 0 || $status === 401 || $status === 402 // Retorna ou produz resultado da função, conforme a expressão informada.
            || $status === 403 || $status === 408 || $status === 429 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || ($status >= 500 && $status <= 599); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Mantém compatibilidade com código/testes da versão antiga. */
    // Detalhe DevIN: Método shouldFallback: encapsula uma responsabilidade reutilizável do módulo no contexto de escolher modelos e aplicar regras de fallback. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function shouldFallback(int $status): bool // Declara função/método shouldFallback, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return self::shouldTrySecondKey($status); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
