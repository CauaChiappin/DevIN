<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/Jarvis/JarvisAdminActions.php
 * Finalidade: preparar, revisar e entregar mensagens aprovadas.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


/**
 * MÓDULO DEVIN — JARVIS ADMIN ACTIONS.
 * Responsabilidade: parte do subsistema de orquestração das ferramentas e respostas do JARVIS para administradores.
 * Leia os métodos abaixo em sequência: entrada validada -> processamento ->
 * resposta ao chamador. Comentários detalhados descrevem decisões, limites
 * e efeitos colaterais; os comentários gerados por linha foram preservados.
 * Atenção: chamadas de banco e ações administrativas exigem autorização no
 * endpoint controlador; métodos isolados não constituem permissão para a IA.
 */


require_once __DIR__ . '/JarvisAdminRecords.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../ChatStorage.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Trilhas de auditoria append-only no aplicativo. Nunca registrar texto da
 * mensagem, prompts, email, CPF, senha, token ou conteúdo de denúncia.
 */
final class JarvisAdminActivity // Declara o tipo JarvisAdminActivity e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Relação autorizada de eventos de auditoria: não permite que texto livre da IA seja gravado como um tipo arbitrário de evento.
    private const EVENTS = [ // Define membro, visibilidade ou método de uma classe.
        'search','inspect','analysis','draft_generated','draft_manual', // Declara ou continua um valor literal usado pela instrução em andamento.
        'draft_revised','message_sent','message_failed','draft_cancelled','action_denied' // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
    // Detalhe DevIN: Registra quem solicitou e qual ação ocorreu, sem armazenar senhas, corpo da mensagem, prompts nem dados privados.
    // Detalhamento DevIN: registra auditoria a operação «log» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método log: registra evidências para acompanhamento no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function log(mysqli $db, int $admin, string $origin, string $event, // Declara função/método log, com seus parâmetros e comportamento.
        string $status, string $targetType='none', ?int $targetId=null, string $detail=''): void // Continua expressão ou bloco pertencente a função log.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($admin < 1 || !in_array($origin,['ai','admin','system'],true) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || !in_array($event,self::EVENTS,true) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || !in_array($status,['success','failure','denied'],true) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || preg_match('/^[a-z0-9_-]{0,60}$/D',$detail)!==1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || preg_match('/^[a-z0-9_-]{1,24}$/D',$targetType)!==1) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Evento de auditoria inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt=$db->prepare('INSERT INTO jarvis_action_events ' // Prepara, parametriza ou executa operação SQL por interface do banco.
            . '(admin_id,origin,event_name,status,target_type,target_id,detail_code) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'VALUES (?,?,?,?,?,?,?)'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $stmt->bind_param('issssis',$admin,$origin,$event,$status,$targetType,$targetId,$detail); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função log.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhamento DevIN: centraliza a operação «latest» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método latest: encapsula uma responsabilidade reutilizável do módulo no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function latest(mysqli $db, int $admin): array // Declara função/método latest, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt=$db->prepare( // Prepara, parametriza ou executa operação SQL por interface do banco.
            'SELECT id,origin,event_name,status,target_type,target_id,detail_code,created_at ' // Declara ou continua um valor literal usado pela instrução em andamento.
            . 'FROM jarvis_action_events WHERE admin_id=? ORDER BY id DESC LIMIT 80' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->bind_param('i',$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função latest.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * Painel de fiscalização: qualquer um dos quatro ADMs pode verificar
     * o que foi registrado pela IA e o que foi aprovado por outros ADMs.
     * O log omite o texto e os dados privados do destinatário.
     */
    // Detalhe DevIN: Exibe trilha de auditoria limitada a administradores autenticados, sem expor conteúdo das mensagens.
    // Detalhamento DevIN: centraliza a operação «latestAll» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método latestAll: encapsula uma responsabilidade reutilizável do módulo no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function latestAll(mysqli $db): array // Declara função/método latestAll, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $result=$db->query('SELECT id,admin_id,origin,event_name,status,' // Executa ou lê resultados de uma consulta ao banco.
            . 'target_type,target_id,detail_code,created_at ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'FROM jarvis_action_events ORDER BY id DESC LIMIT 100'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        return $result->fetch_all(MYSQLI_ASSOC); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/**
 * IA só pode REDIGIR. A entrega oficial exige uma ação POST separada do ADM,
 * revisão do texto/identidade, CSRF e confirmação adicional na interface.
 * Sem operações de suspensão, exclusão, banimento ou envio em massa.
 */
final class JarvisPlatformOutbox // Declara o tipo JarvisPlatformOutbox e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Detalhe DevIN: Máximo de mensagens aprovadas por administrador na janela de 24 horas, limitando uso indevido da funcionalidade.
    public const MAX_DAILY = 15; // Define membro, visibilidade ou método de uma classe.
    // Detalhe DevIN: Máximo de mensagens para a mesma pessoa ou empresa em 24 horas; reduz insistência e spam.
    public const MAX_PER_RECIPIENT = 2; // Define membro, visibilidade ou método de uma classe.

    // Detalhe DevIN: Verifica o corpo do rascunho antes de gravar ou enviar, bloqueando texto vazio, excessivo e padrões de solicitação de segredos.
    // Detalhamento DevIN: valida a operação «validateMessage» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método validateMessage: verifica condições antes de liberar o próximo passo no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function validateMessage(string $message): string // Declara função/método validateMessage, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $message=trim($message); // Atribui um valor à variável PHP $message.
        // Detalhe DevIN: Rejeita mensagens maiores que 1200 caracteres, contendo links, ou instruções para revelar senhas, tokens e CPF.
        if ($message==='' || mb_strlen($message,'UTF-8')>1200 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || preg_match('/https?:\/\/|www\./iu',$message) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || preg_match('/(?:informe|envie|compartilhe|digite|revele)\s+(?:sua?|seus?)\s+(?:senha|token|c[oó]digo|cpf)/iu',$message)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException( // Interrompe o fluxo atual levantando exceção ou erro.
                'Mensagem inválida. Não inclua links nem solicite senhas, tokens ou documentos.' // Declara ou continua um valor literal usado pela instrução em andamento.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $message; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: A criação adiciona um item com status draft ao outbox e registra auditoria; não envia nenhuma notificação ao destinatário.
    // Detalhamento DevIN: cria a operação «create» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método create: cria registros após checagem da entrada no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function create(mysqli $db, int $admin, string $type, int $recipient, // Declara função/método create, com seus parâmetros e comportamento.
        string $message, string $source): array // Continua expressão ou bloco pertencente a função create.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!in_array($source,['ai','admin'],true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Origem inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhe DevIN: Consulta novamente o destinatário por ID para impedir que a interface invente uma conta ou nome.
        $target=JarvisAdminRecords::recipient($db,$type,$recipient); // Atribui um valor à variável PHP $target.
        if (!$target) throw new InvalidArgumentException('Destinatário não encontrado.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $message=self::validateMessage($message); // Atribui um valor à variável PHP $message.
        // Detalhe DevIN: Grava rascunho e auditoria numa mesma transação, evitando mensagem sem rastreabilidade.
        // Detalhamento DevIN: Início de transação: alterações relacionadas precisam ser confirmadas juntas ou desfeitas em caso de erro.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função create.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt=$db->prepare('INSERT INTO jarvis_platform_outbox ' // Prepara, parametriza ou executa operação SQL por interface do banco.
                . '(admin_id,recipient_type,recipient_id,body,source,status) ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . "VALUES (?,?,?,?,?,'draft')"); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            $stmt->bind_param('isiss',$admin,$type,$recipient,$message,$source); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $id=(int)$db->insert_id; // Atribui um valor à variável PHP $id.
            $stmt->close(); // Continua expressão ou bloco pertencente a função create.
            JarvisAdminActivity::log($db,$admin,$source,$source==='ai'?'draft_generated':'draft_manual', // Continua expressão ou bloco pertencente a função create.
                'success',$type,$recipient); // Declara ou continua um valor literal usado pela instrução em andamento.
            // Detalhamento DevIN: Confirmação transacional: só persiste o conjunto de alterações depois da sequência anterior concluir.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função create.
            return ['id'=>$id,'recipient'=>$target,'body'=>$message,'status'=>'draft','source'=>$source]; // Retorna ou produz resultado da função, conforme a expressão informada.
        } catch(Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhamento DevIN: Reversão transacional: restaura o estado do banco quando uma etapa falha.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função create.
            throw $error; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Lista apenas os rascunhos vinculados ao ADM que está consultando; ele não pode operar rascunhos alheios por ID.
    // Detalhamento DevIN: lista a operação «listOwn» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método listOwn: consulta e organiza dados sem presumir que o resultado seja único no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function listOwn(mysqli $db, int $admin): array // Declara função/método listOwn, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt=$db->prepare('SELECT id,recipient_type,recipient_id,body,source,status,' // Prepara, parametriza ou executa operação SQL por interface do banco.
            . 'created_at,sent_at,approved_by FROM jarvis_platform_outbox ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            . 'WHERE admin_id=? ORDER BY id DESC LIMIT 40'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $stmt->bind_param('i',$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função listOwn.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Permite editar somente um rascunho ainda não enviado e pertencente ao administrador autenticado.
    // Detalhamento DevIN: centraliza a operação «revise» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método revise: modifica apenas os dados previstos pela operação no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function revise(mysqli $db,int $admin,int $id,string $message): void // Declara função/método revise, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $message=self::validateMessage($message); // Atribui um valor à variável PHP $message.
        // Detalhamento DevIN: Início de transação: alterações relacionadas precisam ser confirmadas juntas ou desfeitas em caso de erro.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função revise.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt=$db->prepare('SELECT recipient_type,recipient_id,status FROM jarvis_platform_outbox ' // Prepara, parametriza ou executa operação SQL por interface do banco.
                . 'WHERE id=? AND admin_id=? FOR UPDATE'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            $stmt->bind_param('ii',$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $row=$stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função revise.
            if (!$row || $row['status']!=='draft') throw new DomainException('Rascunho indisponível.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt=$db->prepare('UPDATE jarvis_platform_outbox SET body=? WHERE id=? AND admin_id=?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('sii',$message,$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função revise.
            JarvisAdminActivity::log($db,$admin,'admin','draft_revised','success', // Continua expressão ou bloco pertencente a função revise.
                $row['recipient_type'],(int)$row['recipient_id']); // Continua expressão ou bloco pertencente a função revise.
            // Detalhamento DevIN: Confirmação transacional: só persiste o conjunto de alterações depois da sequência anterior concluir.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função revise.
        } catch(Throwable $e) { // Captura exceção ou erro para tratar a falha de execução.
            // Detalhamento DevIN: Reversão transacional: restaura o estado do banco quando uma etapa falha.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            $db->rollback(); // Continua expressão ou bloco pertencente a função revise.
            throw $e; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Permite cancelar um rascunho ou envio falho sem tentar apagar mensagens que já foram entregues.
    // Detalhamento DevIN: avalia permissão a operação «cancel» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método cancel: verifica condições antes de liberar o próximo passo no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function cancel(mysqli $db,int $admin,int $id): void // Declara função/método cancel, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Detalhamento DevIN: Início de transação: alterações relacionadas precisam ser confirmadas juntas ou desfeitas em caso de erro.
        // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função cancel.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt=$db->prepare("SELECT recipient_type,recipient_id,status FROM jarvis_platform_outbox " // Prepara, parametriza ou executa operação SQL por interface do banco.
                . "WHERE id=? AND admin_id=? FOR UPDATE"); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            $stmt->bind_param('ii',$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $row=$stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função cancel.
            if (!$row || !in_array($row['status'],['draft','failed'],true)) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('Rascunho indisponível.'); // Interrompe o fluxo atual levantando exceção ou erro.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt=$db->prepare("UPDATE jarvis_platform_outbox SET status='cancelled' WHERE id=? AND admin_id=?"); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('ii',$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função cancel.
            JarvisAdminActivity::log($db,$admin,'admin','draft_cancelled','success', // Continua expressão ou bloco pertencente a função cancel.
                $row['recipient_type'],(int)$row['recipient_id']); // Continua expressão ou bloco pertencente a função cancel.
            // Detalhamento DevIN: Confirmação transacional: só persiste o conjunto de alterações depois da sequência anterior concluir.
            // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
            $db->commit(); // Continua expressão ou bloco pertencente a função cancel.
        // Detalhamento DevIN: Reversão transacional: restaura o estado do banco quando uma etapa falha.
        // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
        } catch(Throwable $e) {$db->rollback();throw $e;} // Captura exceção ou erro para tratar a falha de execução.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * Identificador do outbox vira chave de evento única no ChatStorage.
     * Se o salvamento do status falhar após a entrega, repetir o POST com
     * aprovação explícita não duplica a notificação.
     */
    // Detalhe DevIN: Entrega exige rascunho existente, identidade válida, aprovação humana e confirmação separada no endpoint administrativo.
    // Detalhamento DevIN: envia a operação «send» no contexto de orquestração das ferramentas e respostas do JARVIS para administradores; os argumentos recebidos definem o alvo ou os dados processados, e o retorno/erro sinaliza o resultado ao chamador.
    // Entrada e saída: confira a assinatura abaixo; falhas devem ser tratadas pelo controlador que chamou esta rotina.
    // Detalhe DevIN: Método send: coordena entrega, limite de uso e tratamento de falhas no contexto de preparar, revisar e entregar mensagens aprovadas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    public static function send(mysqli $db,int $admin,int $id): void // Declara função/método send, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($id<1 || $admin<1) throw new InvalidArgumentException('Solicitação inválida.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // Detalhe DevIN: Nomeia bloqueio MySQL por ADM para evitar dois envios simultâneos da mesma conta administrativa.
        $name='jarvis_send_'.$admin; // Atribui um valor à variável PHP $name.
        // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt=$db->prepare('SELECT GET_LOCK(?,3) AS granted'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('s',$name); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $locked=(int)$stmt->get_result()->fetch_assoc()['granted']===1; // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função send.
        // Detalhe DevIN: Se o bloqueio não foi obtido, interrompe o envio para evitar concorrência e duplicações.
        if (!$locked) throw new RuntimeException('O envio está ocupado. Tente novamente.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            // Detalhamento DevIN: Início de transação: alterações relacionadas precisam ser confirmadas juntas ou desfeitas em caso de erro.
            // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
            $db->begin_transaction(); // Continua expressão ou bloco pertencente a função send.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
                // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                $stmt=$db->prepare('SELECT recipient_type,recipient_id,body,status FROM jarvis_platform_outbox ' // Prepara, parametriza ou executa operação SQL por interface do banco.
                    . 'WHERE id=? AND admin_id=? FOR UPDATE'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                $stmt->bind_param('ii',$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $row=$stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função send.
                // Detalhe DevIN: Proíbe reenviar automaticamente um item que já saiu do estado draft/failed; reduz mensagens duplicadas.
                if (!$row || !in_array($row['status'],['draft','failed'],true)) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new DomainException('Rascunho indisponível ou já enviado.'); // Interrompe o fluxo atual levantando exceção ou erro.
                // Detalhe DevIN: Revalida a existência do destinatário imediatamente antes da entrega, pois o cadastro pode ter sido removido.
                $target=JarvisAdminRecords::recipient($db,$row['recipient_type'],(int)$row['recipient_id']); // Atribui um valor à variável PHP $target.
                if (!$target) throw new DomainException('Destinatário indisponível.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                self::validateMessage($row['body']); // Continua expressão ou bloco pertencente a função send.

                // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
                // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                $stmt=$db->prepare('SELECT COUNT(*) FROM jarvis_platform_outbox WHERE admin_id=? ' // Prepara, parametriza ou executa operação SQL por interface do banco.
                    . "AND status IN ('sent','sending') AND " // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    . 'COALESCE(sent_at,reviewed_at)>=UTC_TIMESTAMP()-INTERVAL 1 DAY'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                $stmt->bind_param('i',$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                // Detalhe DevIN: Conta envios efetivos ou em andamento nas últimas 24 horas para aplicar o limite por ADM.
                $daily=(int)$stmt->get_result()->fetch_row()[0]; // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função send.
                // Detalhe DevIN: Rejeita o envio quando o ADM atingiu o limite estabelecido para esta janela de tempo.
                if ($daily>=self::MAX_DAILY) throw new DomainException('Limite diário de envios atingido.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
                // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                $stmt=$db->prepare('SELECT COUNT(*) FROM jarvis_platform_outbox ' // Prepara, parametriza ou executa operação SQL por interface do banco.
                    . "WHERE recipient_type=? AND recipient_id=? AND status IN ('sent','sending') " // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    . 'AND COALESCE(sent_at,reviewed_at)>=UTC_TIMESTAMP()-INTERVAL 1 DAY'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                $stmt->bind_param('si',$row['recipient_type'],$row['recipient_id']); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                // Detalhe DevIN: Conta as notificações recentes para este mesmo destinatário independentemente do ADM que as iniciou.
                $perRecipient=(int)$stmt->get_result()->fetch_row()[0]; // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função send.
                // Detalhe DevIN: Rejeita mensagens excessivas para a mesma conta, limitando insistência de contato.
                if ($perRecipient>=self::MAX_PER_RECIPIENT) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new DomainException('Limite de mensagens para este destinatário atingido.'); // Interrompe o fluxo atual levantando exceção ou erro.

                // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
                // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                $stmt=$db->prepare("UPDATE jarvis_platform_outbox SET status='sending', " // Prepara, parametriza ou executa operação SQL por interface do banco.
                    . "reviewed_at=UTC_TIMESTAMP(6),approved_by=?,last_error_code=NULL " // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    . "WHERE id=? AND admin_id=?"); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                $stmt->bind_param('iii',$admin,$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função send.
                // Detalhamento DevIN: Confirmação transacional: só persiste o conjunto de alterações depois da sequência anterior concluir.
                // Detalhe DevIN: Confirma alterações realizadas no mesmo contexto transacional.
                $db->commit(); // Continua expressão ou bloco pertencente a função send.
            // Detalhamento DevIN: Reversão transacional: restaura o estado do banco quando uma etapa falha.
            // Detalhe DevIN: Desfaz alterações ainda não confirmadas quando ocorre falha.
            } catch(Throwable $error) {$db->rollback();throw $error;} // Captura exceção ou erro para tratar a falha de execução.

            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                appendPlatformChatNotification( // Continua expressão ou bloco pertencente a função send.
                    'jarvis-platform-message:'.$id, // Declara ou continua um valor literal usado pela instrução em andamento.
                    $row['recipient_type'],(int)$row['recipient_id'],$row['body'] // Continua expressão ou bloco pertencente a função send.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } catch(Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
                // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
                // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                $stmt=$db->prepare("UPDATE jarvis_platform_outbox SET status='failed'," // Prepara, parametriza ou executa operação SQL por interface do banco.
                    . "last_error_code='storage' WHERE id=? AND admin_id=? AND status='sending'"); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                $stmt->bind_param('ii',$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função send.
                JarvisAdminActivity::log($db,$admin,'system','message_failed','failure', // Continua expressão ou bloco pertencente a função send.
                    $row['recipient_type'],(int)$row['recipient_id'],'delivery'); // Continua expressão ou bloco pertencente a função send.
                throw new RuntimeException('Não foi possível entregar a mensagem.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            // Detalhamento DevIN: Início de transação: alterações relacionadas precisam ser confirmadas juntas ou desfeitas em caso de erro.
            // Detalhe DevIN: Inicia uma transação para manter alterações relacionadas consistentes.
            $db->begin_transaction(); // Continua expressão ou bloco pertencente a função send.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
                // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
                $stmt=$db->prepare("UPDATE jarvis_platform_outbox SET status='sent'," // Prepara, parametriza ou executa operação SQL por interface do banco.
                    . "sent_at=UTC_TIMESTAMP(6),last_error_code=NULL " // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    . "WHERE id=? AND admin_id=? AND status='sending'"); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                $stmt->bind_param('ii',$id,$admin); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função send.
                JarvisAdminActivity::log($db,$admin,'admin','message_sent','success', // Continua expressão ou bloco pertencente a função send.
                    $row['recipient_type'],(int)$row['recipient_id']); // Continua expressão ou bloco pertencente a função send.
                // Detalhamento DevIN: Confirmação transacional: só persiste o conjunto de alterações depois da sequência anterior concluir.
                $db->commit(); // Continua expressão ou bloco pertencente a função send.
            // Detalhamento DevIN: Reversão transacional: restaura o estado do banco quando uma etapa falha.
            } catch(Throwable $error) {$db->rollback();throw $error;} // Captura exceção ou erro para tratar a falha de execução.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            // Detalhamento DevIN: SQL parametrizado: os dados variáveis devem ser vinculados por bind_param, impedindo SQL arbitrário.
            $stmt=$db->prepare('SELECT RELEASE_LOCK(?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('s',$name); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função send.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
