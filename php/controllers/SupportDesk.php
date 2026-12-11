<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
require_once __DIR__ . '/SupportRepresentative.php'; // Inclui dependência PHP necessária à execução do módulo.

/**
 * Central de Suporte DevIN — persistência, validação e entrega.
 *
 * Segurança: o servidor determina identidade, nome e e-mail pela sessão e
 * pelo MySQL; nenhuma entrada do cliente concede privilégios de ADM.
 * O arquivo opcional nunca recebe nome executável nem URL pública.
 * Uma resposta é gravada antes de notificar; falhas de SMTP são registradas
 * separadamente para permitir uma nova tentativa sem duplicar a resposta.
 */
final class SupportSchemaMissingException extends RuntimeException {} // Declara o tipo SupportSchemaMissingException e inicia sua estrutura.
final class SupportDesk // Declara o tipo SupportDesk e inicia sua estrutura.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Limite solicitado: 20 MiB reais, validado no servidor além do HTML.
    public const MAX_ATTACHMENT_BYTES = 20 * 1024 * 1024; // Define membro, visibilidade ou método de uma classe.

    // Lista fechada: evita que a categoria se torne HTML arbitrário ou SQL.
    public const CATEGORIES = [ // Define membro, visibilidade ou método de uma classe.
        'erro' => 'Erro no site', 'duvida' => 'Dúvida', // Declara ou continua um valor literal usado pela instrução em andamento.
        'conta' => 'Conta e acesso', 'vaga' => 'Vagas e candidaturas', // Declara ou continua um valor literal usado pela instrução em andamento.
        'seguranca' => 'Segurança e privacidade', // Declara ou continua um valor literal usado pela instrução em andamento.
        'sugestao' => 'Sugestão', 'outro' => 'Outros assuntos', // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Extensões e tipos reais identificados pelo Fileinfo; nunca aceitar PHP/HTML/SVG.
    private const FILE_TYPES = [ // Define membro, visibilidade ou método de uma classe.
        'pdf' => ['application/pdf'], 'png' => ['image/png'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'webp' => ['image/webp'], 'txt' => ['text/plain'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'log' => ['text/plain'], 'docx' => ['application/zip', // Declara ou continua um valor literal usado pela instrução em andamento.
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'zip' => ['application/zip', 'application/x-zip-compressed'], // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Conexão deve ser disponibilizada pelo controlador autenticado.
    public static function requireSchema(mysqli $db): void // Declara função/método requireSchema, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $db->query('SELECT id FROM support_tickets LIMIT 0'); // Executa ou lê resultados de uma consulta ao banco.
            $db->query('SELECT id FROM support_replies LIMIT 0'); // Executa ou lê resultados de uma consulta ao banco.
        } catch (mysqli_sql_exception $error) { // Captura exceção ou erro para tratar a falha de execução.
            if ((int) $error->getCode() === 1146) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new SupportSchemaMissingException('Tabelas de suporte ausentes.', 0, $error); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            throw $error; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Obtém a identidade a partir da conta real; jamais confia no nome/e-mail do POST.
    private static function owner(mysqli $db, array $actor): array // Declara função/método owner, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $kind = (string) ($actor['tipo'] ?? ''); // Atribui um valor à variável PHP $kind.
        $id = (int) ($actor['id'] ?? 0); // Atribui um valor à variável PHP $id.
        if (!in_array($kind, ['pessoa','empresa'], true) || $id < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Somente pessoas e empresas podem abrir chamados.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $table = $kind === 'pessoa' ? 'pessoa' : 'empresa'; // Atribui um valor à variável PHP $table.
        $pk = $kind === 'pessoa' ? 'id_pessoa' : 'id_empresa'; // Atribui um valor à variável PHP $pk.
        $stmt = $db->prepare("SELECT nome,email FROM {$table} WHERE {$pk}=? LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $owner = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função owner.
        if (!$owner || !filter_var($owner['email'], FILTER_VALIDATE_EMAIL)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Conta sem endereço de e-mail válido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['type'=>$kind, 'id'=>$id, 'name'=>(string)$owner['nome'], 'email'=>(string)$owner['email']]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Diretório protegido por .htaccess: em produção, preferir caminho externo
    // ao public_html através de DEVIN_SUPPORT_STORAGE_DIR no .env privado.
    public static function storageDirectory(): string // Declara função/método storageDirectory, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $configured = $_ENV['DEVIN_SUPPORT_STORAGE_DIR'] // Atribui um valor à variável PHP $configured.
            ?? $_SERVER['DEVIN_SUPPORT_STORAGE_DIR'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ?? getenv('DEVIN_SUPPORT_STORAGE_DIR') ?: ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $folder = $configured !== '' // Atribui um valor à variável PHP $folder.
            ? (string) $configured // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : dirname(__DIR__, 2) . '/storage/support-attachments'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if (!is_dir($folder) && !mkdir($folder, 0700, true) && !is_dir($folder)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Não foi possível preparar a pasta protegida de anexos.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $real = realpath($folder); // Atribui um valor à variável PHP $real.
        if ($real === false || !is_writable($real)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('A pasta de anexos não pode ser utilizada.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Em Apache, nega qualquer acesso HTTP mesmo se a pasta for movida.
        $deny = $real . '/.htaccess'; // Atribui um valor à variável PHP $deny.
        if (!file_exists($deny)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            file_put_contents($deny, "Require all denied\n", LOCK_EX); // Continua expressão ou bloco pertencente a função storageDirectory.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return $real; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /**
     * Armazena somente tipos permitidos, com token aleatório sem extensão.
     * @return array{token:string,name:string,mime:string,bytes:int}|null
     */
    public static function upload(?array $file): ?array // Declara função/método upload, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!$file || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if ((int)$file['error'] !== UPLOAD_ERR_OK) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Falha no envio do anexo. Verifique o tamanho máximo do servidor.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $size = (int) ($file['size'] ?? 0); // Atribui um valor à variável PHP $size.
        $tmp = (string) ($file['tmp_name'] ?? ''); // Atribui um valor à variável PHP $tmp.
        if ($size < 1 || $size > self::MAX_ATTACHMENT_BYTES || !is_uploaded_file($tmp)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('O anexo deve ter até 20 MB e ser enviado pelo formulário.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $original = basename(str_replace('\\', '/', (string) ($file['name'] ?? ''))); // Atribui um valor à variável PHP $original.
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION)); // Atribui um valor à variável PHP $ext.
        if (!isset(self::FILE_TYPES[$ext])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Use PDF, imagem PNG/JPG/WEBP, TXT, LOG, DOCX ou ZIP.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp); // Atribui um valor à variável PHP $mime.
        if (!is_string($mime) || !in_array($mime, self::FILE_TYPES[$ext], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('O formato real do arquivo difere da extensão.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $token = bin2hex(random_bytes(24)); // Atribui um valor à variável PHP $token.
        $dest = self::storageDirectory() . '/' . $token; // Atribui um valor à variável PHP $dest.
        if (!move_uploaded_file($tmp, $dest)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Falha ao salvar o anexo em armazenamento protegido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        chmod($dest, 0600); // Continua expressão ou bloco pertencente a função upload.
        return [ // Retorna ou produz resultado da função, conforme a expressão informada.
            'token'=>$token, // Declara ou continua um valor literal usado pela instrução em andamento.
            'name'=>mb_substr($original, 0, 180, 'UTF-8'), // Declara ou continua um valor literal usado pela instrução em andamento.
            'mime'=>$mime, 'bytes'=>$size, // Declara ou continua um valor literal usado pela instrução em andamento.
        ]; // Finaliza expressão, lista, função ou bloco sintático.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Regras de formulário e antispam são aplicadas antes de criar um registro.
    public static function create(mysqli $db, array $actor, string $category, string $description, ?array $file): int // Declara função/método create, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::requireSchema($db); // Continua expressão ou bloco pertencente a função create.
        $owner = self::owner($db, $actor); // Atribui um valor à variável PHP $owner.
        $description = trim($description); // Atribui um valor à variável PHP $description.
        if (!array_key_exists($category, self::CATEGORIES)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Selecione uma categoria de suporte.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (mb_strlen($description, 'UTF-8') < 10 || mb_strlen($description, 'UTF-8') > 4000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Descreva sua solicitação entre 10 e 4.000 caracteres.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        // Limite por conta: até oito chamados em 24 horas e um a cada minuto.
        $stmt = $db->prepare('SELECT COUNT(*) AS total, MAX(created_at) AS last_at
            FROM support_tickets WHERE requester_type=? AND requester_id=?
            AND created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)'); // Continua expressão ou bloco pertencente a função create.
        $stmt->bind_param('si', $owner['type'], $owner['id']); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rate = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função create.
        if ((int)($rate['total'] ?? 0) >= 8 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || (!empty($rate['last_at']) && strtotime($rate['last_at']) > time()-60)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new DomainException('Limite de solicitações atingido. Tente novamente mais tarde.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $attachment = self::upload($file); // Atribui um valor à variável PHP $attachment.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $stmt = $db->prepare('INSERT INTO support_tickets (
                requester_type,requester_id,requester_name,requester_email,category,description,
                attachment_token,attachment_name,attachment_mime,attachment_bytes
            ) VALUES (?,?,?,?,?,?,?,?,?,?)'); // Continua expressão ou bloco pertencente a função create.
            $token = $attachment['token'] ?? null; // Atribui um valor à variável PHP $token.
            $filename = $attachment['name'] ?? null; // Atribui um valor à variável PHP $filename.
            $mime = $attachment['mime'] ?? null; // Atribui um valor à variável PHP $mime.
            $bytes = $attachment['bytes'] ?? null; // Atribui um valor à variável PHP $bytes.
            $stmt->bind_param('sisssssssi', // Prepara, parametriza ou executa operação SQL por interface do banco.
                $owner['type'], $owner['id'], $owner['name'], $owner['email'], // Continua expressão ou bloco pertencente a função create.
                $category, $description, $token, $filename, $mime, $bytes // Continua expressão ou bloco pertencente a função create.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $id = (int) $db->insert_id; // Atribui um valor à variável PHP $id.
            $stmt->close(); // Continua expressão ou bloco pertencente a função create.
            return $id; // Retorna ou produz resultado da função, conforme a expressão informada.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            // Não deixar arquivo órfão quando a escrita MySQL falhar.
            if ($attachment) @unlink(self::storageDirectory() . '/' . $attachment['token']); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Indicador leve para mostrar chamados abertos no menu do ADM.
    public static function countOpen(mysqli $db): int // Declara função/método countOpen, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::requireSchema($db); // Continua expressão ou bloco pertencente a função countOpen.
        $row = $db->query('SELECT COUNT(*) AS total FROM support_tickets WHERE status="aberto"') // Executa ou lê resultados de uma consulta ao banco.
            ->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        return (int) ($row['total'] ?? 0); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Lista de chamados visível aos ADMs, limitada para não sobrecarregar a página.
    public static function listAdmin(mysqli $db, ?int $adminId = null): array // Declara função/método listAdmin, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::requireSchema($db); // Continua expressão ou bloco pertencente a função listAdmin.
        return SupportRepresentative::listAdmin($db, $adminId); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Só retorna chamados da conta autenticada, mesmo que outros IDs sejam conhecidos.
    public static function listOwn(mysqli $db, array $actor): array // Declara função/método listOwn, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::requireSchema($db); // Continua expressão ou bloco pertencente a função listOwn.
        $owner = self::owner($db, $actor); // Atribui um valor à variável PHP $owner.
        $stmt = $db->prepare('SELECT id,category,description,status,attachment_name,
            created_at,updated_at FROM support_tickets
            WHERE requester_type=? AND requester_id=? ORDER BY id DESC LIMIT 60'); // Continua expressão ou bloco pertencente a função listOwn.
        $stmt->bind_param('si', $owner['type'], $owner['id']); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função listOwn.
        return $rows; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // A checagem de proprietário acontece antes de revelar descrição ou anexo.
    public static function detail(mysqli $db, int $ticketId, array $actor): array // Declara função/método detail, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::requireSchema($db); // Continua expressão ou bloco pertencente a função detail.
        if ($ticketId < 1) throw new InvalidArgumentException('Chamado inválido.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $stmt = $db->prepare('SELECT * FROM support_tickets WHERE id=? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $ticket = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função detail.
        if (!$ticket) throw new DomainException('Chamado não encontrado.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (($actor['tipo'] ?? '') !== 'adm' // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            && (!(in_array($actor['tipo'] ?? '', ['pessoa','empresa'], true)) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || $actor['tipo'] !== $ticket['requester_type'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || (int)$actor['id'] !== (int)$ticket['requester_id'])) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new DomainException('Você não tem permissão para consultar esse chamado.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt = $db->prepare('SELECT id,admin_id,message,created_at,chat_sent_at,email_sent_at
            FROM support_replies WHERE ticket_id=? ORDER BY id ASC'); // Continua expressão ou bloco pertencente a função detail.
        $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $replies = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função detail.
        // Token interno e caminhos do filesystem jamais são enviados ao navegador.
        if (($actor['tipo'] ?? '') === 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $ticket['assigned_to_me'] = (int) ($ticket['assigned_admin_id'] ?? 0) // Atribui propriedade, resultado ou associação de chave e valor.
                === (int) ($actor['id'] ?? 0); // Continua expressão ou bloco pertencente a função detail.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        unset($ticket['attachment_token']); // Continua expressão ou bloco pertencente a função detail.
        // ADMs podem ver a autoria de cada resposta, mas os usuários não.
        if (($actor['tipo'] ?? '') !== 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            unset($ticket['assigned_admin_id'], $ticket['assigned_at'], $ticket['assigned_to_me']); // Continua expressão ou bloco pertencente a função detail.
            foreach ($replies as &$reply) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                unset($reply['admin_id'], $reply['chat_sent_at'], $reply['email_sent_at']); // Continua expressão ou bloco pertencente a função detail.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            unset($reply); // Continua expressão ou bloco pertencente a função detail.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['ticket'=>$ticket, 'replies'=>$replies]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // A resposta é persistida em transação antes da entrega via e-mail e chat.
    public static function reply(mysqli $db, int $adminId, int $ticketId, string $message): array // Declara função/método reply, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::requireSchema($db); // Continua expressão ou bloco pertencente a função reply.
        if ($adminId < 1) throw new DomainException('Acesso administrativo obrigatório.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $message = trim($message); // Atribui um valor à variável PHP $message.
        if ($ticketId < 1 || mb_strlen($message, 'UTF-8') < 2 // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || mb_strlen($message, 'UTF-8') > 3000) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Escreva uma resposta entre 2 e 3.000 caracteres.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $db->begin_transaction(); // Continua expressão ou bloco pertencente a função reply.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $stmt = $db->prepare('SELECT * FROM support_tickets WHERE id=? FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $ticket = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função reply.
            if (!$ticket || $ticket['status'] === 'fechado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new DomainException('O chamado não existe ou já está fechado.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            SupportRepresentative::verifyOwnerOrClaim($db, $ticket, $adminId); // Continua expressão ou bloco pertencente a função reply.
            $stmt = $db->prepare('INSERT INTO support_replies(ticket_id,admin_id,message)
                VALUES (?,?,?)'); // Continua expressão ou bloco pertencente a função reply.
            $stmt->bind_param('iis', $ticketId, $adminId, $message); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $replyId = (int)$db->insert_id; // Atribui um valor à variável PHP $replyId.
            $stmt->close(); // Continua expressão ou bloco pertencente a função reply.
            $stmt = $db->prepare('UPDATE support_tickets SET status="respondido",
                updated_at=NOW() WHERE id=?'); // Atribui propriedade, resultado ou associação de chave e valor.
            $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função reply.
            $db->commit(); // Continua expressão ou bloco pertencente a função reply.
        } catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
            $db->rollback(); // Continua expressão ou bloco pertencente a função reply.
            throw $error; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['reply_id'=>$replyId] + self::notify($db, $replyId); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Entrega idempotente: o par ticket/reply dá uma chave única na caixa de mensagens.
    // O e-mail é uma tentativa isolada; falha SMTP não cancela a resposta já registrada.
    public static function notify(mysqli $db, int $replyId): array // Declara função/método notify, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt = $db->prepare('SELECT r.*,t.requester_type,t.requester_id,
            t.requester_name,t.requester_email FROM support_replies r
            JOIN support_tickets t ON t.id=r.ticket_id WHERE r.id=? LIMIT 1'); // Continua expressão ou bloco pertencente a função notify.
        $stmt->bind_param('i', $replyId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $row = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função notify.
        if (!$row) throw new DomainException('Resposta não localizada.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // Confere se o destinatário ainda possui conta ativa antes de notificá-lo.
        // A consulta atual prevalece sobre e-mails antigos do snapshot do chamado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $currentOwner = self::owner($db, [ // Atribui um valor à variável PHP $currentOwner.
                'tipo'=>(string)$row['requester_type'], 'id'=>(int)$row['requester_id'] // Declara ou continua um valor literal usado pela instrução em andamento.
            ]); // Finaliza expressão, lista, função ou bloco sintático.
        } catch (DomainException $error) { // Captura exceção ou erro para tratar a falha de execução.
            error_log('Suporte: destinatário inativo para resposta ' . $replyId); // Continua expressão ou bloco pertencente a função notify.
            return ['chat_sent'=>false,'email_sent'=>false]; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $chat = !empty($row['chat_sent_at']); // Atribui um valor à variável PHP $chat.
        $email = !empty($row['email_sent_at']); // Atribui um valor à variável PHP $email.
        if (!$chat) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                // O contato "sistema" aparece com o nome Suporte DevIN no chat.
                appendPlatformChatNotification( // Continua expressão ou bloco pertencente a função notify.
                    'support-reply:' . $replyId, // Declara ou continua um valor literal usado pela instrução em andamento.
                    (string)$row['requester_type'], // Continua expressão ou bloco pertencente a função notify.
                    (int)$row['requester_id'], // Continua expressão ou bloco pertencente a função notify.
                    "Suporte DevIN — resposta ao chamado #{$row['ticket_id']}:\n" . $row['message'] // Declara ou continua um valor literal usado pela instrução em andamento.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $db->query('UPDATE support_replies SET chat_sent_at=NOW()
                    WHERE id=' . (int)$replyId . ' AND chat_sent_at IS NULL'); // Continua expressão ou bloco pertencente a função notify.
                $chat = true; // Atribui um valor à variável PHP $chat.
            } catch (Throwable $error) { // Captura exceção ou erro para tratar a falha de execução.
                error_log('Suporte: entrega interna falhou para resposta ' . $replyId); // Continua expressão ou bloco pertencente a função notify.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!$email && (int)$row['email_attempts'] < 5) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Não incluir anexos no e-mail; enviar apenas resposta e ID do chamado.
            $safeName = htmlspecialchars((string)$row['requester_name'], ENT_QUOTES, 'UTF-8'); // Atribui um valor à variável PHP $safeName.
            $safeMessage = nl2br(htmlspecialchars((string)$row['message'], ENT_QUOTES, 'UTF-8')); // Atribui um valor à variável PHP $safeMessage.
            $body = '<p>Olá, ' . $safeName . '.</p><p>O <strong>Suporte DevIN</strong> respondeu ao seu chamado <strong>#' // Atribui um valor à variável PHP $body.
                . (int)$row['ticket_id'] . '</strong>:</p><blockquote>' . $safeMessage // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                . '</blockquote><p>A resposta também está disponível nas Mensagens e na Central de Suporte.</p>'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            // Reserva uma tentativa no banco: respostas entregues não devem ser reenviadas.
            $stmt = $db->prepare('UPDATE support_replies SET email_attempts=email_attempts+1, email_claimed_at=NOW()
                WHERE id=? AND email_sent_at IS NULL AND email_attempts<5
                    AND (email_claimed_at IS NULL
                        OR email_claimed_at < DATE_SUB(NOW(), INTERVAL 2 MINUTE))'); // Continua expressão ou bloco pertencente a função notify.
            $stmt->bind_param('i', $replyId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $reserved = $stmt->affected_rows === 1; // Atribui um valor à variável PHP $reserved.
            $stmt->close(); // Continua expressão ou bloco pertencente a função notify.
            if ($reserved && MailerHelper::enviar( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                (string)$currentOwner['email'], (string)$currentOwner['name'], // Continua expressão ou bloco pertencente a função notify.
                'Suporte DevIN — resposta ao chamado #' . $row['ticket_id'], $body // Declara ou continua um valor literal usado pela instrução em andamento.
            )) { // Continua expressão ou bloco pertencente a função notify.
                $stmt = $db->prepare('UPDATE support_replies SET email_sent_at=NOW(),
                    email_claimed_at=NULL WHERE id=?'); // Atribui propriedade, resultado ou associação de chave e valor.
                $stmt->bind_param('i', $replyId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função notify.
                $email = true; // Atribui um valor à variável PHP $email.
            } elseif ($reserved) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                // Somente a tentativa que reservou o envio pode liberá-la. para uma tentativa manual futura.
                $stmt = $db->prepare('UPDATE support_replies SET email_claimed_at=NULL
                    WHERE id=? AND email_sent_at IS NULL'); // Continua expressão ou bloco pertencente a função notify.
                $stmt->bind_param('i', $replyId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->close(); // Continua expressão ou bloco pertencente a função notify.
                error_log('Suporte: e-mail pendente para resposta ' . $replyId); // Continua expressão ou bloco pertencente a função notify.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['chat_sent'=>$chat, 'email_sent'=>$email]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Somente ADM pode encerrar; encerramento não apaga histórico nem anexos.
    public static function close(mysqli $db, int $ticketId): void // Declara função/método close, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($ticketId < 1) throw new InvalidArgumentException('Chamado inválido.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $stmt = $db->prepare('UPDATE support_tickets SET status="fechado", updated_at=NOW()
                WHERE id=? AND status<>"fechado" AND EXISTS
                (SELECT 1 FROM support_replies WHERE ticket_id=support_tickets.id)'); // Prepara, parametriza ou executa operação SQL por interface do banco. // Declara o tipo do e inicia sua estrutura.
        $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $changed = $stmt->affected_rows; // Atribui um valor à variável PHP $changed.
        $stmt->close(); // Continua expressão ou bloco pertencente a função close.
        if ($changed < 1) throw new DomainException('Chamado já fechado, inexistente ou sem resposta registrada.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Consulta de anexo exige o mesmo controle de acesso que a descrição.
    public static function attachment(mysqli $db, int $ticketId, array $actor): array // Declara função/método attachment, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        self::detail($db, $ticketId, $actor); // Continua expressão ou bloco pertencente a função attachment.
        $stmt = $db->prepare('SELECT attachment_token,attachment_name,attachment_mime,
            attachment_bytes FROM support_tickets WHERE id=? LIMIT 1'); // Continua expressão ou bloco pertencente a função attachment.
        $stmt->bind_param('i', $ticketId); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $data = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função attachment.
        if (!$data || !$data['attachment_token'] // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || !preg_match('/^[a-f0-9]{48}$/', $data['attachment_token'])) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new DomainException('Este chamado não possui anexo.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $folder = self::storageDirectory(); // Atribui um valor à variável PHP $folder.
        $file = $folder . '/' . $data['attachment_token']; // Atribui um valor à variável PHP $file.
        if (!is_file($file) || is_link($file)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Arquivo não encontrado no armazenamento protegido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['path'=>$file, 'name'=>$data['attachment_name'], // Retorna ou produz resultado da função, conforme a expressão informada.
            'mime'=>$data['attachment_mime'], 'bytes'=>(int)$data['attachment_bytes']]; // Declara ou continua um valor literal usado pela instrução em andamento.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Preview never relaxes attachment ownership; only verified raster formats are served inline. */
    public static function imagePreview(mysqli $db, int $ticketId, array $actor): array // Declara função/método imagePreview, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (($actor['tipo'] ?? '') !== 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new DomainException('Prévia disponível apenas na Central de Suporte ADM.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return self::validateImagePreview(self::attachment($db, $ticketId, $actor)); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /** Check recorded metadata and actual bytes, independent of the client-supplied filename. */
    public static function validateImagePreview(array $attachment): array // Declara função/método validateImagePreview, com seus parâmetros e comportamento.
    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $allowed = ['png'=>'image/png','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','webp'=>'image/webp']; // Atribui um valor à variável PHP $allowed.
        $ext = strtolower(pathinfo((string)$attachment['name'], PATHINFO_EXTENSION)); // Atribui um valor à variável PHP $ext.
        $expected = $allowed[$ext] ?? null; // Atribui um valor à variável PHP $expected.
        $path = (string)$attachment['path']; // Atribui um valor à variável PHP $path.
        if ($expected === null || $attachment['mime'] !== $expected || !is_file($path) || is_link($path)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Prévia não disponível para este formato. Use Baixar anexo.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $bytes = filesize($path); // Atribui um valor à variável PHP $bytes.
        if ($bytes === false || $bytes < 1 || $bytes > self::MAX_ATTACHMENT_BYTES || $bytes !== (int)$attachment['bytes']) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Não foi possível validar a imagem. Use Baixar anexo.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $actual = (new finfo(FILEINFO_MIME_TYPE))->file($path); // Atribui um valor à variável PHP $actual.
        $dimensions = @getimagesize($path); // Atribui um valor à variável PHP $dimensions.
        if ($actual !== $expected || $dimensions === false || ($dimensions['mime'] ?? '') !== $expected // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            || $dimensions[0] < 1 || $dimensions[1] < 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            || (float)$dimensions[0] * (float)$dimensions[1] > 40000000) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            throw new InvalidArgumentException('Não foi possível validar a imagem. Use Baixar anexo.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return ['path'=>$path,'mime'=>$expected,'bytes'=>$bytes]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
