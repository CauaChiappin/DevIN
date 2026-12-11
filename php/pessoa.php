<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/pessoa.php
 * Finalidade: pessoa.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ProfileController.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/EmploymentWorkflow.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/JobSchema.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ResumeDocument.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/helpers.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/Privacy/AuditService.php'; // Inclui dependência PHP necessária à execução do módulo.

$usuarioAtual = requireWebAuth('pessoa'); // Atribui um valor à variável PHP $usuarioAtual.

$tipo          = 'pessoa'; // Atribui um valor à variável PHP $tipo.
$idPessoaAtual = (int) $usuarioAtual['id']; // Atribui um valor à variável PHP $idPessoaAtual.
$nome          = $_SESSION['usuario_nome']  ?? $usuarioAtual['nome']  ?? 'Usuário'; // Atribui um valor à variável PHP $nome.
$email         = $_SESSION['usuario_email'] ?? $usuarioAtual['email'] ?? 'email@devin.com'; // Atribui um valor à variável PHP $email.
$mensagemSenhaAlterada = (string) ($_SESSION['sucesso_login'] ?? ''); // Atribui um valor à variável PHP $mensagemSenhaAlterada.
$mensagemEmailSenha = (string) ($_SESSION['erro_email_senha'] ?? ''); // Atribui um valor à variável PHP $mensagemEmailSenha.
$mensagemCadastro = (string) ($_SESSION['sucesso_cadastro'] ?? ''); // Atribui um valor à variável PHP $mensagemCadastro.
$mensagemEmailCadastro = (string) ($_SESSION['erro_email_cadastro'] ?? ''); // Atribui um valor à variável PHP $mensagemEmailCadastro.
$mensagemCurriculoSalvo = (string) ($_SESSION['sucesso_curriculo'] ?? ''); // Atribui um valor à variável PHP $mensagemCurriculoSalvo.
$mensagemEmailCurriculo = (string) ($_SESSION['erro_curriculo'] ?? ''); // Atribui um valor à variável PHP $mensagemEmailCurriculo.
$mensagemCurriculoEditado = (string) ($_SESSION['resume_content_success'] ?? ''); // Atribui um valor à variável PHP $mensagemCurriculoEditado.
$mensagemCurriculoErro = (string) ($_SESSION['resume_content_error'] ?? ''); // Atribui um valor à variável PHP $mensagemCurriculoErro.
unset( // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['sucesso_login'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['erro_email_senha'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['sucesso_cadastro'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['erro_email_cadastro'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['sucesso_curriculo'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['erro_curriculo'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['resume_content_success'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['resume_content_error'] // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$pagina        = requestString($_GET, 'pagina'); // Atribui um valor à variável PHP $pagina.

$paginasPermitidas = ['inicio', 'vagas', 'curriculo', 'sobre', 'perfil', 'mensagens', 'suporte']; // Atribui um valor à variável PHP $paginasPermitidas.
if (!in_array($pagina, $paginasPermitidas, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Aceita apenas as seções válidas do painel do candidato.
    $pagina = 'inicio'; // Atribui um valor à variável PHP $pagina.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$gerarCurriculoAutomaticamente = $pagina === 'curriculo' // Atribui um valor à variável PHP $gerarCurriculoAutomaticamente.
    && requestString($_GET, 'gerar') === '1' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    && ($_SESSION['resume_generate_on_dashboard'] ?? false) === true; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
if ($gerarCurriculoAutomaticamente) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    unset($_SESSION['resume_generate_on_dashboard']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| PROCESSAMENTO DE AÇÕES (POST) // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Valida CSRF antes de aceitar candidatura ou alteração de perfil.
    requireValidCsrf(false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $action = requestString($_POST, 'action'); // Atribui um valor à variável PHP $action.

        // O próprio candidato confirma a contratação que a empresa já registrou.
        if ($action === 'confirm_hiring') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $applicationId = filter_var($_POST['id_candidatura'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $applicationId.
            $closeOthers = ($_POST['close_others'] ?? '') === '1'; // Atribui um valor à variável PHP $closeOthers.
            if (!$applicationId || $applicationId < 1) throw new InvalidArgumentException('Candidatura inválida.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                $closed = EmploymentWorkflow::candidateConfirm($db, $idPessoaAtual, $applicationId, $closeOthers); // Atribui um valor à variável PHP $closed.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $db->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $_SESSION['job_success'] = 'Contratação confirmada. Outras candidaturas pendentes encerradas: ' . $closed . '.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: pessoa.php?pagina=vagas'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'apply_job') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            // A candidatura pertence ao ID da sessão; o cliente envia apenas qual vaga deseja solicitar.
            $vagaId = (int) requestString($_POST, 'id_vaga'); // Atribui um valor à variável PHP $vagaId.
            if ($vagaId <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Vaga inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ensureJobCompensationSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            EmploymentWorkflow::ensureInstalled($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $employmentReady = true; // Atribui um valor à variável PHP $employmentReady.
        } catch (RuntimeException $notInstalled) { // Captura exceção ou erro para tratar a falha de execução.
            $employmentReady = false; // Atribui um valor à variável PHP $employmentReady.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $withdrawalJoin = $employmentReady // Atribui um valor à variável PHP $withdrawalJoin.
            ? ' LEFT JOIN devin_application_withdrawals w ON w.application_id = c.id_candidatura WHERE w.application_id IS NULL ' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                if (!ResumeDocument::hasResume($conn, $idPessoaAtual)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new InvalidArgumentException('Você precisa adicionar um currículo para se candidatar. Envie um arquivo ou crie um currículo com IA em “Meu currículo”.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $conn->begin_transaction(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                try { // Inicia bloco de operação com tratamento de possíveis falhas.
                    // Bloqueia a vaga enquanto valida o encerramento e registra a candidatura.
                    $check = $conn->prepare("
                        SELECT id_vaga
                        FROM vagas
                        WHERE id_vaga = ?
                          AND encerrada_em IS NULL
                          AND (
                              criterio_encerramento NOT IN ('prazo', 'qualquer')
                              OR data_encerramento > CURRENT_TIMESTAMP
                          )
                        LIMIT 1
                        FOR UPDATE
                    "); // Declara ou continua um valor literal usado pela instrução em andamento.
                    $check->bind_param('i', $vagaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $check->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $exists = $check->get_result()->num_rows === 1; // Executa ou lê resultados de uma consulta ao banco.
                    $check->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                    if (!$exists) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        throw new InvalidArgumentException('A vaga não está mais disponível.'); // Interrompe o fluxo atual levantando exceção ou erro.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    /* A consulta evita uma candidatura repetida antes do INSERT; ambos os IDs vêm
                     * da sessão e do formulário validado, e são enviados como parâmetros inteiros. */
                    $duplicate = $conn->prepare('SELECT id_candidatura FROM candidatura WHERE id_pessoa = ? AND id_vaga = ? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $duplicate->bind_param('ii', $idPessoaAtual, $vagaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $duplicate->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $alreadyApplied = $duplicate->get_result()->num_rows > 0; // Executa ou lê resultados de uma consulta ao banco.
                    $duplicate->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                    if ($alreadyApplied) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        throw new InvalidArgumentException('Você já se candidatou a esta vaga.'); // Interrompe o fluxo atual levantando exceção ou erro.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                    // Cria o registro inicial como pendente para análise da empresa responsável.
                    $stmt = $conn->prepare('INSERT INTO candidatura (data_candidatura, status, id_pessoa, id_vaga) VALUES (CURDATE(), ?, ?, ?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $status = 'pendente'; // Atribui um valor à variável PHP $status.
                    $stmt->bind_param('sii', $status, $idPessoaAtual, $vagaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    $conn->commit(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
                    $conn->rollback(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['job_success'] = 'Candidatura enviada com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: pessoa.php?pagina=inicio'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'delete_resume') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ResumeDocument::deleteAll($conn, $idPessoaAtual); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $_SESSION['resume_content_success'] = 'Currículo excluído.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: pessoa.php?pagina=curriculo'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_resume_content') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $submittedResume = is_array($_POST['resume'] ?? null) ? $_POST['resume'] : []; // Atribui um valor à variável PHP $submittedResume.
            $resumeContentToSave = ['nome' => $nome]; // Atribui um valor à variável PHP $resumeContentToSave.
            foreach (['resumo', 'formacao', 'experiencia', 'cursos', 'idiomas'] as $field) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $value = requestString($submittedResume, $field); // Atribui um valor à variável PHP $value.
                if (mb_strlen($value, 'UTF-8') > 6000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new InvalidArgumentException('Uma seção do currículo excede o limite de 6.000 caracteres.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $resumeContentToSave[$field] = $value; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (count(array_filter($resumeContentToSave, static fn ($value): bool => is_string($value) && trim($value) !== '')) < 2) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Preencha ao menos uma seção antes de salvar.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ResumeDocument::saveGenerated($conn, $idPessoaAtual, $resumeContentToSave); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $_SESSION['resume_content_success'] = 'Currículo atualizado.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: pessoa.php?pagina=curriculo'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_profile') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $savedProfile = updateProfile($tipo, $idPessoaAtual, $_POST, $_FILES['foto'] ?? null); // Atribui um valor à variável PHP $savedProfile.
            $_SESSION['usuario_nome'] = $savedProfile['nome']; // Atribui propriedade, resultado ou associação de chave e valor.
            $_SESSION['usuario_email'] = $savedProfile['email']; // Atribui propriedade, resultado ou associação de chave e valor.
            $_SESSION['profile_success'] = !empty($savedProfile['email_alterado']) // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'E-mail alterado com sucesso. No próximo acesso, entre com o novo endereço.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Perfil atualizado com sucesso.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: pessoa.php?pagina=' . rawurlencode($pagina) . '&perfil=meu'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_settings') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            updateLanguage($tipo, $idPessoaAtual, requestString($_POST, 'idioma') ?: 'pt-BR'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $_SESSION['settings_success'] = 'Idioma salvo com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: pessoa.php?pagina=' . rawurlencode($pagina) . '&configuracoes=1'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'delete_account') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            AuditService::tryRecord('account_deletion_requested', 'success', $tipo, $idPessoaAtual); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            deleteProfile($tipo, $idPessoaAtual); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            AuditService::tryRecord('account_deleted', 'success', $tipo, $idPessoaAtual); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            header('Location: logout.php?destino=index'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('Erro no dashboard pessoa: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (in_array($action, ['apply_job','confirm_hiring'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['job_error'] = $exception instanceof InvalidArgumentException // Atribui propriedade, resultado ou associação de chave e valor.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível enviar a candidatura. Tente novamente.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: pessoa.php?pagina=vagas'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } elseif ($action === 'update_resume_content' || $action === 'delete_resume') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['resume_content_error'] = $exception instanceof InvalidArgumentException // Atribui propriedade, resultado ou associação de chave e valor.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : ($action === 'delete_resume' ? 'Não foi possível excluir o currículo agora.' : 'Não foi possível salvar o currículo agora.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: pessoa.php?pagina=curriculo'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } elseif ($action === 'update_profile') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['profile_error'] = $exception instanceof InvalidArgumentException // Atribui propriedade, resultado ou associação de chave e valor.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível atualizar o perfil. Seus dados foram mantidos.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: pessoa.php?pagina=' . rawurlencode($pagina) . '&perfil=meu'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } elseif ($action === 'update_settings') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['settings_error'] = 'Não foi possível salvar o idioma. Tente novamente.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: pessoa.php?pagina=' . rawurlencode($pagina) . '&configuracoes=1'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } else { // Define ramo alternativo para condição anterior.
            $_SESSION['profile_error'] = 'Não foi possível concluir a operação. Tente novamente.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: pessoa.php?pagina=perfil'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| CONSULTA DE DADOS E VAGAS // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

$perfilAtual = findProfile($tipo, $idPessoaAtual); // Atribui um valor à variável PHP $perfilAtual.
if (!$perfilAtual) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: logout.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$idiomaAtual = getProfileLanguage($tipo, $idPessoaAtual); // Atribui um valor à variável PHP $idiomaAtual.

$dashboardLoadError = ''; // Expõe falhas de carregamento sem mascará-las como listas vazias.
$vagasDisponiveis  = []; // Atribui um valor à variável PHP $vagasDisponiveis.
$minhasCandidaturas = []; // Atribui um valor à variável PHP $minhasCandidaturas.
$employmentReady = false; // Sem migração, a interface de contratação permanece indisponível sem quebrar o site.
$employmentConfirmations = []; // Estado de confirmação por candidatura pertencente à sessão.
$applicationWithdrawals = []; // Retiradas voluntárias preservam histórico.
$vagasCandidatadas = []; // Atribui um valor à variável PHP $vagasCandidatadas.
$curriculoAtual = []; // Atribui um valor à variável PHP $curriculoAtual.
$resumeDocument = []; // Detalhe DevIN: Guarda o currículo gerado ou arquivo enviado, caso exista.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        ensureJobCompensationSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        // Relaciona cada vaga à empresa e restringe candidaturas ao usuário autenticado.
        // Carrega vagas com seus dados de empresa para a lista de oportunidades disponíveis.
        $stmt = $conn->prepare("
            SELECT v.id_vaga, v.titulo, COALESCE(v.descricao, '') AS descricao,
                   v.salario_mensal, v.limite_aprovados, v.tempo_vaga,
                   v.criterio_encerramento, v.data_encerramento, v.encerrada_em,
                   e.id_empresa, e.nome AS empresa,
                   COALESCE(contagens.aprovadas, 0) AS candidaturas_aprovadas,
                    COALESCE(contagens.recusadas, 0) AS candidaturas_recusadas,
                    COALESCE(contagens.pendentes, 0) AS candidaturas_em_analise
            FROM vagas v
            INNER JOIN empresa e ON e.id_empresa = v.id_empresa
            LEFT JOIN (
                  SELECT c.id_vaga, SUM(c.status = 'aprovado') AS aprovadas,
                         SUM(c.status = 'recusado') AS recusadas, SUM(c.status = 'pendente') AS pendentes
                FROM candidatura c {$withdrawalJoin}
                GROUP BY c.id_vaga
            ) contagens ON contagens.id_vaga = v.id_vaga
            ORDER BY v.id_vaga DESC
        "); // Declara ou continua um valor literal usado pela instrução em andamento.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $vagasDisponiveis = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        // Busca apenas candidaturas deste usuário, junto ao status e aos dados da vaga.
        $stmt = $conn->prepare("
            SELECT c.id_candidatura, c.status, c.data_candidatura, v.id_vaga, v.titulo, COALESCE(v.descricao, '') AS descricao, e.nome AS empresa
            FROM candidatura c
            INNER JOIN vagas v ON v.id_vaga = c.id_vaga
            INNER JOIN empresa e ON e.id_empresa = v.id_empresa
            WHERE c.id_pessoa = ?
            ORDER BY c.id_candidatura DESC
        "); // Declara ou continua um valor literal usado pela instrução em andamento.
        $stmt->bind_param('i', $idPessoaAtual); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $minhasCandidaturas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        // Consultas complementares só ocorrem quando a migration está presente.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            EmploymentWorkflow::ensureInstalled($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $employmentReady = true; // Atribui um valor à variável PHP $employmentReady.
            $stmtConfirm = $conn->prepare('SELECT ec.application_id,ec.employer_confirmed_at,ec.candidate_confirmed_at
                FROM devin_employment_confirmations ec JOIN candidatura c ON c.id_candidatura=ec.application_id
                WHERE c.id_pessoa=?'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $stmtConfirm->bind_param('i',$idPessoaAtual); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtConfirm->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            foreach ($stmtConfirm->get_result()->fetch_all(MYSQLI_ASSOC) as $confirmation) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $employmentConfirmations[(int)$confirmation['application_id']]=$confirmation; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmtConfirm->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $stmtWithdraw = $conn->prepare('SELECT application_id FROM devin_application_withdrawals WHERE candidate_id=?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtWithdraw->bind_param('i',$idPessoaAtual); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtWithdraw->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            foreach ($stmtWithdraw->get_result()->fetch_all(MYSQLI_ASSOC) as $withdrawn) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $applicationWithdrawals[(int)$withdrawn['application_id']] = true; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $stmtWithdraw->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } catch (RuntimeException $notInstalled) { // Captura exceção ou erro para tratar a falha de execução.
            $employmentReady = false; // Atribui um valor à variável PHP $employmentReady.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
 // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        foreach ($minhasCandidaturas as $candidatura) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            $applicationId = (int)$candidatura['id_candidatura']; // Atribui um valor à variável PHP $applicationId.
            $vagasCandidatadas[(int) $candidatura['id_vaga']] = EmploymentWorkflow::state($candidatura['status'], $employmentConfirmations[$applicationId] ?? null, isset($applicationWithdrawals[$applicationId])); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $stmt = $conn->prepare('SELECT id_curriculo, nome_social, grau_de_escolaridade, cursos, experiencia, idiomas FROM curriculo WHERE id_pessoa = ? LIMIT 1'); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->bind_param('i', $idPessoaAtual); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
        $curriculoAtual = $stmt->get_result()->fetch_assoc() ?? []; // Executa ou lê resultados de uma consulta ao banco.
        $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        $resumeDocument = ResumeDocument::find($conn, $idPessoaAtual); // Atribui um valor à variável PHP $resumeDocument.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Erro ao carregar vagas da pessoa: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $dashboardLoadError = 'Não foi possível carregar os dados de vagas e candidaturas. Atualize a página ou tente novamente em alguns minutos.'; // Exibe um aviso persistente na área principal.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

foreach ($vagasDisponiveis as &$vaga) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $vaga['detalhe'] = $vaga['descricao'] !== '' ? $vaga['descricao'] : 'Esta vaga ainda não possui uma descrição detalhada.'; // Atribui propriedade, resultado ou associação de chave e valor.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
unset($vaga); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
// Detalhe DevIN: Reaproveita a versão gerada/editada quando existir; sem JSON, usa os dados originais em curriculo.
$resumeContent = json_decode((string) ($resumeDocument['conteudo_json'] ?? ''), true); // Converte dados entre estrutura interna e representação JSON.
$resumeContent = is_array($resumeContent) ? $resumeContent : []; // Atribui um valor à variável PHP $resumeContent.
$possuiCurriculo = !empty($curriculoAtual['id_curriculo']) // Atribui um valor à variável PHP $possuiCurriculo.
    || !empty($resumeDocument['arquivo_caminho']) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    || !empty($resumeDocument['conteudo_json']); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
// Detalhe DevIN: Candidatos com currículo preenchido manualmente devem ver os campos mesmo sem gerar pela IA.
if ($resumeContent === [] && !empty($curriculoAtual['id_curriculo'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    $resumeContent = [ // Atribui um valor à variável PHP $resumeContent.
        'nome' => (string) ($curriculoAtual['nome_social'] ?? $nome), // Declara ou continua um valor literal usado pela instrução em andamento.
        'resumo' => '', // Declara ou continua um valor literal usado pela instrução em andamento.
        'formacao' => (string) ($curriculoAtual['grau_de_escolaridade'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
        'experiencia' => (string) ($curriculoAtual['experiencia'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
        'cursos' => (string) ($curriculoAtual['cursos'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
        'idiomas' => (string) ($curriculoAtual['idiomas'] ?? ''), // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$resumeContent['nome'] = (string) ($resumeContent['nome'] ?? $nome); // Atribui propriedade, resultado ou associação de chave e valor.
$hasResumeText = count(array_filter( // Atribui um valor à variável PHP $hasResumeText.
    ['resumo', 'formacao', 'experiencia', 'cursos', 'idiomas'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    static fn (string $field): bool => trim((string) ($resumeContent[$field] ?? '')) !== '' // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
)) > 0; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$hasResumePreview = $hasResumeText || !empty($resumeDocument['arquivo_nome']); // Atribui um valor à variável PHP $hasResumePreview.


?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="<?= h($idiomaAtual) ?>"> <!-- Declara elemento raiz do documento HTML. Contém dado dinâmico processado pelo PHP. -->

<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Dashboard Candidato</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/dashboard.css?v=<?= filemtime(__DIR__ . '/../css/dashboard.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <?php if ($pagina === 'mensagens'): ?>
        <link rel="stylesheet" href="../css/chat.css?v=<?= filemtime(__DIR__ . '/../css/chat.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
    <?php if (in_array($pagina, ['sobre', 'suporte'], true)): ?>
    <link rel="stylesheet" href="../css/support.css?v=<?= filemtime(__DIR__ . '/../css/support.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->

<body> <!-- Declara corpo visível da página. -->
    <main class="dashboard-shell page-<?= h($pagina) ?>" data-tipo="<?= h($tipo) ?>"> <!-- Declara conteúdo principal da página. Contém dado dinâmico processado pelo PHP. -->
        <?php if ($mensagemSenhaAlterada !== '' || $mensagemCadastro !== '' || $mensagemEmailSenha !== '' || $mensagemEmailCadastro !== '' || $mensagemCurriculoSalvo !== '' || $mensagemEmailCurriculo !== '' || $mensagemCurriculoEditado !== '' || $mensagemCurriculoErro !== ''): ?>
            <div class="dashboard-toast" data-auto-dismiss-toast role="status" aria-live="polite"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                <?php if ($mensagemSenhaAlterada !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h($mensagemSenhaAlterada) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemCadastro !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h($mensagemCadastro) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemEmailSenha !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--error" role="alert"><?= h($mensagemEmailSenha) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemEmailCadastro !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--error" role="alert"><?= h($mensagemEmailCadastro) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemCurriculoSalvo !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h($mensagemCurriculoSalvo) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemCurriculoEditado !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h($mensagemCurriculoEditado) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemCurriculoErro !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--error" role="alert"><?= h($mensagemCurriculoErro) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemEmailCurriculo !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--error" role="alert"><?= h($mensagemEmailCurriculo) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            </div> <!-- Fecha elemento div do documento. -->
        <?php endif; ?>
        <aside class="sidebar"> <!-- Declara conteúdo auxiliar. -->
            <div class="sidebar-topo"> <!-- Declara agrupamento de elementos. -->
                <a class="brand" href="pessoa.php"> <!-- Declara link de navegação. -->
                    <span class="brand-text">Dev<span>IN</span></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </a> <!-- Fecha elemento a do documento. -->
                <button class="menu-toggle" type="button" aria-label="Abrir ou fechar menu" aria-expanded="true" data-toggle-menu> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                    <span></span><span></span><span></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </button> <!-- Fecha elemento button do documento. -->
            </div> <!-- Fecha elemento div do documento. -->

            <nav class="menu-principal" aria-label="Menu principal"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
                <a class="<?= ativo($pagina, 'inicio') ?>" href="pessoa.php?pagina=inicio"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                    <?= dashboardIcon('home') ?><span class="menu-text">Início</span>
                </a> <!-- Fecha elemento a do documento. -->
                <a class="<?= ativo($pagina, 'vagas') ?>" href="pessoa.php?pagina=vagas"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                    <?= dashboardIcon('briefcase') ?><span class="menu-text">Minhas Vagas</span>
                </a> <!-- Fecha elemento a do documento. -->
                <a class="<?= ativo($pagina, 'curriculo') ?>" href="pessoa.php?pagina=curriculo"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                    <?= dashboardIcon('file') ?><span class="menu-text">Meu currículo</span>
                </a> <!-- Fecha elemento a do documento. -->
                <a class="<?= ativo($pagina, 'mensagens') ?>" href="pessoa.php?pagina=mensagens" data-messages-api="../php/mensagens_api.php"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                    <?= dashboardIcon('users') ?><span class="menu-text">Mensagens</span><span class="message-unread-badge" data-message-unread-badge hidden></span>
                </a> <!-- Fecha elemento a do documento. -->
                <!-- A boia identifica o suporte, diferente do ícone de denúncias. -->
                <a class="<?= ativo($pagina, 'suporte') ?>" href="pessoa.php?pagina=suporte" aria-label="Abrir central de suporte do DevIN"><?= dashboardIcon('lifebuoy') ?><span class="menu-text">Suporte</span></a> <!-- Declara link de navegação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <a class="<?= ativo($pagina, 'sobre') ?>" href="pessoa.php?pagina=sobre"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                    <?= dashboardIcon('info') ?><span class="menu-text">Sobre nós</span>
                </a> <!-- Fecha elemento a do documento. -->
            </nav> <!-- Fecha elemento nav do documento. -->

            <div class="conta"> <!-- Declara agrupamento de elementos. -->
                <details class="perfil-dropdown"> <!-- Declara elemento de marcação. -->
                    <summary class="perfil-link"> <!-- Declara elemento de marcação. -->
                        <?= profileAvatar($perfilAtual, 'avatar-mini') ?>
                        <span class="menu-text">Perfil</span> <!-- Declara trecho em linha. -->
                    </summary> <!-- Fecha elemento summary do documento. -->
                    <div class="perfil-menu"> <!-- Declara agrupamento de elementos. -->
                        <button type="button" data-open-profile aria-label="Meu perfil"> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                            <?= profileAvatar($perfilAtual, 'avatar-foto') ?>
                            <span class="menu-text">Meu perfil</span> <!-- Declara trecho em linha. -->
                        </button> <!-- Fecha elemento button do documento. -->
                        <button type="button" data-open-settings aria-label="Configurações"> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                            <?= dashboardIcon('settings') ?>
                            <span class="menu-text">Configurações</span> <!-- Declara trecho em linha. -->
                        </button> <!-- Fecha elemento button do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </details> <!-- Fecha elemento details do documento. -->
                <a class="sair" href="logout.php" data-confirm-logout="Tem certeza que deseja sair da sua conta?"> <!-- Declara link de navegação. -->
                    <?= dashboardIcon('logout') ?><span class="menu-text">Sair da Conta</span>
                </a> <!-- Fecha elemento a do documento. -->
            </div> <!-- Fecha elemento div do documento. -->
        </aside> <!-- Fecha elemento aside do documento. -->

        <section class="lista-area"> <!-- Declara seção temática. -->
            <!-- Feedback de perfil sempre visível, mesmo se a janela modal não abrir. -->
            <?php if (!empty($_SESSION['profile_error'])): ?>
                <div class="dashboard-toast dashboard-toast--error" role="alert"> <!-- Declara agrupamento de elementos. -->
                    <p class="dashboard-toast__msg dashboard-toast__msg--error"><?= h((string) $_SESSION['profile_error']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                    <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                </div> <!-- Fecha elemento div do documento. -->
            <?php endif; ?>
            <?php if (!empty($_SESSION['profile_success'])): ?>
                <div class="dashboard-toast dashboard-toast--success" role="status" aria-live="polite"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h((string) $_SESSION['profile_success']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                    <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                </div> <!-- Fecha elemento div do documento. -->
            <?php endif; ?>
            <?php if ($dashboardLoadError !== ''): ?>
                <div class="dashboard-toast dashboard-toast--error" role="alert"> <!-- Declara agrupamento de elementos. -->
                    <p class="dashboard-toast__msg dashboard-toast__msg--error"><?= h($dashboardLoadError) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                    <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                </div> <!-- Fecha elemento div do documento. -->
            <?php endif; ?>
 <!-- Declara seção temática. -->
            <?php if (!in_array($pagina, ['sobre', 'mensagens', 'curriculo', 'suporte'], true)): ?>
                <?= dashboardListHeader( // Combina execução de código com conteúdo HTML gerado dinamicamente.
                    $pagina, // Continua expressão ou bloco pertencente a marcação button.
                    $pagina === 'vagas' ? 'Minhas candidaturas' : ($pagina === 'perfil' ? 'Perfil' : 'Vagas'), // Atribui um valor à variável PHP $pagina.
                    'Pesquisar por vaga ...', // Declara ou continua um valor literal usado pela instrução em andamento.
                    $pagina === 'vagas' // Atribui um valor à variável PHP $pagina.
                        ? count($minhasCandidaturas) . (count($minhasCandidaturas) === 1 ? ' candidatura' : ' candidaturas') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : ($pagina === 'inicio' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            ? count($vagasDisponiveis) . (count($vagasDisponiveis) === 1 ? ' vaga' : ' vagas') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            : '') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ) ?>
                <?php if (in_array($pagina, ['inicio', 'vagas'], true)): ?>
                    <p class="list-section-label">Disponíveis</p> <!-- Declara parágrafo. -->
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($pagina === 'suporte'): ?>
                <?php require __DIR__ . '/components/support-user.php'; // Reutiliza o formulário e o histórico dentro do painel. ?>
            <?php elseif ($pagina === 'mensagens'): ?>
                <section class="chat-app" data-chat-app data-api="../php/mensagens_api.php" data-csrf="<?= h(csrfToken()) ?>"> <!-- Declara seção temática. Contém dado dinâmico processado pelo PHP. -->
                    <aside class="chat-contacts"> <!-- Declara conteúdo auxiliar. -->
                        <div class="chat-contacts-heading"> <!-- Declara agrupamento de elementos. -->
                            <h1>Mensagens</h1> <!-- Declara título principal. -->
                            <span class="chat-unread-total" data-chat-unread-total hidden></span> <!-- Declara trecho em linha. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <p class="chat-notification" data-chat-notification role="status" aria-live="polite"></p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
                        <label class="chat-search"> <!-- Declara rótulo associado a um campo. -->
                            <span class="sr-only">Buscar pessoas e empresas</span> <!-- Declara trecho em linha. -->
                            <input type="search" data-chat-search placeholder="Buscar pessoas e empresas"> <!-- Declara campo de entrada. -->
                        </label> <!-- Fecha elemento label do documento. -->
                        <p class="chat-status" data-chat-contacts-status role="status">Carregando contatos...</p> <!-- Declara parágrafo. -->
                        <nav class="chat-contact-list" data-chat-contacts aria-label="Contatos"></nav> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
                    </aside> <!-- Fecha elemento aside do documento. -->
                    <section class="chat-conversation" aria-label="Conversa"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
                        <header class="chat-conversation-header" data-chat-header> <!-- Declara cabeçalho da seção ou página. -->
                            <button class="chat-back-to-contacts" type="button" data-chat-back aria-label="Voltar para contatos">←</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                            <div class="chat-header-contact"> <!-- Declara agrupamento de elementos. -->
                                <span class="chat-header-avatar" data-chat-avatar aria-hidden="true"></span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. -->
                                <span class="chat-header-copy"> <!-- Declara trecho em linha. -->
                                    <button class="chat-profile-trigger" type="button" data-chat-profile-open disabled data-chat-title aria-label="Ver perfil">Escolha alguém para conversar</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                                    <span data-chat-subtitle>Mensagens privadas entre usuários da DevIN</span> <!-- Declara trecho em linha. -->
                                </span> <!-- Fecha elemento span do documento. -->
                            </div> <!-- Fecha elemento div do documento. -->
                            <details class="chat-conversation-menu"> <!-- Declara elemento de marcação. -->
                                <summary data-chat-menu-toggle aria-label="Opções da conversa" aria-expanded="false">⋮</summary> <!-- Declara elemento de marcação. Inclui atributos de acessibilidade. -->
                                <div class="chat-conversation-menu-items"> <!-- Declara agrupamento de elementos. -->
                                    <button class="chat-delete-conversation" type="button" data-chat-delete-conversation disabled>Excluir conversa</button> <!-- Declara botão de ação. -->
                                </div> <!-- Fecha elemento div do documento. -->
                            </details> <!-- Fecha elemento details do documento. -->
                        </header> <!-- Fecha elemento header do documento. -->
                        <div class="chat-messages" data-chat-messages role="log" aria-live="polite" aria-relevant="additions text"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                            <p class="chat-empty">Selecione um contato para iniciar ou continuar uma conversa.</p> <!-- Declara parágrafo. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <form class="chat-composer" data-chat-form> <!-- Declara formulário de entrada de dados. -->
                            <label class="sr-only" for="chat-message">Sua mensagem</label> <!-- Declara rótulo associado a um campo. -->
                            <textarea id="chat-message" name="message" maxlength="2000" placeholder="Escreva uma mensagem..." required disabled data-chat-input></textarea> <!-- Declara campo de texto multilinha. -->
                            <button type="submit" disabled data-chat-send>Enviar</button> <!-- Declara botão de ação. -->
                        </form> <!-- Fecha elemento form do documento. -->
                        <p class="chat-status chat-send-status" data-chat-send-status role="status"></p> <!-- Declara parágrafo. -->
                    </section> <!-- Fecha elemento section do documento. -->
                </section> <!-- Fecha elemento section do documento. -->
                <dialog class="chat-profile-dialog" data-chat-profile-dialog aria-labelledby="chatProfileName"> <!-- Declara elemento de marcação. Inclui atributos de acessibilidade. -->
                    <div class="chat-profile-dialog__content"> <!-- Declara agrupamento de elementos. -->
                        <button class="chat-profile-dialog__close" type="button" data-chat-profile-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                        <div class="chat-profile-dialog__identity"> <!-- Declara agrupamento de elementos. -->
                            <span class="chat-profile-dialog__avatar" data-chat-profile-avatar aria-hidden="true"></span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. -->
                            <div> <!-- Declara agrupamento de elementos. -->
                                <h2 id="chatProfileName" data-chat-profile-name></h2> <!-- Declara subtítulo de segundo nível. -->
                                <p data-chat-profile-type></p> <!-- Declara parágrafo. -->
                            </div> <!-- Fecha elemento div do documento. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <p class="chat-profile-dialog__privacy">Este perfil simplificado mostra apenas o nome e o tipo de conta.</p> <!-- Declara parágrafo. -->
                        <p class="chat-profile-dialog__deleted" data-chat-profile-deleted hidden role="status" aria-live="polite"></p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
                        <button class="chat-profile-dialog__report-button" type="button" data-chat-profile-report-open>Denunciar perfil</button> <!-- Declara botão de ação. -->
                        <div class="dashboard-feedback-toast chat-profile-feedback" data-feedback-toast hidden role="status" aria-live="polite"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                            <p class="dashboard-toast__msg" data-chat-profile-status data-feedback-message></p> <!-- Declara parágrafo. -->
                            <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                        </div> <!-- Fecha elemento div do documento. -->
                        <form class="chat-profile-report-form" data-chat-profile-report-form hidden> <!-- Declara formulário de entrada de dados. -->
                            <label for="chat-profile-report-reason">Motivo</label> <!-- Declara rótulo associado a um campo. -->
                            <select id="chat-profile-report-reason" required data-chat-profile-reason> <!-- Declara seleção de opções. -->
                                <option value="">Selecione um motivo</option> <!-- Declara opção selecionável. -->
                                <option value="assedio">Assédio ou comportamento abusivo</option> <!-- Declara opção selecionável. -->
                                <option value="fraude">Fraude ou golpe</option> <!-- Declara opção selecionável. -->
                                <option value="falsidade">Informações falsas</option> <!-- Declara opção selecionável. -->
                                <option value="conteudo_inadequado">Conteúdo inadequado</option> <!-- Declara opção selecionável. -->
                                <option value="outro">Outro</option> <!-- Declara opção selecionável. -->
                            </select> <!-- Fecha elemento select do documento. -->
                            <label for="chat-profile-report-details">Detalhes</label> <!-- Declara rótulo associado a um campo. -->
                            <textarea id="chat-profile-report-details" maxlength="1000" required data-chat-profile-details placeholder="Explique por que este perfil deve ser analisado."></textarea> <!-- Declara campo de texto multilinha. -->
                            <div class="chat-profile-report-form__actions"> <!-- Declara agrupamento de elementos. -->
                                <button type="button" data-chat-profile-report-cancel>Cancelar</button> <!-- Declara botão de ação. -->
                                <button type="submit" data-chat-profile-submit>Enviar denúncia</button> <!-- Declara botão de ação. -->
                            </div> <!-- Fecha elemento div do documento. -->
                        </form> <!-- Fecha elemento form do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </dialog> <!-- Fecha elemento dialog do documento. -->
            <?php elseif ($pagina === 'curriculo'): ?>
                <section class="dashboard-resume"> <!-- Declara seção temática. -->
                    <header class="dashboard-resume__header"> <!-- Declara cabeçalho da seção ou página. -->
                        <div class="dashboard-resume__heading"> <!-- Declara agrupamento de elementos. -->
                            <h1><?= $possuiCurriculo ? 'Seu currículo' : 'Adicione um currículo para se candidatar' ?></h1> <!-- Declara título principal. Contém dado dinâmico processado pelo PHP. -->
                            <p><?= $possuiCurriculo ? 'Revise, edite e baixe seu documento. Você pode substituir o arquivo enviado quando quiser.' : 'Você pode enviar um arquivo pronto ou criar um currículo com ajuda da IA.' ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                        </div> <!-- Fecha elemento div do documento. -->
                    </header> <!-- Fecha elemento header do documento. -->

                    <?php if (!$possuiCurriculo): ?>
                        <section class="dashboard-resume__missing" aria-labelledby="resume-missing-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
                            <span class="dashboard-resume__missing-icon"><?= dashboardIcon('file') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                            <h2 id="resume-missing-title">Ainda não há currículo nesta conta</h2> <!-- Declara subtítulo de segundo nível. -->
                            <p>Para se candidatar às vagas, envie um PDF/Word ou preencha seus dados para criar um currículo.</p> <!-- Declara parágrafo. -->
                            <div class="dashboard-resume__options"> <!-- Declara agrupamento de elementos. -->
                                <a class="dashboard-resume__option" href="curriculo_upload.php"> <!-- Declara link de navegação. -->
                                    <span class="dashboard-resume__action-icon"><?= dashboardIcon('upload') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                    <strong>Enviar arquivo pronto</strong> <!-- Declara elemento de marcação. -->
                                    <small>PDF ou Word que você já tem</small> <!-- Declara elemento de marcação. -->
                                </a> <!-- Fecha elemento a do documento. -->
                                <a class="dashboard-resume__option" href="cadastrar_curriculo.php?ia=1"> <!-- Declara link de navegação. -->
                                    <span class="dashboard-resume__action-icon"><?= dashboardIcon('sparkle') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                    <strong>Criar com ajuda da IA</strong> <!-- Declara elemento de marcação. -->
                                    <small>Preencha seus dados e a IA monta o texto</small> <!-- Declara elemento de marcação. -->
                                </a> <!-- Fecha elemento a do documento. -->
                            </div> <!-- Fecha elemento div do documento. -->
                            <ol class="dashboard-resume__steps"> <!-- Declara elemento de marcação. -->
                                <li><b>1</b><span>Adicione seu currículo</span></li> <!-- Declara item da lista. A linha reúne múltiplos elementos. -->
                                <li><b>2</b><span>Empresas veem seu perfil completo</span></li> <!-- Declara item da lista. A linha reúne múltiplos elementos. -->
                                <li><b>3</b><span>Candidate-se às vagas com um clique</span></li> <!-- Declara item da lista. A linha reúne múltiplos elementos. -->
                            </ol> <!-- Fecha elemento ol do documento. -->
                        </section> <!-- Fecha elemento section do documento. -->
                    <?php else: ?>
                    <div class="dashboard-resume__content"> <!-- Declara agrupamento de elementos. -->
                        <div class="dashboard-resume__side"> <!-- Declara agrupamento de elementos. -->
                            <section class="dashboard-resume__card" aria-labelledby="resume-actions-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
                                <h2 id="resume-actions-title" class="dashboard-resume__card-title">Gerenciar currículo</h2> <!-- Declara subtítulo de segundo nível. -->
                                <div class="dashboard-resume__actions"> <!-- Declara agrupamento de elementos. -->
                                    <?php if ($hasResumeText): ?>
                                        <button class="dashboard-resume__action" type="button" data-print-resume> <!-- Declara botão de ação. -->
                                            <span class="dashboard-resume__action-icon"><?= dashboardIcon('printer') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                            <span>Baixar / Imprimir PDF</span> <!-- Declara trecho em linha. -->
                                        </button> <!-- Fecha elemento button do documento. -->
                                        <a class="dashboard-resume__action" href="curriculo_exportar.php?formato=docx"> <!-- Declara link de navegação. -->
                                            <span class="dashboard-resume__action-icon"><?= dashboardIcon('download') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                            <span>Baixar DOCX</span> <!-- Declara trecho em linha. -->
                                        </a> <!-- Fecha elemento a do documento. -->
                                    <?php endif; ?>
                                    <?php if (!empty($resumeDocument['arquivo_caminho'])): ?>
                                        <a class="dashboard-resume__action" href="curriculo_baixar.php"> <!-- Declara link de navegação. -->
                                            <span class="dashboard-resume__action-icon"><?= dashboardIcon('download') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                            <span>Baixar arquivo original</span> <!-- Declara trecho em linha. -->
                                        </a> <!-- Fecha elemento a do documento. -->
                                    <?php endif; ?>
                                    <a class="dashboard-resume__action" href="curriculo_upload.php"> <!-- Declara link de navegação. -->
                                        <span class="dashboard-resume__action-icon"><?= dashboardIcon('upload') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                        <span>Substituir currículo</span> <!-- Declara trecho em linha. -->
                                    </a> <!-- Fecha elemento a do documento. -->
                                    <a class="dashboard-resume__action" href="cadastrar_curriculo.php"> <!-- Declara link de navegação. -->
                                        <span class="dashboard-resume__action-icon"><?= dashboardIcon('edit') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                        <span>Editar nome e dados</span> <!-- Declara trecho em linha. -->
                                    </a> <!-- Fecha elemento a do documento. -->
                                </div> <!-- Fecha elemento div do documento. -->
                            </section> <!-- Fecha elemento section do documento. -->

                            <section class="dashboard-resume__card dashboard-resume__card--ai dashboard-resume__generator" aria-labelledby="resume-generator-title" data-resume-csrf="<?= h(csrfToken()) ?>" data-resume-auto-generate="<?= $gerarCurriculoAutomaticamente ? 'true' : 'false' ?>"> <!-- Declara seção temática. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
                                <div class="dashboard-resume__card-head"> <!-- Declara agrupamento de elementos. -->
                                    <span class="dashboard-resume__generator-icon" aria-hidden="true"><?= dashboardIcon('sparkle') ?></span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
                                    <h2 id="resume-generator-title" class="dashboard-resume__card-title">Editar ou melhorar</h2> <!-- Declara subtítulo de segundo nível. -->
                                </div> <!-- Fecha elemento div do documento. -->
                                <p class="dashboard-resume__lead">Usaremos seu nome social, escolaridade, cursos, experiência e idiomas para criar um currículo claro e profissional. A IA não deve inventar dados; confira o texto antes de usar.</p> <!-- Declara parágrafo. -->
                                <label class="dashboard-resume__consent"> <!-- Declara rótulo associado a um campo. -->
                                    <input type="checkbox" data-resume-consent> <!-- Declara campo de entrada. -->
                                    <span>Entendo que, ao gerar, os dados do meu currículo serão enviados ao Google Gemini para criar o texto. A chave da API fica protegida no servidor.</span> <!-- Declara trecho em linha. -->
                                </label> <!-- Fecha elemento label do documento. -->
                                <?php if (!empty($curriculoAtual['id_curriculo'])): ?>
                                    <button class="dashboard-resume__button dashboard-resume__button--primary" type="button" data-generate-resume disabled>✦ Gerar com IA</button> <!-- Declara botão de ação. -->
                                <?php endif; ?>
                                <p class="dashboard-resume__status" data-resume-status role="status" aria-live="polite">Seus dados só serão enviados quando você confirmar e solicitar a geração.</p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
                                <p class="dashboard-resume__privacy">A geração envia os dados ao Google Gemini somente após consentimento e pode consumir cota da chave configurada pelo DevIN.</p> <!-- Declara parágrafo. -->
                            </section> <!-- Fecha elemento section do documento. -->

                            <details class="dashboard-resume__card dashboard-resume__editor"> <!-- Declara elemento de marcação. -->
                                <summary>Editar conteúdo do currículo</summary> <!-- Declara elemento de marcação. -->
                                <form method="post"> <!-- Declara formulário de entrada de dados. -->
                                    <input type="hidden" name="action" value="update_resume_content"> <!-- Declara campo de entrada. -->
                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <?php foreach (['resumo' => 'Resumo profissional', 'formacao' => 'Formação', 'experiencia' => 'Experiência profissional', 'cursos' => 'Cursos e certificações', 'idiomas' => 'Idiomas'] as $field => $label): ?>
                                        <label><?= h($label) ?><textarea name="resume[<?= h($field) ?>]" maxlength="6000"><?= h((string) ($resumeContent[$field] ?? '')) ?></textarea></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                                    <?php endforeach; ?>
                                    <button class="dashboard-resume__button dashboard-resume__button--primary" type="submit">Salvar alterações</button> <!-- Declara botão de ação. -->
                                </form> <!-- Fecha elemento form do documento. -->
                            </details> <!-- Fecha elemento details do documento. -->

                            <form class="dashboard-resume__danger" method="post" onsubmit="return confirm('Excluir seu currículo? Você precisará adicionar outro para se candidatar.');"> <!-- Declara formulário de entrada de dados. Vincula um evento da interface. -->
                                <input type="hidden" name="action" value="delete_resume"> <!-- Declara campo de entrada. -->
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <button class="dashboard-resume__danger-button" type="submit"><?= dashboardIcon('trash') ?><span>Excluir currículo</span></button> <!-- Declara botão de ação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                            </form> <!-- Fecha elemento form do documento. -->
                        </div> <!-- Fecha elemento div do documento. -->

                        <article class="dashboard-resume__paper<?= $hasResumePreview ? '' : ' dashboard-resume__paper--empty' ?>" data-resume-output aria-label="Prévia do currículo" aria-live="polite"> <!-- Declara conteúdo independente. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
                            <div class="dashboard-resume__empty-state" data-resume-empty <?= $hasResumePreview ? 'hidden' : '' ?>> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
                                <span aria-hidden="true">▤</span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. -->
                                <h2>Seu currículo aparecerá aqui</h2> <!-- Declara subtítulo de segundo nível. -->
                                <p>Confirme o envio dos dados e clique em <strong>Gerar currículo com IA</strong>.</p> <!-- Declara parágrafo. A linha reúne múltiplos elementos. -->
                            </div> <!-- Fecha elemento div do documento. -->
                            <div data-resume-content <?= $hasResumePreview ? '' : 'hidden' ?>> <!-- Declara agrupamento de elementos. Contém dado dinâmico processado pelo PHP. -->
                                <h2><?= h($resumeContent['nome']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                                <?php foreach (['resumo' => 'Resumo profissional', 'formacao' => 'Formação', 'experiencia' => 'Experiência profissional', 'cursos' => 'Cursos e certificações', 'idiomas' => 'Idiomas'] as $field => $label): ?>
                                    <?php if (trim((string) ($resumeContent[$field] ?? '')) !== ''): ?>
                                        <section class="dashboard-resume__section"> <!-- Declara seção temática. -->
                                            <h3><?= h($label) ?></h3> <!-- Declara subtítulo de terceiro nível. Contém dado dinâmico processado pelo PHP. -->
                                            <p><?= h((string) $resumeContent[$field]) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                                        </section> <!-- Fecha elemento section do documento. -->
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php if (!empty($resumeDocument['arquivo_nome'])): ?>
                                    <section class="dashboard-resume__section dashboard-resume__file"> <!-- Declara seção temática. -->
                                        <div class="dashboard-resume__file-bar"> <!-- Declara agrupamento de elementos. -->
                                            <span class="dashboard-resume__file-icon"><?= dashboardIcon('file') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                            <div class="dashboard-resume__file-info"> <!-- Declara agrupamento de elementos. -->
                                                <small>Arquivo enviado</small> <!-- Declara elemento de marcação. -->
                                                <strong><?= h((string) $resumeDocument['arquivo_nome']) ?></strong> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                                            </div> <!-- Fecha elemento div do documento. -->
                                            <a href="curriculo_baixar.php">Abrir ou baixar arquivo original</a> <!-- Declara link de navegação. -->
                                        </div> <!-- Fecha elemento div do documento. -->
                                        <iframe class="dashboard-resume__uploaded-preview" src="curriculo_visualizar.php" title="Prévia do currículo enviado" loading="lazy"></iframe> <!-- Declara elemento de marcação. -->
                                    </section> <!-- Fecha elemento section do documento. -->
                                <?php endif; ?>
                            </div> <!-- Fecha elemento div do documento. -->
                        </article> <!-- Fecha elemento article do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->
                    <?php endif; ?>
                </section> <!-- Fecha elemento section do documento. -->
            <?php elseif ($pagina === 'sobre'): ?>
                <?= aboutPage() ?>
                <!-- Acesso flutuante rápido na seção Sobre nós; destino exige login. -->
                <a class="support-floating-help" href="pessoa.php?pagina=suporte" aria-label="Pedir ajuda ao Suporte DevIN"> <!-- Declara link de navegação. Inclui atributos de acessibilidade. -->
                    <?= dashboardIcon('lifebuoy') ?><span>Ajuda</span>
                </a> <!-- Fecha elemento a do documento. -->
            <?php elseif ($pagina === 'perfil'): ?>
                <section class="perfil-card"> <!-- Declara seção temática. -->
                    <a class="fechar-card" href="pessoa.php?pagina=inicio">×</a> <!-- Declara link de navegação. -->
                    <div class="perfil-topo"> <!-- Declara agrupamento de elementos. -->
                        <?= profileAvatar($perfilAtual, 'avatar-grande') ?>
                        <div> <!-- Declara agrupamento de elementos. -->
                            <strong><?= h($nome) ?></strong> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                            <small><?= h($email) ?></small> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                        </div> <!-- Fecha elemento div do documento. -->
                    </div> <!-- Fecha elemento div do documento. -->
                    <button class="btn primary" type="button" data-open-profile>Editar perfil</button> <!-- Declara botão de ação. -->
                    <!-- Ferramentas de conta compartilhadas e autorizadas por tipo. -->
                    <?php require __DIR__ . '/components/profile-tools.php'; ?>
 <!-- Declara botão de ação. -->
                </section> <!-- Fecha elemento section do documento. -->
            <?php elseif ($pagina === 'vagas'): ?>
                <?php if (!empty($_SESSION['job_error'])): ?>
                    <p class="form-error"><?= h($_SESSION['job_error']); unset($_SESSION['job_error']); ?> <a href="pessoa.php?pagina=curriculo">Abrir Meu currículo</a></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <?php endif; ?>
                <?php if (!empty($_SESSION['job_success'])): ?>
                    <p class="form-success"><?= h($_SESSION['job_success']); unset($_SESSION['job_success']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if (!$minhasCandidaturas): ?>
                    <p class="empty-state">Você ainda não se candidatou a nenhuma vaga.</p> <!-- Declara parágrafo. -->
                <?php endif; ?>
                <?php foreach ($minhasCandidaturas as $vaga): ?>
                    <?php // Abre código PHP interpretado no servidor.
                    $applicationId = (int)$vaga['id_candidatura']; // Atribui um valor à variável PHP $applicationId.
                    $employment = $employmentConfirmations[$applicationId] ?? null; // Atribui um valor à variável PHP $employment.
                    $estado = EmploymentWorkflow::state($vaga['status'], $employment, isset($applicationWithdrawals[$applicationId])); // Atribui um valor à variável PHP $estado.
                    $estadoLabel = EmploymentWorkflow::stateLabel($estado); // Atribui um valor à variável PHP $estadoLabel.
                    ?>
                    <article class="item-card" data-detail="<?= h($vaga['descricao'] ?: 'Sem descrição informada.') ?>" data-job-title="<?= h($vaga['titulo']) ?>" data-detail-role="<?= h('Candidatura para ' . $vaga['empresa']) ?>" data-detail-meta="<?= h($estadoLabel) ?>" data-detail-tags="Candidatura|<?= h($estadoLabel) ?>|<?= h($vaga['empresa']) ?>" data-detail-experience="<?= h('Candidatura::Status ' . $estadoLabel) ?>"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                        <span class="card-avatar"><?= dashboardIcon('briefcase') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <div> <!-- Declara agrupamento de elementos. -->
                            <h2><?= h($vaga['empresa']) ?> · <?= h($vaga['titulo']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                            <p><?= h($vaga['descricao'] ?: 'Sem descrição informada.') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                            <?= dashboardCardTags('Candidatura|' . $vaga['empresa']) ?>
                        </div> <!-- Fecha elemento div do documento. -->
                        <span class="status <?= h(EmploymentWorkflow::stateClass($estado)) ?>"><?= h($estadoLabel) ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <?php if ($employmentReady && $estado === 'aguardando_confirmacao'): ?>
                            <form method="post" onsubmit="return confirm('Confirmar que você foi contratado(a)? Suas outras candidaturas pendentes só serão encerradas se selecionar a opção abaixo.');"> <!-- Declara formulário de entrada de dados. Vincula um evento da interface. -->
                                <input type="hidden" name="action" value="confirm_hiring"> <!-- Declara campo de entrada. -->
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <input type="hidden" name="id_candidatura" value="<?= $applicationId ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <label><input type="checkbox" name="close_others" value="1"> Encerrar minhas outras candidaturas pendentes (opcional)</label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
                                <button class="btn success" type="submit">Confirmar minha contratação</button> <!-- Declara botão de ação. -->
                            </form> <!-- Fecha elemento form do documento. -->
                        <?php endif; ?>
                    </article> <!-- Fecha elemento article do documento. -->
                <?php endforeach; ?>
            <?php else: ?>
                <?php if (!empty($_SESSION['job_error'])): ?>
                    <p class="form-error"><?= h($_SESSION['job_error']); unset($_SESSION['job_error']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if (!empty($_SESSION['job_success'])): ?>
                    <p class="form-success"><?= h($_SESSION['job_success']); unset($_SESSION['job_success']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if (!$vagasDisponiveis): ?>
                    <p class="empty-state">Ainda não há vagas publicadas.</p> <!-- Declara parágrafo. -->
                <?php endif; ?>
                <?php foreach ($vagasDisponiveis as $vaga): ?>
                    <?php $jaSeCandidatou = isset($vagasCandidatadas[(int) $vaga['id_vaga']]); ?>
                    <?php $vagaEncerrada = !empty($vaga['encerrada_em']); ?>
                    <?php $estadoVaga = $vagasCandidatadas[(int)$vaga['id_vaga']] ?? null; ?>
                    <?php $statusVaga = $jaSeCandidatou ? EmploymentWorkflow::stateLabel($estadoVaga) : ($vagaEncerrada ? 'Vaga encerrada' : 'Vaga disponível'); ?>
                    <?php $salarioExibido = (float) $vaga['salario_mensal'] > 0 ? 'R$ ' . number_format((float) $vaga['salario_mensal'], 2, ',', '.') : 'A combinar'; ?>
                    <?php $limiteExibido = (int) $vaga['limite_aprovados'] > 0 ? (string) $vaga['limite_aprovados'] : 'Sem limite'; ?>
                    <?php $prazoVagaExibido = !empty($vaga['data_encerramento']) ? date('d/m/Y H:i', strtotime($vaga['data_encerramento'])) : ''; ?>
                    <?php $vagasRestantes = (int) $vaga['limite_aprovados'] > 0 ? (string) max((int) $vaga['limite_aprovados'] - (int) $vaga['candidaturas_aprovadas'], 0) : 'Sem limite'; ?>
                    <?php $detalheExperienciaItens = [ // Abre código PHP interpretado no servidor.
                        $jaSeCandidatou ? $statusVaga . '::Você já se candidatou a esta vaga' : ($vagaEncerrada ? 'Vaga encerrada' : 'Vaga publicada::Confira os requisitos e envie sua candidatura'), // Continua expressão ou bloco pertencente a marcação p.
                        'Salário mensal::' . $salarioExibido, // Declara ou continua um valor literal usado pela instrução em andamento.
                        'Limite de vagas::' . $limiteExibido, // Declara ou continua um valor literal usado pela instrução em andamento.
                        'Aprovadas::' . (int) $vaga['candidaturas_aprovadas'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'Recusadas::' . (int) $vaga['candidaturas_recusadas'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'Em análise::' . (int) $vaga['candidaturas_em_analise'], // Declara ou continua um valor literal usado pela instrução em andamento.
                        'Vagas restantes::' . $vagasRestantes, // Declara ou continua um valor literal usado pela instrução em andamento.
                    ]; ?>
                    <?php if ($prazoVagaExibido !== ''): ?>
                        <?php $detalheExperienciaItens[] = 'Data de encerramento::' . $prazoVagaExibido; ?>
                    <?php endif; ?>
                    <?php $detalheExperiencia = implode('|', $detalheExperienciaItens); ?>
                    <article class="item-card" data-detail="<?= h($vaga['detalhe']) ?>" data-job-title="<?= h($vaga['titulo']) ?>" data-detail-role="<?= h($vaga['empresa']) ?>" data-detail-tags="<?= h($statusVaga) ?>|<?= h($vaga['empresa']) ?>" data-detail-experience="<?= h($detalheExperiencia) ?>" data-application-summary="true" data-report-job-id="<?= (int) $vaga['id_vaga'] ?>" data-detail-action-label="Candidatar-se" data-chat-type="empresa" data-chat-id="<?= (int) $vaga['id_empresa'] ?>"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                        <span class="card-avatar"><?= dashboardIcon('briefcase') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <div> <!-- Declara agrupamento de elementos. -->
                            <h2><?= h($vaga['empresa']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                            <p><?= h($vaga['titulo']) ?> · <?= h($vaga['descricao'] ?: 'Sem descrição informada.') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                            <p class="job-compensation"><span>Salário mensal:</span> <strong><?= h($salarioExibido) ?></strong> · <span>Limite de vagas:</span> <strong><?= h($limiteExibido) ?></strong> · <span>Vagas restantes:</span> <strong><?= h($vagasRestantes) ?></strong></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                            <?php if ($prazoVagaExibido !== ''): ?><p class="job-deadline">Candidaturas até: <?= h($prazoVagaExibido) ?></p><?php endif; ?>
                            <?= dashboardCardTags($statusVaga . '|' . $vaga['empresa']) ?>
                        </div> <!-- Fecha elemento div do documento. -->
                        <div class="card-actions"> <!-- Declara agrupamento de elementos. -->
                            <form method="post"> <!-- Declara formulário de entrada de dados. -->
                                <input type="hidden" name="action" value="apply_job"> <!-- Declara campo de entrada. -->
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <input type="hidden" name="id_vaga" value="<?= (int) $vaga['id_vaga'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <?php if ($jaSeCandidatou): ?>
                                    <button class="btn applied" type="button" disabled><?= h($statusVaga) ?></button> <!-- Declara botão de ação. Contém dado dinâmico processado pelo PHP. -->
                                <?php elseif ($vagaEncerrada): ?>
                                    <button class="btn applied" type="button" disabled>Vaga encerrada</button> <!-- Declara botão de ação. -->
                                <?php elseif (!$possuiCurriculo): ?>
                                    <button class="btn applied" type="button" disabled>Adicione um currículo</button> <!-- Declara botão de ação. -->
                                <?php else: ?>
                                    <button class="btn primary" type="submit" data-detail-action-target>Candidatar-se</button> <!-- Declara botão de ação. -->
                                <?php endif; ?>
                            </form> <!-- Fecha elemento form do documento. -->
                            <button class="btn primary" type="button" data-start-chat data-chat-type="empresa" data-chat-id="<?= (int) $vaga['id_empresa'] ?>">Conversar</button> <!-- Declara botão de ação. Contém dado dinâmico processado pelo PHP. -->
                        </div> <!-- Fecha elemento div do documento. -->
                    </article> <!-- Fecha elemento article do documento. -->
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if ($pagina === 'sobre'): ?>
                <?php require __DIR__ . '/components/dashboard-footer.php'; ?>
            <?php endif; ?>
        </section> <!-- Fecha elemento section do documento. -->

        <?php if (!in_array($pagina, ['sobre', 'perfil', 'mensagens', 'curriculo', 'suporte'], true)): ?>
            <?= dashboardDetailPanel() ?>
        <?php elseif ($pagina !== 'mensagens' && $pagina !== 'suporte'): ?>
            <aside class="detalhe-area"> <!-- Declara conteúdo auxiliar. -->
                <?php if ($pagina === 'sobre'): ?>
                    <h2>Contato</h2> <!-- Declara subtítulo de segundo nível. -->
                    <p>Fale com a equipe DevIN para conhecer melhor o projeto.</p> <!-- Declara parágrafo. -->
                <?php elseif ($pagina === 'perfil'): ?>
                    <h2 id="detailTitle">Detalhes da vaga</h2> <!-- Declara subtítulo de segundo nível. -->
                    <p>Use este espaço para visualizar detalhes da vaga.</p> <!-- Declara parágrafo. -->
                    <button class="btn primary fixed-action" type="button">Candidatar-se</button> <!-- Declara botão de ação. -->
                <?php endif; ?>
            </aside> <!-- Fecha elemento aside do documento. -->
        <?php endif; ?>
    </main> <!-- Fecha elemento main do documento. -->

    <!-- Modal Editar Perfil -->
    <dialog class="settings-modal profile-modal" id="profileModal" aria-labelledby="profileModalTitle"> <!-- Declara elemento de marcação. Inclui atributos de acessibilidade. -->
        <form method="post" class="modal-form profile-form" enctype="multipart/form-data"> <!-- Declara formulário de entrada de dados. -->
            <button class="modal-close" type="button" data-close-modal aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            <h2 class="sr-only" id="profileModalTitle">Meu perfil</h2> <!-- Declara subtítulo de segundo nível. -->
            <?php if (!empty($_SESSION['profile_error'])): ?>
                <p class="form-error"><?= h($_SESSION['profile_error']); unset($_SESSION['profile_error']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>
            <?php if (!empty($_SESSION['profile_success'])): ?>
                <p class="form-success"><?= h($_SESSION['profile_success']); unset($_SESSION['profile_success']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>
            <input type="hidden" name="action" value="update_profile"> <!-- Declara campo de entrada. -->
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
            <div class="profile-summary"> <!-- Declara agrupamento de elementos. -->
                <label class="profile-photo" aria-label="Alterar foto de perfil"> <!-- Declara rótulo associado a um campo. Inclui atributos de acessibilidade. -->
                    <?= profileAvatar($perfilAtual, 'profile-photo-preview') ?>
                    <span class="photo-edit" aria-hidden="true">✎</span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. -->
                    <input name="foto" type="file" accept="image/png,image/jpeg,image/webp"> <!-- Declara campo de entrada. -->
                </label> <!-- Fecha elemento label do documento. -->
                <div> <!-- Declara agrupamento de elementos. -->
                    <strong><?= h($perfilAtual['nome']) ?></strong> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                    <small><?= h($perfilAtual['email']) ?></small> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                </div> <!-- Fecha elemento div do documento. -->
            </div> <!-- Fecha elemento div do documento. -->
            <div class="profile-fields"> <!-- Declara agrupamento de elementos. -->
                <label>Nome<input name="nome" type="text" value="<?= h($perfilAtual['nome']) ?>" required></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <label>E-mail da conta<input name="email" type="email" value="<?= h($perfilAtual['email']) ?>" maxlength="254" autocomplete="email" required></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <label>Senha atual (somente para alterar e-mail)<input name="senha_atual" type="password" autocomplete="current-password" maxlength="256" placeholder="Confirme sua senha se mudar o e-mail"></label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
                <label>Celular<input name="telefone" type="tel" inputmode="numeric" maxlength="15" pattern="[0-9]{10,11}|\([0-9]{2}\) [0-9]{4,5}-[0-9]{4}|0[38]00 [0-9]{3} [0-9]{4}" value="<?= h($perfilAtual['telefone'] ?? '') ?>" required></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <label>CEP<input name="cep" type="text" inputmode="numeric" maxlength="9" pattern="[0-9]{5}-?[0-9]{3}" value="<?= h($perfilAtual['cep'] ?? '') ?>" required></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
            </div> <!-- Fecha elemento div do documento. -->
            <button class="profile-save" type="submit">Salvar</button> <!-- Declara botão de ação. -->
        </form> <!-- Fecha elemento form do documento. -->
    </dialog> <!-- Fecha elemento dialog do documento. -->

    <!-- Modal Configurações -->
    <dialog class="settings-modal" id="settingsModal" aria-labelledby="settingsModalTitle"> <!-- Declara elemento de marcação. Inclui atributos de acessibilidade. -->
        <form method="post" class="modal-form settings-form"> <!-- Declara formulário de entrada de dados. -->
            <button class="modal-close" type="button" data-close-modal aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            <h2 id="settingsModalTitle">Configurações</h2> <!-- Declara subtítulo de segundo nível. -->
            <p class="settings-description">Personalize o idioma da interface da sua conta.</p> <!-- Declara parágrafo. -->
            <?php if (!empty($_SESSION['settings_error'])): ?>
                <p class="form-error" role="alert"><?= h($_SESSION['settings_error']); unset($_SESSION['settings_error']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>
            <?php if (!empty($_SESSION['settings_success'])): ?>
                <p class="form-success" role="status"><?= h($_SESSION['settings_success']); unset($_SESSION['settings_success']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
            <?php endif; ?>
            <label for="settingsLanguage">Idioma <!-- Declara rótulo associado a um campo. -->
                <select id="settingsLanguage" name="idioma"> <!-- Declara seleção de opções. -->
                    <option value="pt-BR" <?= $idiomaAtual === 'pt-BR' ? 'selected' : '' ?>>Português</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                    <option value="en" <?= $idiomaAtual === 'en' ? 'selected' : '' ?>>Inglês</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                    <option value="es" <?= $idiomaAtual === 'es' ? 'selected' : '' ?>>Espanhol</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                </select> <!-- Fecha elemento select do documento. -->
                <small>Escolha o idioma usado na sua experiência na DevIN.</small> <!-- Declara elemento de marcação. -->
            </label> <!-- Fecha elemento label do documento. -->
            <input type="hidden" name="action" value="update_settings"> <!-- Declara campo de entrada. -->
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
            <button class="btn primary settings-save" type="submit">Salvar alterações</button> <!-- Declara botão de ação. -->
        </form> <!-- Fecha elemento form do documento. -->
        <section class="settings-danger-zone"> <!-- Declara seção temática. -->
            <div> <!-- Declara agrupamento de elementos. -->
                <h3>Excluir conta</h3> <!-- Declara subtítulo de terceiro nível. -->
                <p>Essa ação é permanente e não pode ser desfeita.</p> <!-- Declara parágrafo. -->
            </div> <!-- Fecha elemento div do documento. -->
            <form method="post" class="account-delete-form"> <!-- Declara formulário de entrada de dados. -->
                <input type="hidden" name="action" value="delete_account"> <!-- Declara campo de entrada. -->
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                <button class="btn danger" type="submit" data-delete-account>Excluir conta</button> <!-- Declara botão de ação. -->
            </form> <!-- Fecha elemento form do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
    </dialog> <!-- Fecha elemento dialog do documento. -->

    <script src="../js/site-navigation.js?v=<?= filemtime(__DIR__ . '/../js/site-navigation.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/dashboard-menu.js"></script> <!-- Declara script ou dependência JavaScript. -->
    <script src="../js/dashboard-i18n.js?v=<?= filemtime(__DIR__ . '/../js/dashboard-i18n.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/dashboard.js?v=<?= filemtime(__DIR__ . '/../js/dashboard.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/konami-arcade.js?v=<?= filemtime(__DIR__ . '/../js/konami-arcade.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/mobile-arcade-secret.js?v=<?= filemtime(__DIR__ . '/../js/mobile-arcade-secret.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <?php if ($pagina === 'mensagens'): ?>
        <script src="../js/chat.js?v=<?= filemtime(__DIR__ . '/../js/chat.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
    <?php if ($pagina === 'curriculo'): ?>
        <script src="../js/curriculo.js?v=<?= filemtime(__DIR__ . '/../js/curriculo.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
    <?php if ($pagina === 'suporte'): ?>
        <script src="../js/support-locale.js?v=<?= filemtime(__DIR__ . '/../js/support-locale.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
        <script src="../js/support-ui.js?v=<?= filemtime(__DIR__ . '/../js/support-ui.js') ?>" defer></script> <!-- Inicializa o suporte sem sair do dashboard. -->
    <?php endif; ?>
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->

</html> <!-- Fecha elemento html do documento. -->
