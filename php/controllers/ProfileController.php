<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/ProfileController.php
 * Finalidade: profile controller.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/../config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/../MailerHelper.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/ProfileLanguagePreference.php'; // Inclui dependência PHP necessária à execução do módulo.

// Detalhe DevIN: Método profileTable: encapsula uma responsabilidade reutilizável do módulo no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function profileTable(string $tipo): array // Declara função/método profileTable, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Mapa fechado evita que o tipo recebido controle diretamente nomes de tabela SQL.
    switch ($tipo) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        case 'empresa': // Define um dos caminhos possíveis de uma seleção de casos.
            return ['empresa', 'id_empresa']; // Retorna ou produz resultado da função, conforme a expressão informada.
        case 'adm': // Define um dos caminhos possíveis de uma seleção de casos.
            return ['administrador', 'id_administrador']; // Retorna ou produz resultado da função, conforme a expressão informada.
        case 'pessoa': // Define um dos caminhos possíveis de uma seleção de casos.
            return ['pessoa', 'id_pessoa']; // Retorna ou produz resultado da função, conforme a expressão informada.
        default: // Define um dos caminhos possíveis de uma seleção de casos.
            throw new InvalidArgumentException('Tipo de perfil inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método findProfile: consulta e organiza dados sem presumir que o resultado seja único no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function findProfile(string $tipo, int $id): ?array // Declara função/método findProfile, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    [$table, $idColumn] = profileTable($tipo); // Continua expressão ou bloco pertencente a função findProfile.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare("SELECT * FROM {$table} WHERE {$idColumn} = ? LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.
        if (!$stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Não foi possível carregar o perfil.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $profile = $stmt->get_result()->fetch_assoc() ?: null; // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função findProfile.
        return $profile; // Retorna ou produz resultado da função, conforme a expressão informada.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Continua expressão ou bloco pertencente a função findProfile.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método saveProfilePhoto: cria registros após checagem da entrada no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function saveProfilePhoto(string $tipo, int $id, ?array $upload): ?string // Declara função/método saveProfilePhoto, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    /* Mantém a foto atual quando não há novo envio; quando há, verifica erro, tamanho e conteúdo
     * antes de retornar os bytes que serão gravados no perfil. */
    if (!$upload || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $uploadError = (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE); // Distingue erro de PHP de um arquivo inválido.
    if ($uploadError !== UPLOAD_ERR_OK) { // Interrompe antes de usar arquivo temporário incompleto.
        $message = match ($uploadError) { // Traduz código sem expor caminhos do servidor.
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Foto acima do limite de envio do servidor. Escolha uma imagem menor.', // Limite do PHP.
            UPLOAD_ERR_PARTIAL => 'A foto foi enviada apenas parcialmente. Verifique a conexão e tente novamente.', // Falha de rede.
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'O servidor não conseguiu armazenar a foto. Avise o suporte DevIN.', // Armazenamento.
            UPLOAD_ERR_EXTENSION => 'O servidor bloqueou o upload. Avise o suporte DevIN.', // Extensão do PHP.
            default => 'Não foi possível receber a foto. Tente novamente.', // Erros de upload restantes.
        }; // Finaliza a tradução.
        error_log('DevIN: upload de foto recusado pelo PHP (código ' . $uploadError . ').'); // Registra só código técnico.
        throw new InvalidArgumentException($message); // Exibe aviso no formulário.
    } // Finaliza a verificação do código do PHP.
    if (empty($upload['tmp_name']) || !is_uploaded_file((string) $upload['tmp_name'])) { // Bloqueia arquivo ausente.
        throw new RuntimeException('Não foi possível receber a foto enviada. Tente novamente.'); // Indica falha recuperável.
    } // Finaliza a validação do arquivo temporário.

    $maxBytes = 5 * 1024 * 1024; // Limitado a 5 MB
    if (($upload['size'] ?? 0) <= 0 || ($upload['size'] ?? 0) > $maxBytes) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('A foto deve ter no máximo 5 MB.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Confere o conteúdo real do arquivo; não confia apenas na extensão enviada pelo navegador.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']); // Atribui um valor à variável PHP $mime.
    $extensions = [ // Atribui um valor à variável PHP $extensions.
        'image/jpeg' => 'jpg', // Declara ou continua um valor literal usado pela instrução em andamento.
        'image/png'  => 'png', // Declara ou continua um valor literal usado pela instrução em andamento.
        'image/webp' => 'webp', // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    if (!isset($extensions[$mime]) || @getimagesize($upload['tmp_name']) === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Envie uma imagem JPG, PNG ou WEBP válida.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $uploadDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads'; // Atribui um valor à variável PHP $uploadDirectory.
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new RuntimeException('Não foi possível preparar o armazenamento da foto.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (!is_writable($uploadDirectory)) { // Evita aceitar upload quando a pasta está sem permissão.
        error_log('DevIN: diretório de fotos sem permissão de escrita.'); // Diagnóstico sem nomes pessoais.
        throw new RuntimeException('O servidor está sem permissão para armazenar fotos. Avise o suporte DevIN.'); // Erro compreensível.
    } // Finaliza a validação do armazenamento.
    $fileName = 'profile-' . $tipo . '-' . $id . '-' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime]; // Atribui um valor à variável PHP $fileName.
    $filePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName; // Atribui um valor à variável PHP $filePath.
    if (!move_uploaded_file($upload['tmp_name'], $filePath)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new RuntimeException('Não foi possível salvar a foto enviada.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    @chmod($filePath, 0644); // Permite que o servidor web sirva a imagem pública do avatar.
    if (!is_file($filePath) || !is_readable($filePath)) { // Confirma que a imagem permaneceu no disco.
        @unlink($filePath); // Remove upload inválido.
        throw new RuntimeException('A foto não ficou acessível no armazenamento. Avise o suporte DevIN.'); // Evita falso sucesso.
    } // Finaliza a checagem da foto gravada.
    return 'uploads/' . $fileName; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método ensureUniqueEmail: encapsula uma responsabilidade reutilizável do módulo no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function ensureUniqueEmail(string $tipo, int $id, string $email, ?mysqli $connection = null): void // Declara função/método ensureUniqueEmail, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $tables = [ // Atribui um valor à variável PHP $tables.
        'pessoa'  => ['id_pessoa', 'pessoa'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'empresa' => ['id_empresa', 'empresa'], // Declara ou continua um valor literal usado pela instrução em andamento.
        'adm'     => ['id_administrador', 'administrador'], // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    $ownsConnection = $connection === null; // Atribui um valor à variável PHP $ownsConnection.
    $conn = $connection ?? getDatabaseConnection(); // Atribui um valor à variável PHP $conn.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // Permite manter o próprio e-mail, mas nunca assumir o endereço de outra conta.
        foreach ($tables as $tableTipo => [$idColumn, $table]) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmt = $conn->prepare("SELECT {$idColumn} FROM {$table} WHERE LOWER(email) = ? LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.
            if (!$stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new RuntimeException('Não foi possível validar o e-mail.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $stmt->bind_param('s', $email); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $row = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmt->close(); // Continua expressão ou bloco pertencente a função ensureUniqueEmail.

            if ($row && !($tableTipo === $tipo && (int) $row[$idColumn] === $id)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Este e-mail já está em uso por outra conta.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        if ($ownsConnection) $conn->close(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Atualiza e-mail com confirmação de senha, transação e sessão sincronizada somente após COMMIT.
function updateProfile(string $tipo, int $id, array $data, ?array $upload = null): array // Declara função/método updateProfile, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    [$table, $idColumn] = profileTable($tipo); // Continua expressão ou bloco pertencente a função updateProfile.
    $nome = trim(requestString($data, 'nome')); // Atribui um valor à variável PHP $nome.
    $email = strtolower(trim(requestString($data, 'email'))); // Atribui um valor à variável PHP $email.
    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Informe um nome e e-mail válidos (até 254 caracteres).'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $cep = ''; // Atribui um valor à variável PHP $cep.
    $telefone = ''; // Atribui um valor à variável PHP $telefone.
    if ($tipo !== 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $cep = preg_replace('/\\D/', '', requestString($data, 'cep')); // Atribui um valor à variável PHP $cep.
        $telefone = preg_replace('/\\D/', '', requestString($data, 'telefone')); // Atribui um valor à variável PHP $telefone.
        if (strlen($cep) !== 8 || strlen($telefone) < 10 || strlen($telefone) > 11) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Informe CEP (8 dígitos) e Telefone (10 ou 11 dígitos) válidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    $foto = null; // Atribui um valor à variável PHP $foto.
    $saved = false; // Atribui um valor à variável PHP $saved.
    $transaction = false; // Atribui um valor à variável PHP $transaction.
    $lockName = null; // Atribui um valor à variável PHP $lockName.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $conn->begin_transaction(); // Continua expressão ou bloco pertencente a função updateProfile.
        $transaction = true; // Atribui um valor à variável PHP $transaction.
        $stmt = $conn->prepare("SELECT nome, email, senha_hash FROM {$table} WHERE {$idColumn} = ? FOR UPDATE"); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $current = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função updateProfile.
        if (!$current) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Perfil não encontrado.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $emailChanged = strcasecmp((string) $current['email'], $email) !== 0; // Atribui um valor à variável PHP $emailChanged.
        if ($emailChanged) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $password = (string) ($data['senha_atual'] ?? ''); // Atribui um valor à variável PHP $password.
            if ($password === '' || !password_verify($password, (string) ($current['senha_hash'] ?? ''))) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Confirme sua senha atual para alterar o e-mail.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $lockName = 'devin_profile_email_' . substr(hash('sha256', $email), 0, 40); // Atribui um valor à variável PHP $lockName.
            $mutex = $conn->prepare('SELECT GET_LOCK(?, 5) AS acquired'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $mutex->bind_param('s', $lockName); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $mutex->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $acquired = $mutex->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $mutex->close(); // Continua expressão ou bloco pertencente a função updateProfile.
            if ((int) ($acquired['acquired'] ?? 0) !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $lockName = null; // Atribui um valor à variável PHP $lockName.
                throw new RuntimeException('Outra atualização de e-mail está em andamento. Tente novamente.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            ensureUniqueEmail($tipo, $id, $email, $conn); // Continua expressão ou bloco pertencente a função updateProfile.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $column = $conn->prepare("SELECT CHARACTER_MAXIMUM_LENGTH AS maxlen FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = 'email' LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $column->bind_param('s', $table); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $column->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $limit = $column->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $column->close(); // Continua expressão ou bloco pertencente a função updateProfile.
        if (!$limit || (int) ($limit['maxlen'] ?? 0) < strlen($email)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('O e-mail ultrapassa o tamanho permitido pelo cadastro. Informe um endereço menor.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $foto = $tipo === 'adm' ? null : saveProfilePhoto($tipo, $id, $upload); // Atribui um valor à variável PHP $foto.
        if ($tipo === 'adm') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $stmt = $conn->prepare("UPDATE {$table} SET nome = ?, email = ? WHERE {$idColumn} = ?"); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('ssi', $nome, $email, $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        } elseif ($foto === null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $stmt = $conn->prepare("UPDATE {$table} SET nome = ?, email = ?, cep = ?, telefone = ? WHERE {$idColumn} = ?"); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('ssssi', $nome, $email, $cep, $telefone, $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        } else { // Define ramo alternativo para condição anterior.
            $stmt = $conn->prepare("UPDATE {$table} SET nome = ?, email = ?, cep = ?, telefone = ?, foto = ? WHERE {$idColumn} = ?"); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmt->bind_param('sssssi', $nome, $email, $cep, $telefone, $foto, $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função updateProfile.
        $persistedColumns = $tipo === 'adm' ? 'nome, email' : 'nome, email, foto'; // Admin não possui coluna de foto.
        $stmt = $conn->prepare("SELECT {$persistedColumns} FROM {$table} WHERE {$idColumn} = ? LIMIT 1"); // Confere a foto além do nome/e-mail.
        $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $persisted = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função updateProfile.
        if (!$persisted || $persisted['email'] !== $email || $persisted['nome'] !== $nome) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('O banco não confirmou os dados do perfil. Nenhuma alteração foi aplicada.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if ($foto !== null && (string) ($persisted['foto'] ?? '') !== $foto) { // Valida persistência do caminho da foto.
            throw new RuntimeException('O banco não confirmou a foto enviada. Tente novamente.'); // Evita sucesso falso.
        } // Finaliza verificação de persistência.
        $conn->commit(); // Continua expressão ou bloco pertencente a função updateProfile.
        $transaction = false; // Atribui um valor à variável PHP $transaction.
        $saved = true; // Atribui um valor à variável PHP $saved.
        return ['nome' => (string) $persisted['nome'], 'email' => (string) $persisted['email'], 'email_alterado' => $emailChanged]; // Retorna ou produz resultado da função, conforme a expressão informada.
    } catch (mysqli_sql_exception $error) { // Captura exceção ou erro para tratar a falha de execução.
        if ((int) $error->getCode() === 1062) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Este e-mail já está em uso por outra conta.', 0, $error); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        error_log('Falha na atualização de perfil DevIN (MySQL ' . (int) $error->getCode() . ').'); // Continua expressão ou bloco pertencente a função updateProfile.
        throw new RuntimeException('Não foi possível salvar as alterações. O cadastro foi mantido.', 0, $error); // Interrompe o fluxo atual levantando exceção ou erro.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        if ($transaction) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            try { $conn->rollback(); } catch (Throwable $cleanupError) { error_log('Falha ao reverter perfil DevIN.'); } // Inicia bloco de operação com tratamento de possíveis falhas.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (is_string($lockName)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                $unlock = $conn->prepare('SELECT RELEASE_LOCK(?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $unlock->bind_param('s', $lockName); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $unlock->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $unlock->close(); // Continua expressão ou bloco pertencente a função updateProfile.
            } catch (Throwable $cleanupError) { // Captura exceção ou erro para tratar a falha de execução.
                error_log('Falha ao liberar reserva de e-mail DevIN.'); // Continua expressão ou bloco pertencente a função updateProfile.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $conn->close(); // Continua expressão ou bloco pertencente a função updateProfile.
        if (!$saved && is_string($foto) && str_starts_with($foto, 'uploads/profile-' . $tipo . '-' . $id . '-')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            @unlink(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . basename($foto)); // Continua expressão ou bloco pertencente a função updateProfile.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método ensureLanguagePreferencesTable: encapsula uma responsabilidade reutilizável do módulo no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function ensureLanguagePreferencesTable(mysqli $conn): void // Declara função/método ensureLanguagePreferencesTable, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    static $tableEnsured = false; // Continua expressão ou bloco pertencente a função ensureLanguagePreferencesTable.
    if ($tableEnsured) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $conn->query("
        CREATE TABLE IF NOT EXISTS preferencias_dashboard (
            perfil_tipo VARCHAR(16) NOT NULL,
            perfil_id INT UNSIGNED NOT NULL,
            idioma VARCHAR(5) NOT NULL DEFAULT 'pt-BR',
            atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (perfil_tipo, perfil_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    "); // Declara ou continua um valor literal usado pela instrução em andamento.
    $tableEnsured = true; // Atribui um valor à variável PHP $tableEnsured.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método getProfileLanguage: consulta e organiza dados sem presumir que o resultado seja único no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function getProfileLanguage(string $tipo, int $id): string // Declara função/método getProfileLanguage, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    profileTable($tipo); // Continua expressão ou bloco pertencente a função getProfileLanguage.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        ensureLanguagePreferencesTable($conn); // Continua expressão ou bloco pertencente a função getProfileLanguage.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare('SELECT idioma FROM preferencias_dashboard WHERE perfil_tipo = ? AND perfil_id = ? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('si', $tipo, $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $preference = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função getProfileLanguage.

        $idioma = (string) ($preference['idioma'] ?? 'pt-BR'); // Atribui um valor à variável PHP $idioma.
        if (!in_array($idioma, ['pt-BR', 'en', 'es'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('O idioma salvo para o perfil é inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $_SESSION['idioma'] = $idioma; // Atribui propriedade, resultado ou associação de chave e valor.
        return $idioma; // Retorna ou produz resultado da função, conforme a expressão informada.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Continua expressão ou bloco pertencente a função getProfileLanguage.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método updateLanguage: modifica apenas os dados previstos pela operação no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function updateLanguage(string $tipo, int $id, string $idioma): void // Declara função/método updateLanguage, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    profileTable($tipo); // Continua expressão ou bloco pertencente a função updateLanguage.
    if (!in_array($idioma, ['pt-BR', 'en', 'es'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Idioma inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        ensureLanguagePreferencesTable($conn); // Continua expressão ou bloco pertencente a função updateLanguage.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare("
            INSERT INTO preferencias_dashboard (perfil_tipo, perfil_id, idioma)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE idioma = VALUES(idioma)
        "); // Declara ou continua um valor literal usado pela instrução em andamento.
        $stmt->bind_param('sis', $tipo, $id, $idioma); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->close(); // Continua expressão ou bloco pertencente a função updateLanguage.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Continua expressão ou bloco pertencente a função updateLanguage.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    startSecureSession(); // Continua expressão ou bloco pertencente a função updateLanguage.
    $_SESSION['idioma'] = $idioma; // Atribui propriedade, resultado ou associação de chave e valor.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método deleteProfile: trata remoção sujeita às permissões e integridade do banco no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function deleteProfile(string $tipo, int $id): void // Declara função/método deleteProfile, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    [$table, $idColumn] = profileTable($tipo); // Continua expressão ou bloco pertencente a função deleteProfile.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    $email = ''; // Atribui um valor à variável PHP $email.
    $nome = ''; // Atribui um valor à variável PHP $nome.
    $idioma = 'pt-BR'; // Atribui um valor à variável PHP $idioma.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        if (in_array($tipo, ['pessoa', 'empresa'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
            $stmtProfile = $conn->prepare("SELECT nome, email FROM {$table} WHERE {$idColumn} = ? LIMIT 1"); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtProfile->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtProfile->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $profile = $stmtProfile->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
            $stmtProfile->close(); // Continua expressão ou bloco pertencente a função deleteProfile.

            if (!$profile) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new RuntimeException('Perfil não encontrado.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $email = (string) $profile['email']; // Atribui um valor à variável PHP $email.
            $nome = (string) $profile['nome']; // Atribui um valor à variável PHP $nome.
            $idioma = ProfileLanguagePreference::load($conn, $tipo, $id); // Atribui um valor à variável PHP $idioma.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // O ID é parâmetro preparado; tabela e coluna foram selecionadas pelo mapa fechado.
        // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
        $stmt = $conn->prepare("DELETE FROM {$table} WHERE {$idColumn} = ?"); // Prepara, parametriza ou executa operação SQL por interface do banco.
        if (!$stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new RuntimeException('Não foi possível excluir o perfil.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $deleted = $stmt->affected_rows === 1; // Atribui um valor à variável PHP $deleted.
        $stmt->close(); // Continua expressão ou bloco pertencente a função deleteProfile.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Continua expressão ou bloco pertencente a função deleteProfile.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if ($deleted && $email !== '' && !MailerHelper::enviarConfirmacaoExclusao($email, $nome, $tipo, $idioma)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        error_log('Falha ao enviar confirmação de exclusão de conta.'); // Continua expressão ou bloco pertencente a função deleteProfile.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método listProfiles: consulta e organiza dados sem presumir que o resultado seja único no contexto de profile controller. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function listProfiles(string $tipo): array // Declara função/método listProfiles, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // Retorna uma lista compacta ordenada para interfaces que precisam apenas identificar perfis.
    [$table, $idColumn] = profileTable($tipo); // Continua expressão ou bloco pertencente a função listProfiles.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $result = $conn->query("SELECT {$idColumn} AS id, nome, email FROM {$table} ORDER BY nome"); // Executa ou lê resultados de uma consulta ao banco.
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : []; // Retorna ou produz resultado da função, conforme a expressão informada.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Continua expressão ou bloco pertencente a função listProfiles.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
