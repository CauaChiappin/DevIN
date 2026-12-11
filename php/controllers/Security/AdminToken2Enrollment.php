<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Security/AdminToken2Enrollment.php
 * Finalidade: cadastrar e alterar segredos de administrador.
 * Domínio: controle de acesso.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/AdminStepUp.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/AdminToken2Hasher.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Token 2 permanente, cadastrado SOMENTE pelo próprio ADM autenticado.
 * O primeiro cadastro exige Token 1; toda troca exige Token 1 + Token 2 atual.
 * Não são usados códigos temporários ou dados de terceiros fornecidos no POST.
 */
final class AdminToken2Enrollment // Declara o tipo AdminToken2Enrollment e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    /**
     * Libera o cadastro somente para uma sessão ADM válida cuja conta ainda
     * existe na tabela administrativa. Não confiar apenas em usuario_tipo na
     * sessão nem aceitar IDs informados por GET ou POST.
     */
    // Detalhe DevIN: Método requireVerifiedAdminAccount: verifica condições antes de liberar o próximo passo no contexto de cadastrar e alterar segredos de administrador. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function requireVerifiedAdminAccount(): int // Declara função/método requireVerifiedAdminAccount, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $id = AdminStepUp::adminId(); // verifica login, tipo e validade da sessão
        $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'SELECT senha_hash FROM administrador WHERE id_administrador = ? LIMIT 1' // Declara ou continua um valor literal usado pela instrução em andamento.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $account = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função requireVerifiedAdminAccount.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            $db->close(); // Continua expressão ou bloco pertencente a função requireVerifiedAdminAccount.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!is_array($account) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || !is_string($account['senha_hash'] ?? null) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || $account['senha_hash'] === '') { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new DomainException('Conta administrativa não autorizada.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $id; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método configured: encapsula uma responsabilidade reutilizável do módulo no contexto de cadastrar e alterar segredos de administrador. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function configured(): bool // Declara função/método configured, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $id = AdminStepUp::adminId(); // Atribui um valor à variável PHP $id.
        $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'SELECT token2_hash FROM administrador WHERE id_administrador = ? LIMIT 1' // Declara ou continua um valor literal usado pela instrução em andamento.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $row = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função configured.
            return is_array($row) && is_string($row['token2_hash']) // Retorna ou produz resultado da função, conforme a expressão informada.
                && $row['token2_hash'] !== ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            $db->close(); // Continua expressão ou bloco pertencente a função configured.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método limit: encapsula uma responsabilidade reutilizável do módulo no contexto de cadastrar e alterar segredos de administrador. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    private static function limit(int $id): void // Declara função/método limit, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $ip = RateLimiter::clientIp(); // Atribui um valor à variável PHP $ip.
        if (RateLimiter::consume('stepup:admin:' . $id, 8, 900) > 0 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || RateLimiter::consume('stepup:ip:' . $ip, 24, 900) > 0 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || RateLimiter::consume('stepup:enroll:' . $id, 6, 900) > 0) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new RuntimeException('Limite de tentativas excedido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método validateNewToken: verifica condições antes de liberar o próximo passo no contexto de cadastrar e alterar segredos de administrador. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function validateNewToken(string $newToken2, string $confirmation): void // Declara função/método validateNewToken, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Sem limite ARBITRÁRIO de caracteres. Teto técnico 64 KiB evita negação
        // de serviço por formulários imensos; a interface não impõe maxlength.
        if ($newToken2 !== $confirmation || $newToken2 === '' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || strlen($newToken2) > AdminToken2Hasher::MAX_INPUT_BYTES // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || preg_match('//u', $newToken2) !== 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || preg_match('/[\x00-\x1F\x7F]/', $newToken2) === 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || preg_match_all('/./us', $newToken2) < 12) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Token 2 inválido ou confirmação diferente.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * true: cadastrado ou alterado; false: verificação recusada.
     * Dados sensíveis nunca são gravados em logs nem devolvidos ao chamador.
     */
    // Detalhe DevIN: Método save: cria registros após checagem da entrada no contexto de cadastrar e alterar segredos de administrador. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function save( // Declara função/método save, com seus parâmetros e comportamento.
        string $token1, ?string $currentToken2, // Continua expressão ou bloco pertencente a função save.
        string $newToken2, string $confirmation // Continua expressão ou bloco pertencente a função save.
    ): bool { // Continua expressão ou bloco pertencente a função save.
        $id = self::requireVerifiedAdminAccount(); // Atribui um valor à variável PHP $id.
        self::validateNewToken($newToken2, $confirmation); // Continua expressão ou bloco pertencente a função save.
        if ($token1 === '' || strlen($token1) > 512) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        self::limit($id); // Continua expressão ou bloco pertencente a função save.

        $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
            $db->begin_transaction(); // Continua expressão ou bloco pertencente a função save.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'SELECT senha_hash, token2_hash FROM administrador ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'WHERE id_administrador = ? LIMIT 1 FOR UPDATE' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $account = $stmt->get_result()->fetch_assoc() ?: null; // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função save.

            if (!$account || !is_string($account['senha_hash']) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Detalhe DevIN: Valida uma senha contra o hash armazenado sem recuperar a senha original.
                || !password_verify($token1, $account['senha_hash']) // Executa operação criptográfica de senha ou comparação protegida.
                // Detalhe DevIN: Valida uma senha contra o hash armazenado sem recuperar a senha original.
                || password_verify($newToken2, $account['senha_hash'])) { // Executa operação criptográfica de senha ou comparação protegida.
                // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
                $db->rollback(); // Continua expressão ou bloco pertencente a função save.
                return false; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $hasPrevious = is_string($account['token2_hash']) // Atribui um valor à variável PHP $hasPrevious.
                && $account['token2_hash'] !== ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            if ($hasPrevious && ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $currentToken2 === null // Atribui um valor à variável PHP $currentToken2.
                || !AdminToken2Hasher::verify($currentToken2, $account['token2_hash']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || AdminToken2Hasher::verify($newToken2, $account['token2_hash']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            )) { // Continua expressão ou bloco pertencente a função save.
                // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
                $db->rollback(); // Continua expressão ou bloco pertencente a função save.
                return false; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            // Poucos ADMs: impedir reutilização da mesma chave por outro ADM.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'SELECT token2_hash FROM administrador WHERE id_administrador <> ? ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'AND token2_hash IS NOT NULL' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $others = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função save.
            foreach ($others as $other) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                if (AdminToken2Hasher::verify($newToken2, $other['token2_hash'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
                    $db->rollback(); // Continua expressão ou bloco pertencente a função save.
                    return false; // Retorna ou produz resultado da função, conforme a expressão informada.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $hash = AdminToken2Hasher::create($newToken2); // Atribui um valor à variável PHP $hash.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
                'UPDATE administrador SET token2_hash = ?, ' // Declara ou continua um valor literal usado pela instrução em andamento.
                . 'token2_version = token2_version + 1, ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . 'token2_configured_at = UTC_TIMESTAMP(6) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . 'WHERE id_administrador = ?' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->bind_param('si', $hash, $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função save.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função save.

            // As autorizações de site e IA desta sessão perdem validade agora;
            // outras sessões serão invalidadas pela mudança de versão/hash.
            AdminStepUp::clear(); // Continua expressão ou bloco pertencente a função save.
            RateLimiter::clear('stepup:admin:' . $id); // Continua expressão ou bloco pertencente a função save.
            RateLimiter::clear('stepup:enroll:' . $id); // Continua expressão ou bloco pertencente a função save.
            require_once __DIR__ . '/../Privacy/AuditService.php'; // Inclui dependência PHP necessária à execução do módulo.
            AuditService::tryRecord('admin_token2_enrolled', 'success', 'adm', $id); // Continua expressão ou bloco pertencente a função save.
            return true; // Retorna ou produz resultado da função, conforme a expressão informada.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função save.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            $db->close(); // Continua expressão ou bloco pertencente a função save.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
