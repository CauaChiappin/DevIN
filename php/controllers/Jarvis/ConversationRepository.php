<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Jarvis/ConversationRepository.php
 * Finalidade: conversation repository.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * MÓDULO DEVIN — CONVERSATION REPOSITORY.
 * Responsabilidade: parte do subsistema de orquestração das ferramentas e respostas do JARVIS para administradores.
 * Leia os métodos abaixo em sequência: entrada validada -> processamento ->
 * resposta ao chamador. Comentários detalhados descrevem decisões, limites
 * e efeitos colaterais; os comentários gerados por linha foram preservados.
 * Atenção: chamadas de banco e ações administrativas exigem autorização no
 * endpoint controlador; métodos isolados não constituem permissão para a IA.
 */


final class ConversationRepository // Declara o tipo ConversationRepository e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhamento DevIN: cria a operação «create» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método create: cria registros após checagem da entrada no contexto de conversation repository. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function create(mysqli $db, int $adminId, string $title = 'Nova conversa'): int // Declara função/método create, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $title = mb_substr(trim($title), 0, 150, 'UTF-8') ?: 'Nova conversa'; // Atribui um valor à variável PHP $title.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare('INSERT INTO jarvis_conversations (admin_id, title) VALUES (?, ?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('is', $adminId, $title); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $id = (int) $db->insert_id; // Atribui um valor à variável PHP $id.
        $stmt->close(); // Continua expressão ou bloco pertencente a função create.
        return $id; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhamento DevIN: centraliza a operação «belongsTo» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método belongsTo: encapsula uma responsabilidade reutilizável do módulo no contexto de conversation repository. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function belongsTo(mysqli $db, int $adminId, int $id): bool // Declara função/método belongsTo, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($id <= 0) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare('SELECT id FROM jarvis_conversations WHERE id = ? AND admin_id = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('ii', $id, $adminId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $found = $stmt->get_result()->fetch_row() !== null; // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função belongsTo.
        return $found; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhamento DevIN: centraliza a operação «latest» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método latest: encapsula uma responsabilidade reutilizável do módulo no contexto de conversation repository. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function latest(mysqli $db, int $adminId, int $id): array // Declara função/método latest, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::belongsTo($db, $adminId, $id)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Conversa não encontrada.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare('SELECT role, content FROM jarvis_messages WHERE conversation_id = ? ORDER BY id DESC LIMIT 100'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função latest.
        return array_reverse($items); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhamento DevIN: centraliza a operação «append» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método append: encapsula uma responsabilidade reutilizável do módulo no contexto de conversation repository. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function append(mysqli $db, int $id, string $role, string $content): void // Declara função/método append, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!in_array($role, ['user', 'assistant'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Papel de mensagem inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare('INSERT INTO jarvis_messages (conversation_id, role, content) VALUES (?, ?, ?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('iss', $id, $role, $content); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função append.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $update = $db->prepare('UPDATE jarvis_conversations SET updated_at = NOW() WHERE id = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $update->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $update->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $update->close(); // Continua expressão ou bloco pertencente a função append.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhamento DevIN: lista a operação «list» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método list: consulta e organiza dados sem presumir que o resultado seja único no contexto de conversation repository. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function list(mysqli $db, int $adminId, string $query): array // Declara função/método list, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $query = mb_substr(trim($query), 0, 80, 'UTF-8'); // Atribui um valor à variável PHP $query.
        if ($query === '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare('SELECT id, title, updated_at FROM jarvis_conversations WHERE admin_id = ? ORDER BY updated_at DESC, id DESC LIMIT 100'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('i', $adminId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        } else { // Define ramo alternativo para condição anterior.
            // Pesquisa por termos individuais; não exige coincidência da frase inteira.
            // Não é busca semântica e não garante correção de erros de digitação.
            $tokens = array_slice(preg_split('/\s+/u', $query) ?: [], 0, 4); // Atribui um valor à variável PHP $tokens.
            $terms = []; // Atribui um valor à variável PHP $terms.
            foreach ($tokens as $token) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                if (mb_strlen($token, 'UTF-8') > 1) $terms[] = '%' . $token . '%'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!$terms) $terms = ['%' . $query . '%']; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $clauses = []; // Atribui um valor à variável PHP $clauses.
            $types = 'i'; // Atribui um valor à variável PHP $types.
            $params = [$adminId]; // Atribui um valor à variável PHP $params.
            foreach ($terms as $term) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $clauses[] = '(c.title LIKE ? OR EXISTS (SELECT 1 FROM jarvis_messages m WHERE m.conversation_id = c.id AND m.content LIKE ?))'; // Atribui propriedade, resultado ou associação de chave e valor.
                $types .= 'ss'; // Continua expressão ou bloco pertencente a função list.
                $params[] = $term; // Atribui propriedade, resultado ou associação de chave e valor.
                $params[] = $term; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $sql = 'SELECT c.id, c.title, c.updated_at FROM jarvis_conversations c WHERE c.admin_id = ? AND (' // Atribui um valor à variável PHP $sql.
                . implode(' OR ', $clauses) . ') ORDER BY c.updated_at DESC, c.id DESC LIMIT 25'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare($sql); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param($types, ...$params); // Prepara, parametriza ou executa operação SQL por interface do banco.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função list.
        return $data; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhamento DevIN: remove a operação «delete» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método delete: trata remoção sujeita às permissões e integridade do banco no contexto de conversation repository. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function delete(mysqli $db, int $adminId, int $id): bool // Declara função/método delete, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare('DELETE FROM jarvis_conversations WHERE id = ? AND admin_id = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('ii', $id, $adminId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $deleted = $stmt->affected_rows === 1; // Atribui um valor à variável PHP $deleted.
        $stmt->close(); // Continua expressão ou bloco pertencente a função delete.
        return $deleted; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
