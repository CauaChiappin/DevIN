<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Security/AdminRolePolicy.php
 * Finalidade: avaliar níveis de acesso dos administradores.
 * Domínio: controle de acesso.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * Controle de permissões explícito no servidor. Nunca usar cargo ou id
 * recebidos do navegador/IA. Sem a migração ou papel válido: acesso negado.
 * Ativação separada do Token 2, somente após cadastrar os quatro ADMs.
 */
final class AdminRolePolicy // Declara o tipo AdminRolePolicy e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    private const PERMISSIONS = [ // Define membro, visibilidade ou método de uma classe.
        'consulta' => [], // Declara ou continua um valor literal usado pela instrução em andamento.
        'moderacao' => ['resolve_job_report', 'resolve_profile_report', 'admin_delete_vaga', // Declara ou continua um valor literal usado pela instrução em andamento.
            'jarvis_draft', 'jarvis_analyze'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'gestao' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
            'resolve_job_report', 'resolve_profile_report', // Declara ou continua um valor literal usado pela instrução em andamento.
            'admin_delete_vaga', 'admin_delete_pessoa', 'admin_delete_empresa', // Declara ou continua um valor literal usado pela instrução em andamento.
            'update_settings', 'delete_account', 'jarvis_draft', 'jarvis_analyze', 'jarvis_send', // Declara ou continua um valor literal usado pela instrução em andamento.
        ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Detalhe DevIN: Método enabled: encapsula uma responsabilidade reutilizável do módulo no contexto de avaliar níveis de acesso dos administradores. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function enabled(): bool // Declara função/método enabled, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return (string) ($_ENV['DEVIN_ADMIN_RBAC_ENABLED'] // Retorna ou produz resultado da função, conforme a expressão informada.
            ?? $_SERVER['DEVIN_ADMIN_RBAC_ENABLED'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ?? getenv('DEVIN_ADMIN_RBAC_ENABLED') ?: '0') === '1'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método can: verifica condições antes de liberar o próximo passo no contexto de avaliar níveis de acesso dos administradores. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function can(string $role, string $action): bool // Declara função/método can, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($action === 'update_profile') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return array_key_exists($role, self::PERMISSIONS); // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return in_array($action, self::PERMISSIONS[$role] ?? [], true); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método requireAction: verifica condições antes de liberar o próximo passo no contexto de avaliar níveis de acesso dos administradores. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function requireAction(mysqli $db, int $adminId, string $action): void // Declara função/método requireAction, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!self::enabled()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($adminId <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Administrador não autorizado.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $db->prepare('SELECT nivel_permissao FROM administrador WHERE id_administrador = ? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $adminId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $row = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função requireAction.
        if (!is_array($row) || !self::can((string) ($row['nivel_permissao'] ?? ''), $action)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Seu nível administrativo não permite esta operação.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
