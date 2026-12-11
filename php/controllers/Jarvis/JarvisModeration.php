<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Jarvis/JarvisModeration.php
 * Finalidade: validar propostas de exclusão e registrar auditoria.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * MÓDULO DEVIN — JARVIS MODERATION.
 * Responsabilidade: parte do subsistema de orquestração das ferramentas e respostas do JARVIS para administradores.
 * Leia os métodos abaixo em sequência: entrada validada -> processamento ->
 * resposta ao chamador. Comentários detalhados descrevem decisões, limites
 * e efeitos colaterais; os comentários gerados por linha foram preservados.
 * Atenção: chamadas de banco e ações administrativas exigem autorização no
 * endpoint controlador; métodos isolados não constituem permissão para a IA.
 */


/** Fluxo de exclusão supervisionado por ADM, nunca pelo modelo externo. */
final class JarvisModeration // Declara o tipo JarvisModeration e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Mapa de entidades que podem ser excluídas: tabela e chave primária vêm de constante do servidor, não do texto da IA.
    private const MAP = [ // Define membro, visibilidade ou método de uma classe.
        'vaga' => ['vagas', 'id_vaga', 'titulo'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'pessoa' => ['pessoa', 'id_pessoa', 'nome'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'empresa' => ['empresa', 'id_empresa', 'nome'], // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Detalhe DevIN: Valida se o tipo escolhido está entre vaga, pessoa e empresa; impede exclusões de administradores ou tabelas extras.
    // Detalhamento DevIN: centraliza a operação «validKind» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método validKind: encapsula uma responsabilidade reutilizável do módulo no contexto de validar propostas de exclusão e registrar auditoria. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function validKind(string $kind): bool // Declara função/método validKind, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return isset(self::MAP[$kind]); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Lê somente ID e título/nome para apresentar prévia; FOR UPDATE opcional é usado quando a operação deve bloquear a linha.
    // Detalhamento DevIN: centraliza a operação «target» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método target: encapsula uma responsabilidade reutilizável do módulo no contexto de validar propostas de exclusão e registrar auditoria. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function target(mysqli $db, string $kind, int $id, bool $lock = false): ?array // Declara função/método target, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Recusa tipo desconhecido e IDs abaixo de 1 para impedir consultas perigosas ou sem alvo.
        if (!self::validKind($kind) || $id < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Alvo inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Extrai nomes de tabela/coluna exclusivamente da lista fechada; valores variáveis continuam parametrizados.
        [$table, $primary, $title] = self::MAP[$kind]; // Continua expressão ou bloco pertencente a função target.
        $query = "SELECT {$primary} AS id, {$title} AS title FROM {$table} " // Atribui um valor à variável PHP $query.
            . "WHERE {$primary}=? LIMIT 1" . ($lock ? " FOR UPDATE" : ""); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        // Detalhe DevIN: Prepara SQL cujo esquema é pré-aprovado; o ID fornecido pelo administrador é ligado depois como parâmetro.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare($query); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $row = $stmt->get_result()->fetch_assoc() ?: null; // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função target.
        // Detalhe DevIN: Entrega uma representação restrita do cadastro para confirmação humana, sem dados pessoais desnecessários.
        return $row === null ? null : [ // Retorna ou produz resultado da função, conforme a expressão informada.
            'id' => (int) $row['id'], // Declara ou continua um valor literal usado pela instrução em andamento.
            'kind' => $kind, // Declara ou continua um valor literal usado pela instrução em andamento.
            'title' => mb_substr((string) $row['title'], 0, 120, 'UTF-8'), // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * Gerar proposta vinculada à sessão e ao objeto atual, com prazo curto.
     * O título só é exibido; ele nunca é executado como instrução.
     */
    // Detalhe DevIN: A primeira etapa nunca exclui: cria uma proposta com nonce aleatório, vínculo com administrador e validade de 180 s.
    // Detalhamento DevIN: prepara a operação «prepare» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método prepare: encapsula uma responsabilidade reutilizável do módulo no contexto de validar propostas de exclusão e registrar auditoria. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function prepare(mysqli $db, int $admin, string $kind, int $id): array // Declara função/método prepare, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Confirma a existência do registro antes de oferecer botão de exclusão.
        $record = self::target($db, $kind, $id); // Atribui um valor à variável PHP $record.
        if ($record === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Registro não encontrado.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Cria um token de uso único imprevisível; a sessão guarda apenas seu hash SHA-256, não o valor entregue ao frontend.
        // Detalhamento DevIN: Geração criptograficamente segura de bytes aleatórios para tokens, nonces ou segredos.
        $nonce = bin2hex(random_bytes(24)); // Atribui um valor à variável PHP $nonce.
        // Detalhe DevIN: Associa token, ADM, categoria, ID, resumo do título e expiração à sessão autenticada.
        $_SESSION['jarvis_delete_pending'] = [ // Atribui propriedade, resultado ou associação de chave e valor.
            'nonce_hash' => hash('sha256', $nonce), // Declara ou continua um valor literal usado pela instrução em andamento.
            'admin' => $admin, // Declara ou continua um valor literal usado pela instrução em andamento.
            'kind' => $kind, // Declara ou continua um valor literal usado pela instrução em andamento.
            'id' => $id, // Declara ou continua um valor literal usado pela instrução em andamento.
            // Detalhe DevIN: Registra um hash do nome/título para detectar alteração entre a prévia e a confirmação.
            'title_hash' => hash('sha256', $record['title']), // Declara ou continua um valor literal usado pela instrução em andamento.
            'expires_at' => time() + 180, // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
        return [ // Retorna ou produz resultado da função, conforme a expressão informada.
            'record' => $record, // Declara ou continua um valor literal usado pela instrução em andamento.
            'confirmation' => $nonce, // Declara ou continua um valor literal usado pela instrução em andamento.
            'expires_in' => 180, // Declara ou continua um valor literal usado pela instrução em andamento.
            'warning' => 'Exclusão definitiva: pode afetar registros relacionados. ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'Confira o cadastro e mantenha backup antes de confirmar.', // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: A segunda etapa só pode excluir após validar proposta não expirada, nonce correto, ADM, categoria e ID.
    // Detalhamento DevIN: executa a operação «execute» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método execute: orquestra uma etapa do fluxo e suas possíveis falhas no contexto de validar propostas de exclusão e registrar auditoria. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function execute( // Declara função/método execute, com seus parâmetros e comportamento.
        mysqli $db, // Continua expressão ou bloco pertencente a função execute.
        int $admin, // Continua expressão ou bloco pertencente a função execute.
        string $kind, // Continua expressão ou bloco pertencente a função execute.
        int $id, // Continua expressão ou bloco pertencente a função execute.
        string $nonce, // Continua expressão ou bloco pertencente a função execute.
        string $approval // Continua expressão ou bloco pertencente a função execute.
    ): array { // Continua expressão ou bloco pertencente a função execute.
        $pending = $_SESSION['jarvis_delete_pending'] ?? null; // Atribui um valor à variável PHP $pending.
        // Detalhe DevIN: Consome a proposta antes de validar ou alterar dados, evitando reutilização do mesmo token em novas tentativas.
        unset($_SESSION['jarvis_delete_pending']); // Continua expressão ou bloco pertencente a função execute.
        // Detalhe DevIN: Confere todos os campos de confirmação, inclusive a palavra EXCLUIR, para bloquear mutações não intencionais.
        if (!is_array($pending) || $approval !== 'EXCLUIR' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || !preg_match('/^[a-f0-9]{48}$/D', $nonce) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            // Detalhamento DevIN: Comparação resistente a diferenças de tempo, usada para verificar segredo/token sem exposição.
            // Detalhe DevIN: Compara hashes ou segredos sem diferenças de tempo evitáveis.
            || !hash_equals((string) ($pending['nonce_hash'] ?? ''), hash('sha256', $nonce)) // Executa operação criptográfica de senha ou comparação protegida.
            || (int) ($pending['expires_at'] ?? 0) < time() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || (int) ($pending['admin'] ?? 0) !== $admin // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || ($pending['kind'] ?? null) !== $kind // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || (int) ($pending['id'] ?? 0) !== $id) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new DomainException('Confirmação expirada ou inválida. Solicite nova prévia.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        [$table, $primary] = self::MAP[$kind] ?? [null, null]; // Continua expressão ou bloco pertencente a função execute.
        if ($table === null || $id < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Alvo inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Inicia transação: a exclusão e o registro de auditoria devem ser confirmados juntos ou revertidos.
        // Detalhamento DevIN: Início de transação: alterações relacionadas precisam ser confirmadas juntas ou desfeitas em caso de erro.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função execute.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhe DevIN: Recarrega e bloqueia a mesma linha com FOR UPDATE, evitando agir com base em prévia desatualizada.
            $record = self::target($db, $kind, $id, true); // Atribui um valor à variável PHP $record.
            // Detalhe DevIN: Cancela se o registro desapareceu ou seu título mudou desde a proposta original.
            if ($record === null // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Detalhamento DevIN: Comparação resistente a diferenças de tempo, usada para verificar segredo/token sem exposição.
                // Detalhe DevIN: Compara hashes ou segredos sem diferenças de tempo evitáveis.
                || !hash_equals((string) $pending['title_hash'], hash('sha256', $record['title']))) { // Executa operação criptográfica de senha ou comparação protegida.
                throw new DomainException('Registro alterado ou indisponível. Faça nova consulta.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            // Detalhe DevIN: Remove somente uma linha da tabela autorizada e do ID confirmado; vínculos do banco ainda podem impedir a operação.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare("DELETE FROM {$table} WHERE {$primary}=?"); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $affected = $stmt->affected_rows; // Atribui um valor à variável PHP $affected.
            $stmt->close(); // Continua expressão ou bloco pertencente a função execute.
            // Detalhe DevIN: Exige exatamente uma linha afetada; zero linhas implica operação não concluída, que é revertida.
            if ($affected !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Não foi possível excluir o registro selecionado.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            // Detalhe DevIN: Prepara o evento de auditoria na mesma transação, com ADM, alvo e tipo da operação executada.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'INSERT INTO jarvis_moderation_audit ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . '(admin_id,target_type,target_id,action_code) VALUES (?,?,?,?)' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $action = 'deleted'; // Atribui um valor à variável PHP $action.
            $stmt->bind_param('isis', $admin, $kind, $id, $action); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função execute.
            // Detalhe DevIN: Confirma a transação apenas após exclusão e auditoria terem sido concluídas corretamente.
            // Detalhamento DevIN: Confirmação transacional: só persiste o conjunto de alterações depois da sequência anterior concluir.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função execute.
            return ['success' => true, 'message' => 'Registro excluído após confirmação do administrador.', // Retorna ou produz resultado da função, conforme a expressão informada.
                'record' => $record]; // Declara ou continua um valor literal usado pela instrução em andamento.
        } catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhe DevIN: Qualquer erro desfaz alterações não confirmadas para preservar consistência entre os dados e o histórico.
            // Detalhamento DevIN: Reversão transacional: restaura o estado do banco quando uma etapa falha.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função execute.
            throw $error; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
