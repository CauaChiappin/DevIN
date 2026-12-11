<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/empresa.php
 * Finalidade: empresa.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
startSecureSession(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

require_once __DIR__ . '/controllers/ProfileController.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/EmploymentWorkflow.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/JobSchema.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/helpers.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/Privacy/AuditService.php'; // Inclui dependência PHP necessária à execução do módulo.

$usuarioAtual = requireWebAuth('empresa'); // Atribui um valor à variável PHP $usuarioAtual.

$tipo   = 'empresa'; // Atribui um valor à variável PHP $tipo.
$nome   = $_SESSION['usuario_nome']  ?? 'Empresa'; // Atribui um valor à variável PHP $nome.
$email  = $_SESSION['usuario_email'] ?? 'empresa@devin.com'; // Atribui um valor à variável PHP $email.
$mensagemSenhaAlterada = (string) ($_SESSION['sucesso_login'] ?? ''); // Atribui um valor à variável PHP $mensagemSenhaAlterada.
$mensagemEmailSenha = (string) ($_SESSION['erro_email_senha'] ?? ''); // Atribui um valor à variável PHP $mensagemEmailSenha.
$mensagemCadastro = (string) ($_SESSION['sucesso_cadastro'] ?? ''); // Atribui um valor à variável PHP $mensagemCadastro.
$mensagemEmailCadastro = (string) ($_SESSION['erro_email_cadastro'] ?? ''); // Atribui um valor à variável PHP $mensagemEmailCadastro.
unset($_SESSION['sucesso_login'], $_SESSION['erro_email_senha'], $_SESSION['sucesso_cadastro'], $_SESSION['erro_email_cadastro']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
$pagina = requestString($_GET, 'pagina'); // Atribui um valor à variável PHP $pagina.

$paginasPermitidas = ['inicio', 'candidatos', 'sobre', 'perfil', 'mensagens', 'suporte']; // Atribui um valor à variável PHP $paginasPermitidas.
if (!in_array($pagina, $paginasPermitidas, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Limita a navegação a seções implementadas no painel da empresa.
    $pagina = 'inicio'; // Atribui um valor à variável PHP $pagina.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| PROCESSAMENTO DE AÇÕES (POST) // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Toda ação que altera vaga, candidatura ou perfil exige token CSRF válido.
    requireValidCsrf(false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    $action = requestString($_POST, 'action'); // Atribui um valor à variável PHP $action.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // Empresa só pode confirmar contratação depois de aprovar a candidatura.
        if ($action === 'confirm_employment') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                EmploymentWorkflow::employerConfirm($db, (int)$usuarioAtual['id'], (int)requestString($_POST,'id_candidatura')); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $db->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $_SESSION['candidate_success'] = 'Contratação registrada. Aguardando confirmação da pessoa.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=candidatos&candidatura=' . (int)requestString($_POST, 'id_candidatura')); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_application_status') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $idCandidatura = (int) requestString($_POST, 'id_candidatura'); // Atribui um valor à variável PHP $idCandidatura.
            $status        = requestString($_POST, 'status'); // Atribui um valor à variável PHP $status.

            if ($idCandidatura <= 0 || !in_array($status, ['aprovado', 'recusado'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Dados da candidatura inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ensureJobCompensationSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                EmploymentWorkflow::ensureInstalled($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $conn->begin_transaction(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                /* Obtém primeiro a vaga autorizada para serializar aprovações pelo limite. */
                $empresaId = (int) $_SESSION['usuario_id']; // Atribui um valor à variável PHP $empresaId.
                $stmt = $conn->prepare('
                    SELECT c.id_vaga
                    FROM candidatura c
                    INNER JOIN vagas v ON v.id_vaga = c.id_vaga
                    WHERE c.id_candidatura = ? AND v.id_empresa = ?
                '); // Declara ou continua um valor literal usado pela instrução em andamento.
                $stmt->bind_param('ii', $idCandidatura, $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $candidaturaVaga = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                if (!$candidaturaVaga) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Candidatura não encontrada ou sem permissão para alterá-la.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $vagaId = (int) $candidaturaVaga['id_vaga']; // Atribui um valor à variável PHP $vagaId.
                $stmt = $conn->prepare('SELECT limite_aprovados FROM vagas WHERE id_vaga = ? AND id_empresa = ? FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->bind_param('ii', $vagaId, $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $vaga = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if (!$vaga) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Vaga não encontrada ou sem permissão para alterá-la.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $stmt = $conn->prepare('SELECT status FROM candidatura WHERE id_candidatura = ? AND id_vaga = ? FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->bind_param('ii', $idCandidatura, $vagaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $candidatura = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if (!$candidatura) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Candidatura não encontrada.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                EmploymentWorkflow::assertPending($conn, $idCandidatura, $candidatura['status']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                if ($status === 'aprovado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    $stmt = $conn->prepare('SELECT id_candidatura FROM candidatura WHERE id_vaga = ? AND status = "aprovado" FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $stmt->bind_param('i', $vagaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                    $aprovados = $stmt->get_result()->num_rows; // Executa ou lê resultados de uma consulta ao banco.
                    $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                    $limiteAprovados = (int) $vaga['limite_aprovados']; // Atribui um valor à variável PHP $limiteAprovados.
                    if ($limiteAprovados > 0 && $aprovados >= $limiteAprovados) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        throw new RuntimeException('O limite de vagas desta oportunidade já foi atingido.'); // Interrompe o fluxo atual levantando exceção ou erro.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $stmt = $conn->prepare('UPDATE candidatura SET status = ? WHERE id_candidatura = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->bind_param('si', $status, $idCandidatura); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                if ($stmt->affected_rows !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Não foi possível atualizar a candidatura.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                atualizarVagasEncerradas($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $conn->commit(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
                $conn->rollback(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['candidate_success'] = 'Candidatura ' . ($status === 'aprovado' ? 'aprovada' : 'recusada') . ' com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=candidatos&candidatura=' . $idCandidatura); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'create_job') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $titulo    = trim(requestString($_POST, 'titulo')); // Atribui um valor à variável PHP $titulo.
            $descricao = trim(requestString($_POST, 'descricao')); // Atribui um valor à variável PHP $descricao.
            $salarioMensal = validarSalarioMensal(requestString($_POST, 'salario_mensal')); // Atribui um valor à variável PHP $salarioMensal.
            $limiteAprovados = validarLimiteAprovados(requestString($_POST, 'limite_aprovados'), true); // Atribui um valor à variável PHP $limiteAprovados.
            $criterioEncerramento = requestString($_POST, 'criterio_encerramento') ?: 'nenhum'; // Atribui um valor à variável PHP $criterioEncerramento.
            $dataEncerramento = validarConfiguracaoEncerramento( // Atribui um valor à variável PHP $dataEncerramento.
                $criterioEncerramento, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                requestString($_POST, 'data_encerramento'), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $limiteAprovados // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if ($titulo === '' || $descricao === '' || mb_strlen($titulo) > 50 || mb_strlen($descricao) > 1000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Informe título (até 50 caracteres) e descrição (até 1000 caracteres).'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ensureJobCompensationSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                // O ID da empresa vem da sessão autenticada, não de um campo do formulário.
                $stmt = $conn->prepare('INSERT INTO vagas (titulo, descricao, salario_mensal, limite_aprovados, criterio_encerramento, data_encerramento, tempo_vaga, id_empresa) VALUES (?, ?, ?, ?, ?, ?, CURDATE(), ?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                if (!$stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Não foi possível criar a vaga.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $empresaId = (int) $_SESSION['usuario_id']; // Atribui um valor à variável PHP $empresaId.
                $stmt->bind_param('sssissi', $titulo, $descricao, $salarioMensal, $limiteAprovados, $criterioEncerramento, $dataEncerramento, $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['job_success'] = 'Vaga publicada com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=inicio'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_job') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $vagaId    = (int) requestString($_POST, 'id_vaga'); // Atribui um valor à variável PHP $vagaId.
            $titulo    = trim(requestString($_POST, 'titulo')); // Atribui um valor à variável PHP $titulo.
            $descricao = trim(requestString($_POST, 'descricao')); // Atribui um valor à variável PHP $descricao.
            $salarioMensal = validarSalarioMensal(requestString($_POST, 'salario_mensal')); // Atribui um valor à variável PHP $salarioMensal.
            $limiteAprovados = validarLimiteAprovados(requestString($_POST, 'limite_aprovados'), true); // Atribui um valor à variável PHP $limiteAprovados.
            $criterioEncerramento = requestString($_POST, 'criterio_encerramento') ?: 'nenhum'; // Atribui um valor à variável PHP $criterioEncerramento.
            $dataEncerramento = validarConfiguracaoEncerramento( // Atribui um valor à variável PHP $dataEncerramento.
                $criterioEncerramento, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                requestString($_POST, 'data_encerramento'), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $limiteAprovados // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if ($vagaId <= 0 || $titulo === '' || $descricao === '' || mb_strlen($titulo) > 50 || mb_strlen($descricao) > 1000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Dados da vaga inválidos.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ensureJobCompensationSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $conn->begin_transaction(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $stmt = $conn->prepare('SELECT id_vaga FROM vagas WHERE id_vaga = ? AND id_empresa = ? FOR UPDATE'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $empresaId = (int) $_SESSION['usuario_id']; // Atribui um valor à variável PHP $empresaId.
                $stmt->bind_param('ii', $vagaId, $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $vagaEncontrada = $stmt->get_result()->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if (!$vagaEncontrada) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Vaga não encontrada ou sem permissão para editá-la.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM candidatura WHERE id_vaga = ? AND status = "aprovado"'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->bind_param('i', $vagaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $aprovados = (int) $stmt->get_result()->fetch_assoc()['total']; // Executa ou lê resultados de uma consulta ao banco.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if ($limiteAprovados > 0 && $limiteAprovados < $aprovados) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new InvalidArgumentException('O limite não pode ser menor que a quantidade de candidatos já aprovados (' . $aprovados . ').'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                // Inclui o proprietário no WHERE para impedir edição de vaga de outra empresa.
                $stmt = $conn->prepare('UPDATE vagas
                    SET titulo = ?, descricao = ?, salario_mensal = ?, limite_aprovados = ?,
                        criterio_encerramento = ?, data_encerramento = ?, encerrada_em = NULL
                    WHERE id_vaga = ? AND id_empresa = ?'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if (!$stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Não foi possível editar a vaga.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $stmt->bind_param('sssissii', $titulo, $descricao, $salarioMensal, $limiteAprovados, $criterioEncerramento, $dataEncerramento, $vagaId, $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                atualizarVagasEncerradas($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $conn->commit(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
                $conn->rollback(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['job_success'] = 'Vaga atualizada com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=inicio'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'delete_job') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $vagaId = (int) requestString($_POST, 'id_vaga'); // Atribui um valor à variável PHP $vagaId.
            if ($vagaId <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Vaga inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                // A condição de proprietário impede que uma empresa exclua vagas de outra.
                $stmt = $conn->prepare('DELETE FROM vagas WHERE id_vaga = ? AND id_empresa = ?'); // Prepara, parametriza ou executa operação SQL por interface do banco.
                if (!$stmt) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Não foi possível excluir a vaga.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

                $empresaId = (int) $_SESSION['usuario_id']; // Atribui um valor à variável PHP $empresaId.
                $stmt->bind_param('ii', $vagaId, $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
                if ($stmt->affected_rows !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Vaga não encontrada ou sem permissão para excluí-la.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['job_success'] = 'Vaga excluída com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=inicio'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // Operações de perfil reutilizam validações comuns e mantêm os dados da sessão atualizados.
        if ($action === 'update_profile') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $savedProfile = updateProfile($tipo, (int) $_SESSION['usuario_id'], $_POST, $_FILES['foto'] ?? null); // Atribui um valor à variável PHP $savedProfile.
            $_SESSION['usuario_nome'] = $savedProfile['nome']; // Atribui propriedade, resultado ou associação de chave e valor.
            $_SESSION['usuario_email'] = $savedProfile['email']; // Atribui propriedade, resultado ou associação de chave e valor.
            $_SESSION['profile_success'] = !empty($savedProfile['email_alterado']) // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'E-mail alterado com sucesso. No próximo acesso, entre com o novo endereço.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Perfil atualizado com sucesso.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: empresa.php?pagina=' . rawurlencode($pagina) . '&perfil=meu'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_settings') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            updateLanguage($tipo, (int) $_SESSION['usuario_id'], requestString($_POST, 'idioma') ?: 'pt-BR'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $_SESSION['settings_success'] = 'Idioma salvo com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=' . rawurlencode($pagina) . '&configuracoes=1'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'delete_account') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            AuditService::tryRecord('account_deletion_requested', 'success', $tipo, (int) $_SESSION['usuario_id']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            deleteProfile($tipo, (int) $_SESSION['usuario_id']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            AuditService::tryRecord('account_deleted', 'success', $tipo, (int) $_SESSION['usuario_id']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            header('Location: logout.php?destino=index'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('Erro no dashboard empresa: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        if ($action === 'update_profile') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['profile_error'] = $exception instanceof InvalidArgumentException // Atribui propriedade, resultado ou associação de chave e valor.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível atualizar o perfil. Seus dados foram mantidos.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: empresa.php?pagina=' . rawurlencode($pagina) . '&perfil=meu'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_settings') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['settings_error'] = 'Não foi possível salvar o idioma. Tente novamente.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=' . rawurlencode($pagina) . '&configuracoes=1'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (in_array($action, ['update_application_status','confirm_employment'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['candidate_error'] = $exception instanceof mysqli_sql_exception // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'Não foi possível concluir a ação. Tente novamente.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : $exception->getMessage(); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: empresa.php?pagina=candidatos&candidatura=' . (int)requestString($_POST, 'id_candidatura')); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (in_array($action, ['create_job', 'update_job', 'delete_job'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['job_error'] = $exception->getMessage(); // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: empresa.php?pagina=inicio'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $_SESSION['profile_error'] = $exception->getMessage(); // Atribui propriedade, resultado ou associação de chave e valor.
        header('Location: empresa.php?pagina=perfil'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| CARREGAMENTO DE DADOS E VAGAS // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

$empresaId   = (int) $_SESSION['usuario_id']; // Atribui um valor à variável PHP $empresaId.
$perfilAtual = findProfile($tipo, $empresaId); // Atribui um valor à variável PHP $perfilAtual.

if (!$perfilAtual) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: logout.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$idiomaAtual = getProfileLanguage($tipo, $empresaId); // Atribui um valor à variável PHP $idiomaAtual.

$dashboardLoadError = ''; // Expõe falhas de carregamento sem mascará-las como listas vazias.
$empresaPosts = []; // Atribui um valor à variável PHP $empresaPosts.
$candidatos   = []; // Atribui um valor à variável PHP $candidatos.
$employmentReady = false; // Atribui um valor à variável PHP $employmentReady.
$focusedApplicationId = (int) requestString($_GET, 'candidatura'); // Atribui um valor à variável PHP $focusedApplicationId.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        ensureJobCompensationSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        // 1. Busca Vagas Criadas pela Empresa
        // Carrega somente vagas da empresa autenticada para a área de gerenciamento.
        $stmtVagas = $conn->prepare("
            SELECT v.id_vaga, v.titulo, COALESCE(v.descricao, '') AS descricao,
                   v.salario_mensal, v.limite_aprovados, v.tempo_vaga,
                   v.criterio_encerramento, v.data_encerramento, v.encerrada_em,
                   COALESCE(contagens.aprovadas, 0) AS candidaturas_aprovadas
            FROM vagas v
            LEFT JOIN (
                SELECT id_vaga, COUNT(*) AS aprovadas
                FROM candidatura
                WHERE status = 'aprovado'
                GROUP BY id_vaga
            ) contagens ON contagens.id_vaga = v.id_vaga
            WHERE v.id_empresa = ?
            ORDER BY v.id_vaga DESC
        "); // Declara ou continua um valor literal usado pela instrução em andamento.
        if ($stmtVagas) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $stmtVagas->bind_param('i', $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtVagas->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $empresaPosts = $stmtVagas->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
            $stmtVagas->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        // 2. Busca Candidatos que se aplicaram às Vagas
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            EmploymentWorkflow::ensureInstalled($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $employmentReady = true; // Atribui um valor à variável PHP $employmentReady.
        } catch (RuntimeException $notInstalled) { // Captura exceção ou erro para tratar a falha de execução.
            $employmentReady = false; // Atribui um valor à variável PHP $employmentReady.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $employmentColumns = $employmentReady // Atribui um valor à variável PHP $employmentColumns.
            ? ', ec.employer_confirmed_at, ec.candidate_confirmed_at, w.application_id AS withdrawn_id' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : ', NULL AS employer_confirmed_at, NULL AS candidate_confirmed_at, NULL AS withdrawn_id'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $employmentJoins = $employmentReady // Atribui um valor à variável PHP $employmentJoins.
            ? ' LEFT JOIN devin_employment_confirmations ec ON ec.application_id = c.id_candidatura
                LEFT JOIN devin_application_withdrawals w ON w.application_id = c.id_candidatura ' // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            : ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        $sqlCandidatos = '
            SELECT
                c.id_candidatura,
                p.id_pessoa,
                v.id_vaga,
                c.status,
                c.data_candidatura,
                p.nome,
                p.email,
                v.titulo AS vaga,
                COALESCE(cu.nome_social, "") AS nome_social,
                COALESCE(cu.grau_de_escolaridade, "") AS grau_de_escolaridade,
                COALESCE(cu.cursos, "") AS cursos,
                COALESCE(cu.experiencia, "") AS experiencia,
                COALESCE(cu.idiomas, "") AS idiomas' . $employmentColumns . '
            FROM candidatura c
            INNER JOIN vagas v ON v.id_vaga = c.id_vaga
            INNER JOIN pessoa p ON p.id_pessoa = c.id_pessoa
            LEFT JOIN curriculo cu ON cu.id_pessoa = p.id_pessoa' . $employmentJoins . '
            WHERE v.id_empresa = ?
            ORDER BY c.data_candidatura DESC, c.id_candidatura DESC
        '; // Declara ou continua um valor literal usado pela instrução em andamento.
        // Monta candidatos relacionados às vagas da empresa usando consultas preparadas.
        $stmtCandidatos = $conn->prepare($sqlCandidatos); // Prepara, parametriza ou executa operação SQL por interface do banco.
        if ($stmtCandidatos) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $stmtCandidatos->bind_param('i', $empresaId); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $stmtCandidatos->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
            $candidatos = $stmtCandidatos->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
            $stmtCandidatos->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Erro ao carregar dados do dashboard empresa: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $dashboardLoadError = 'Não foi possível carregar as vagas e os candidatos da empresa. Atualize a página ou tente novamente em alguns minutos.'; // Exibe a falha em vez de mostrar zero registros.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

foreach ($empresaPosts as &$post) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $post['resumo']  = 'Publicada em ' . date('d/m/Y', strtotime($post['tempo_vaga'])); // Atribui propriedade, resultado ou associação de chave e valor.
    $post['detalhe'] = $post['descricao']; // Atribui propriedade, resultado ou associação de chave e valor.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
unset($post); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

foreach ($candidatos as &$candidato) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $candidato['estado'] = EmploymentWorkflow::state($candidato['status'], $candidato, !empty($candidato['withdrawn_id'])); // Atribui propriedade, resultado ou associação de chave e valor.
    $candidato['estado_label'] = EmploymentWorkflow::stateLabel($candidato['estado']); // Atribui propriedade, resultado ou associação de chave e valor.
    $candidato['resumo'] = 'Vaga: ' . $candidato['vaga']; // Atribui propriedade, resultado ou associação de chave e valor.
    $candidato['detalhe'] = 'E-mail: ' . $candidato['email'] // Atribui propriedade, resultado ou associação de chave e valor.
        . '. Cursos: ' . ($candidato['cursos'] !== '' ? $candidato['cursos'] : 'não informado') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        . '. Experiência: ' . ($candidato['experiencia'] !== '' ? $candidato['experiencia'] : 'não informada'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
unset($candidato); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

$candidatosPorVaga = []; // Atribui um valor à variável PHP $candidatosPorVaga.
foreach ($candidatos as $candidato) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $candidatosPorVaga[(int) $candidato['id_vaga']][] = $candidato; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="<?= h($idiomaAtual) ?>"> <!-- Declara elemento raiz do documento HTML. Contém dado dinâmico processado pelo PHP. -->
<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Dashboard Empresa</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/dashboard.css?v=<?= filemtime(__DIR__ . '/../css/dashboard.css') ?>"> <!-- Detalhe DevIN: Apresenta a interface autorizada do dashboard. -->
    <?php if ($pagina === 'inicio'): ?><link rel="stylesheet" href="../css/company-talents.css?v=<?= filemtime(__DIR__ . '/../css/company-talents.css') ?>"><?php endif; ?> <!-- Detalhe DevIN: Carrega estilos específicos do catálogo de candidatos. --> <!-- Detalhe DevIN: Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <?php if ($pagina === 'mensagens'): ?>
        <link rel="stylesheet" href="../css/chat.css?v=<?= filemtime(__DIR__ . '/../css/chat.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
    <?php if (in_array($pagina, ['sobre', 'suporte'], true)): ?>
    <link rel="stylesheet" href="../css/support.css?v=<?= filemtime(__DIR__ . '/../css/support.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->
<body> <!-- Declara corpo visível da página. -->
    <main class="dashboard-shell empresa-dashboard page-<?= h($pagina) ?>" data-tipo="<?= h($tipo) ?>"> <!-- Declara conteúdo principal da página. Contém dado dinâmico processado pelo PHP. -->
        <?php if ($mensagemSenhaAlterada !== '' || $mensagemCadastro !== '' || $mensagemEmailSenha !== '' || $mensagemEmailCadastro !== ''): ?>
            <div class="dashboard-toast" data-auto-dismiss-toast role="status" aria-live="polite"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                <?php if ($mensagemSenhaAlterada !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h($mensagemSenhaAlterada) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemCadastro !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h($mensagemCadastro) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemEmailSenha !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--error"><?= h($mensagemEmailSenha) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if ($mensagemEmailCadastro !== ''): ?>
                    <p class="dashboard-toast__msg dashboard-toast__msg--error"><?= h($mensagemEmailCadastro) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            </div> <!-- Fecha elemento div do documento. -->
        <?php endif; ?>
        
        <aside class="sidebar"> <!-- Declara conteúdo auxiliar. -->
            <div class="sidebar-topo"> <!-- Declara agrupamento de elementos. -->
                <a class="brand" href="empresa.php"> <!-- Declara link de navegação. -->
                    <span class="brand-text">Dev<span>IN</span></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </a> <!-- Fecha elemento a do documento. -->
                <button class="menu-toggle" type="button" aria-label="Abrir ou fechar menu" aria-expanded="true" data-toggle-menu> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                    <span></span><span></span><span></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </button> <!-- Fecha elemento button do documento. -->
            </div> <!-- Fecha elemento div do documento. -->

            <nav class="menu-principal" aria-label="Menu principal"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
                <a class="<?= ativo($pagina, 'inicio') ?>" href="empresa.php?pagina=inicio"><?= dashboardIcon('home') ?><span class="menu-text">Início</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <a class="<?= ativo($pagina, 'candidatos') ?>" href="empresa.php?pagina=candidatos"><?= dashboardIcon('user') ?><span class="menu-text">Candidatos</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <a class="<?= ativo($pagina, 'mensagens') ?>" href="empresa.php?pagina=mensagens" data-messages-api="../php/mensagens_api.php"><?= dashboardIcon('users') ?><span class="menu-text">Mensagens</span><span class="message-unread-badge" data-message-unread-badge hidden></span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <!-- A boia identifica o suporte, diferente do ícone de denúncias. -->
                <a class="<?= ativo($pagina, 'suporte') ?>" href="empresa.php?pagina=suporte" aria-label="Abrir central de suporte do DevIN"><?= dashboardIcon('lifebuoy') ?><span class="menu-text">Suporte</span></a> <!-- Declara link de navegação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <a class="<?= ativo($pagina, 'sobre') ?>" href="empresa.php?pagina=sobre"><?= dashboardIcon('info') ?><span class="menu-text">Sobre nós</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
            </nav> <!-- Fecha elemento nav do documento. -->

            <div class="conta"> <!-- Declara agrupamento de elementos. -->
                <details class="perfil-dropdown"> <!-- Declara elemento de marcação. -->
                    <summary class="perfil-link"><?= profileAvatar($perfilAtual, 'avatar-mini') ?><span class="menu-text">Perfil</span></summary> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                    <div class="perfil-menu"> <!-- Declara agrupamento de elementos. -->
                        <button type="button" data-open-profile aria-label="Meu perfil"><?= profileAvatar($perfilAtual, 'avatar-foto') ?><span class="menu-text">Meu perfil</span></button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                        <button type="button" data-open-settings aria-label="Configurações"><?= dashboardIcon('settings') ?><span class="menu-text">Configurações</span></button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </details> <!-- Fecha elemento details do documento. -->
                <a class="sair" href="logout.php"><?= dashboardIcon('logout') ?><span class="menu-text">Sair da Conta</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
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
            <?php if (!in_array($pagina, ['sobre', 'mensagens', 'suporte'], true)): ?>
                <?= dashboardListHeader( // Combina execução de código com conteúdo HTML gerado dinamicamente.
                    $pagina, // Continua expressão ou bloco pertencente a marcação button.
                    $pagina === 'candidatos' ? 'Candidatos' : ($pagina === 'perfil' ? 'Perfil' : 'Vagas publicadas'), // Atribui um valor à variável PHP $pagina.
                    $pagina === 'candidatos' ? 'Pesquisar por nome ou e-mail...' : 'Pesquisar por nome ou habilidade...', // Atribui um valor à variável PHP $pagina.
                    $pagina === 'candidatos' ? count($candidatos) . ' candidatos' : ($pagina === 'inicio' ? count($empresaPosts) . ' vagas' : ''), // Atribui um valor à variável PHP $pagina.
                    $pagina === 'candidatos' // Atribui um valor à variável PHP $pagina.
                ) ?>
                <?php if (in_array($pagina, ['inicio', 'candidatos'], true)): ?>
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
            <?php elseif ($pagina === 'sobre'): ?>
                <?= aboutPage() ?>
                <!-- Acesso flutuante rápido na seção Sobre nós; destino exige login. -->
                <a class="support-floating-help" href="empresa.php?pagina=suporte" aria-label="Pedir ajuda ao Suporte DevIN"> <!-- Declara link de navegação. Inclui atributos de acessibilidade. -->
                    <?= dashboardIcon('lifebuoy') ?><span>Ajuda</span>
                </a> <!-- Fecha elemento a do documento. -->

            <?php elseif ($pagina === 'perfil'): ?>
                <section class="perfil-card"> <!-- Declara seção temática. -->
                    <a class="fechar-card" href="empresa.php?pagina=inicio">×</a> <!-- Declara link de navegação. -->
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

            <?php elseif ($pagina === 'candidatos'): ?>
                <?php if (!empty($_SESSION['candidate_error'])): ?>
                    <p class="form-error"><?= h($_SESSION['candidate_error']); unset($_SESSION['candidate_error']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if (!empty($_SESSION['candidate_success'])): ?>
                    <p class="form-success"><?= h($_SESSION['candidate_success']); unset($_SESSION['candidate_success']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>

                <?php if (!$empresaPosts): ?>
                    <p class="empty-state">Você ainda não publicou nenhuma vaga.</p> <!-- Declara parágrafo. -->
                <?php endif; ?>
                <?php foreach ($empresaPosts as $post): ?>
                    <?php $candidatosDaVaga = $candidatosPorVaga[(int) $post['id_vaga']] ?? []; ?>
                    <?php // Abre código PHP interpretado no servidor.
                    $escolaridades = array_values(array_unique(array_filter(array_column($candidatosDaVaga, 'grau_de_escolaridade')))); // Atribui um valor à variável PHP $escolaridades.
                    sort($escolaridades, SORT_NATURAL | SORT_FLAG_CASE); // Continua expressão ou bloco pertencente a marcação p.
                    ?>
                    <details class="candidate-vacancy-panel" <?= in_array($focusedApplicationId, array_map('intval', array_column($candidatosDaVaga, 'id_candidatura')), true) ? 'open' : '' ?>> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                        <summary> <!-- Declara elemento de marcação. -->
                            <span class="candidate-vacancy-info"> <!-- Declara trecho em linha. -->
                                <strong><?= h($post['titulo']) ?></strong> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                                <small><?= h($post['resumo']) ?></small> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                            </span> <!-- Fecha elemento span do documento. -->
                            <span class="candidate-vacancy-count"> <!-- Declara trecho em linha. -->
                                <?= count($candidatosDaVaga) ?> <?= count($candidatosDaVaga) === 1 ? 'candidato' : 'candidatos' ?>
                            </span> <!-- Fecha elemento span do documento. -->
                        </summary> <!-- Fecha elemento summary do documento. -->
                        <div class="candidate-vacancy-list"> <!-- Declara agrupamento de elementos. -->
                            <?php if ($candidatosDaVaga): ?>
                                <div class="candidate-filters"> <!-- Declara agrupamento de elementos. -->
                                    <label> <!-- Declara rótulo associado a um campo. -->
                                        <span>Pesquisar por nome ou e-mail</span> <!-- Declara trecho em linha. -->
                                        <input type="search" data-candidate-search placeholder="Nome ou e-mail"> <!-- Declara campo de entrada. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label> <!-- Declara rótulo associado a um campo. -->
                                        <span>Escolaridade</span> <!-- Declara trecho em linha. -->
                                        <select data-candidate-education> <!-- Declara seleção de opções. -->
                                            <option value="">Todos os níveis</option> <!-- Declara opção selecionável. -->
                                            <?php foreach ($escolaridades as $escolaridade): ?>
                                                <option value="<?= h($escolaridade) ?>"><?= h($escolaridade) ?></option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                                            <?php endforeach; ?>
                                        </select> <!-- Fecha elemento select do documento. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label> <!-- Declara rótulo associado a um campo. -->
                                        <span>Cursos</span> <!-- Declara trecho em linha. -->
                                        <select data-candidate-course aria-label="Filtrar por curso"> <!-- Declara seleção de opções. Inclui atributos de acessibilidade. -->
                                            <option value="">Todos os cursos</option> <!-- Declara opção selecionável. -->
                                        </select> <!-- Fecha elemento select do documento. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label> <!-- Declara rótulo associado a um campo. -->
                                        <span>Habilidades</span> <!-- Declara trecho em linha. -->
                                        <select data-candidate-skill aria-label="Filtrar por habilidade"> <!-- Declara seleção de opções. Inclui atributos de acessibilidade. -->
                                            <option value="">Todas as habilidades</option> <!-- Declara opção selecionável. -->
                                        </select> <!-- Fecha elemento select do documento. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label> <!-- Declara rótulo associado a um campo. -->
                                        <span>Experiência</span> <!-- Declara trecho em linha. -->
                                        <select data-candidate-experience aria-label="Filtrar por experiência"> <!-- Declara seleção de opções. Inclui atributos de acessibilidade. -->
                                            <option value="">Todas as experiências</option> <!-- Declara opção selecionável. -->
                                        </select> <!-- Fecha elemento select do documento. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                </div> <!-- Fecha elemento div do documento. -->
                                <p class="candidate-filter-empty" data-candidate-filter-empty role="status" hidden>Nenhum candidato corresponde aos filtros.</p> <!-- Declara parágrafo. -->
                            <?php endif; ?>
                            <?php if (!$candidatosDaVaga): ?>
                                <p class="empty-state">Ainda não há candidatos para esta vaga.</p> <!-- Declara parágrafo. -->
                            <?php endif; ?>
                            <?php foreach ($candidatosDaVaga as $candidato): ?>
                                <article class="item-card" data-detail="<?= h($candidato['detalhe']) ?>" data-detail-role="<?= h('Candidato para ' . $candidato['vaga']) ?>" data-detail-tags="Candidatura|<?= h($candidato['estado_label']) ?>" data-detail-experience="<?= h('Candidatura recebida::' . date('d/m/Y', strtotime($candidato['data_candidatura']))) ?>" data-candidate-name-email="<?= h($candidato['nome'] . ' ' . $candidato['email'] . ' ' . $candidato['nome_social']) ?>" data-candidate-education="<?= h($candidato['grau_de_escolaridade']) ?>" data-candidate-courses="<?= h($candidato['cursos']) ?>" data-candidate-skills="<?= h(implode('|', array_filter([$candidato['cursos'], $candidato['idiomas']]))) ?>" data-candidate-experiences="<?= h($candidato['experiencia']) ?>" data-candidate-curriculum="<?= h(implode(' ', [$candidato['grau_de_escolaridade'], $candidato['cursos'], $candidato['experiencia'], $candidato['idiomas']])) ?>" data-detail-meta="<?= h($candidato['estado_label']) ?>" data-detail-action-label="<?= h($candidato['estado'] === 'pendente' ? 'Aprovar candidato' : 'Confirmar contratação') ?>" data-chat-type="pessoa" data-chat-id="<?= (int) $candidato['id_pessoa'] ?>"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                                    <span class="card-avatar"><?= dashboardIcon('user') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                    <div> <!-- Declara agrupamento de elementos. -->
                                        <h2><?= h($candidato['nome']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                                        <p><?= h($candidato['resumo']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                                        <?= dashboardCardTags('Candidatura') ?>
                                    </div> <!-- Fecha elemento div do documento. -->
                                    <div class="acoes-card"> <!-- Declara agrupamento de elementos. -->
                                        <button class="btn primary" type="button" data-start-chat data-chat-type="pessoa" data-chat-id="<?= (int) $candidato['id_pessoa'] ?>">Conversar</button> <!-- Declara botão de ação. Contém dado dinâmico processado pelo PHP. -->
                                        <span class="status <?= h(EmploymentWorkflow::stateClass($candidato['estado'])) ?>"><?= h($candidato['estado_label']) ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                                        <?php if ($employmentReady && $candidato['estado'] === 'pendente'): ?>
                                            <div class="candidate-actions"> <!-- Declara agrupamento de elementos. -->
                                                <form method="post"> <!-- Declara formulário de entrada de dados. -->
                                                    <input type="hidden" name="action" value="update_application_status"> <!-- Declara campo de entrada. -->
                                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                                    <input type="hidden" name="id_candidatura" value="<?= (int) $candidato['id_candidatura'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                                    <input type="hidden" name="status" value="recusado"> <!-- Declara campo de entrada. -->
                                                    <button class="btn danger" type="submit">Não se encaixa</button> <!-- Declara botão de ação. -->
                                                </form> <!-- Fecha elemento form do documento. -->
                                                <form method="post"> <!-- Declara formulário de entrada de dados. -->
                                                    <input type="hidden" name="action" value="update_application_status"> <!-- Declara campo de entrada. -->
                                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                                    <input type="hidden" name="id_candidatura" value="<?= (int) $candidato['id_candidatura'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                                    <input type="hidden" name="status" value="aprovado"> <!-- Declara campo de entrada. -->
                                                    <button class="btn success" type="submit" data-detail-action-target>Aprovar</button> <!-- Declara botão de ação. -->
                                                </form> <!-- Fecha elemento form do documento. -->
                                            </div> <!-- Fecha elemento div do documento. -->
                                        <?php else: ?>
                                            <?php if ($employmentReady && $candidato['estado'] === 'aprovado'): ?>
                                                <!-- Empresa registra contratação real; candidato confirma depois. -->
                                                <form method="post" onsubmit="return confirm('A contratação já ocorreu? A pessoa precisará confirmar também.');"> <!-- Declara formulário de entrada de dados. Vincula um evento da interface. -->
                                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                                    <input type="hidden" name="action" value="confirm_employment"> <!-- Declara campo de entrada. -->
                                                    <input type="hidden" name="id_candidatura" value="<?= (int)$candidato['id_candidatura'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                                    <button class="btn success" type="submit" data-detail-action-target>Confirmar contratação</button> <!-- Declara botão de ação. -->
                                                </form> <!-- Fecha elemento form do documento. -->
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div> <!-- Fecha elemento div do documento. -->
                                </article> <!-- Fecha elemento article do documento. -->
                            <?php endforeach; ?>
                        </div> <!-- Fecha elemento div do documento. -->
                    </details> <!-- Fecha elemento details do documento. -->
                <?php endforeach; ?>

            <?php else: ?>
                <?php if (!empty($_SESSION['job_error'])): ?>
                    <p class="form-error"><?= h($_SESSION['job_error']); unset($_SESSION['job_error']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>
                <?php if (!empty($_SESSION['job_success'])): ?>
                    <p class="form-success"><?= h($_SESSION['job_success']); unset($_SESSION['job_success']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                <?php endif; ?>

                <details class="create-job-panel"> <!-- Declara elemento de marcação. -->
                    <summary class="criar-post">Publicar nova vaga</summary> <!-- Declara elemento de marcação. -->
                    <form method="post" class="create-job-form"> <!-- Declara formulário de entrada de dados. -->
                        <input type="hidden" name="action" value="create_job"> <!-- Declara campo de entrada. -->
                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                        <label>Título da vaga <!-- Declara rótulo associado a um campo. -->
                            <input name="titulo" type="text" maxlength="50" placeholder="Ex.: Desenvolvedor PHP" required> <!-- Declara campo de entrada. -->
                        </label> <!-- Fecha elemento label do documento. -->
                        <label>Descrição <!-- Declara rótulo associado a um campo. -->
                            <textarea name="descricao" maxlength="1000" placeholder="Descreva as atividades e requisitos da vaga." required></textarea> <!-- Declara campo de texto multilinha. -->
                        </label> <!-- Fecha elemento label do documento. -->
                                        <label>Salário mensal (R$) <!-- Declara rótulo associado a um campo. -->
                                            <input name="salario_mensal" type="number" min="0" max="99999999.99" step="0.01" value="0.00" required data-job-salary> <!-- Declara campo de entrada. -->
                                        </label> <!-- Fecha elemento label do documento. -->
                                        <label>Limite de vagas <!-- Declara rótulo associado a um campo. -->
                                            <input name="limite_aprovados" type="number" min="0" max="2147483647" step="1" value="0" required data-job-approved-limit> <!-- Declara campo de entrada. -->
                                        </label> <!-- Fecha elemento label do documento. -->
                                                        <label>Encerrar a vaga quando <!-- Declara rótulo associado a um campo. -->
                                                            <select name="criterio_encerramento" data-job-closure-mode> <!-- Declara seleção de opções. -->
                                                                <option value="nenhum" selected>Não encerrar automaticamente</option> <!-- Declara opção selecionável. -->
                                                                <option value="limite">Atingir o limite de aprovados</option> <!-- Declara opção selecionável. -->
                                                                <option value="prazo">Chegar à data e hora de encerramento</option> <!-- Declara opção selecionável. -->
                                                                <option value="qualquer">Atingir o limite ou a data, o que vier primeiro</option> <!-- Declara opção selecionável. -->
                                                            </select> <!-- Fecha elemento select do documento. -->
                                                        </label> <!-- Fecha elemento label do documento. -->
                                                        <label>Data e hora de encerramento <!-- Declara rótulo associado a um campo. -->
                                                            <input name="data_encerramento" type="datetime-local" data-job-closure-date min="<?= h(date('Y-m-d\TH:i')) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                                        </label> <!-- Fecha elemento label do documento. -->
                                                        <p class="job-form-hint">No modo “qualquer”, a vaga encerra quando atingir o limite de aprovados ou o prazo.</p> <!-- Declara parágrafo. -->
                                        <p class="job-form-hint">Informe 0 no salário para exibir "A combinar".</p> <!-- Declara parágrafo. -->
                                        <button class="btn primary" type="submit">Publicar vaga</button> <!-- Declara botão de ação. -->
                    </form> <!-- Fecha elemento form do documento. -->
                </details> <!-- Fecha elemento details do documento. -->

                <?php if (!$empresaPosts): ?>
                    <p class="empty-state">Você ainda não publicou nenhuma vaga.</p> <!-- Declara parágrafo. -->
                <?php endif; ?>

                <?php foreach ($empresaPosts as $post): ?>
                    <?php $salarioExibido = (float) $post['salario_mensal'] > 0 ? 'R$ ' . number_format((float) $post['salario_mensal'], 2, ',', '.') : 'A combinar'; ?>
                    <?php $limiteExibido = (int) $post['limite_aprovados'] > 0 ? (string) $post['limite_aprovados'] : 'Sem limite'; ?>
                    <?php $vagaEncerrada = !empty($post['encerrada_em']); ?>
                    <?php $encerramentoExibido = !empty($post['data_encerramento']) ? date('d/m/Y H:i', strtotime($post['data_encerramento'])) : 'Sem prazo'; ?>
                    <article class="item-card job-card" data-detail="<?= h($post['descricao'] ?: 'Sem descrição informada.') ?>" data-job-title="<?= h($post['titulo']) ?>" data-detail-role="Vaga publicada" data-detail-tags="<?= $vagaEncerrada ? 'Vaga|Encerrada' : 'Vaga|Publicada' ?>" data-detail-experience="<?= h('Publicação::' . date('d/m/Y', strtotime($post['tempo_vaga'])) . '|Salário mensal::' . $salarioExibido . '|Limite de vagas::' . $limiteExibido . '|Encerramento::' . $encerramentoExibido) ?>"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                        <span class="card-avatar"><?= dashboardIcon('briefcase') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <div> <!-- Declara agrupamento de elementos. -->
                            <h2><?= h($post['titulo']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                            <p><?= h($post['descricao'] ?: 'Sem descrição informada.') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                            <p class="job-compensation"><span>Salário mensal:</span> <strong><?= h($salarioExibido) ?></strong> · <span>Limite de vagas:</span> <strong><?= h($limiteExibido) ?></strong></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                            <?= dashboardCardTags($vagaEncerrada ? 'Vaga|Encerrada' : 'Vaga|Publicada') ?>
                            <?php if ($vagaEncerrada): ?><p class="job-closed-label">Vaga encerrada</p><?php endif; ?>
                        </div> <!-- Fecha elemento div do documento. -->
                        <div class="post-tools"> <!-- Declara agrupamento de elementos. -->
                            <details class="job-editor"> <!-- Declara elemento de marcação. -->
                                <summary class="edit" aria-label="Editar vaga" title="Editar vaga"> <!-- Declara elemento de marcação. Inclui atributos de acessibilidade. -->
                                    <?= dashboardIcon('edit') ?>
                                </summary> <!-- Fecha elemento summary do documento. -->
                                <form method="post" class="edit-job-form"> <!-- Declara formulário de entrada de dados. -->
                                    <input type="hidden" name="action" value="update_job"> <!-- Declara campo de entrada. -->
                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <input type="hidden" name="id_vaga" value="<?= (int) $post['id_vaga'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <label>Título <!-- Declara rótulo associado a um campo. -->
                                        <input name="titulo" type="text" maxlength="50" value="<?= h($post['titulo']) ?>" required> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label>Descrição <!-- Declara rótulo associado a um campo. -->
                                        <textarea name="descricao" maxlength="1000" required><?= h($post['descricao']) ?></textarea> <!-- Declara campo de texto multilinha. Contém dado dinâmico processado pelo PHP. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label>Salário mensal (R$) <!-- Declara rótulo associado a um campo. -->
                                        <input name="salario_mensal" type="number" min="0" max="99999999.99" step="0.01" value="<?= h(number_format((float) $post['salario_mensal'], 2, '.', '')) ?>" required data-job-salary> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label>Limite de vagas <!-- Declara rótulo associado a um campo. -->
                                        <input name="limite_aprovados" type="number" min="0" max="2147483647" step="1" value="<?= (int) $post['limite_aprovados'] > 0 ? max((int) $post['candidaturas_aprovadas'], (int) $post['limite_aprovados']) : 0 ?>" required data-job-approved-limit> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label>Encerrar a vaga quando <!-- Declara rótulo associado a um campo. -->
                                        <select name="criterio_encerramento" data-job-closure-mode> <!-- Declara seleção de opções. -->
                                            <option value="nenhum" <?= $post['criterio_encerramento'] === 'nenhum' ? 'selected' : '' ?>>Não encerrar automaticamente</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                                            <option value="limite" <?= $post['criterio_encerramento'] === 'limite' ? 'selected' : '' ?>>Atingir o limite de aprovados</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                                            <option value="prazo" <?= $post['criterio_encerramento'] === 'prazo' ? 'selected' : '' ?>>Chegar à data e hora de encerramento</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                                            <option value="qualquer" <?= $post['criterio_encerramento'] === 'qualquer' ? 'selected' : '' ?>>Atingir o limite ou a data, o que vier primeiro</option> <!-- Declara opção selecionável. Contém dado dinâmico processado pelo PHP. -->
                                        </select> <!-- Fecha elemento select do documento. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <label>Data e hora de encerramento <!-- Declara rótulo associado a um campo. -->
                                        <input name="data_encerramento" type="datetime-local" data-job-closure-date min="<?= h(date('Y-m-d\TH:i')) ?>" value="<?= !empty($post['data_encerramento']) ? h(date('Y-m-d\TH:i', strtotime($post['data_encerramento']))) : '' ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    </label> <!-- Fecha elemento label do documento. -->
                                    <p class="job-form-hint">0 deixa a vaga sem limite de vagas.</p> <!-- Declara parágrafo. -->
                                    <button class="btn primary" type="submit">Salvar</button> <!-- Declara botão de ação. -->
                                </form> <!-- Fecha elemento form do documento. -->
                            </details> <!-- Fecha elemento details do documento. -->
                            <form method="post" onsubmit="return confirm('Excluir esta vaga e as candidaturas dela?');"> <!-- Declara formulário de entrada de dados. Vincula um evento da interface. -->
                                <input type="hidden" name="action" value="delete_job"> <!-- Declara campo de entrada. -->
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <input type="hidden" name="id_vaga" value="<?= (int) $post['id_vaga'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <button class="delete" type="submit" aria-label="Excluir vaga" title="Excluir vaga"> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                                    <?= dashboardIcon('trash') ?>
                                </button> <!-- Fecha elemento button do documento. -->
                            </form> <!-- Fecha elemento form do documento. -->
                        </div> <!-- Fecha elemento div do documento. -->
                    </article> <!-- Fecha elemento article do documento. -->
                <?php endforeach; ?>

                <?php require __DIR__ . '/components/company-talents.php'; ?> <!-- Detalhe DevIN: Exibe o catálogo completo de candidatos abaixo da publicação de vagas. -->

            <?php endif; ?>
            <?php if ($pagina === 'sobre'): ?>
                <?php require __DIR__ . '/components/dashboard-footer.php'; ?>
            <?php endif; ?>
        </section> <!-- Fecha elemento section do documento. -->

        <?php if (!in_array($pagina, ['sobre', 'perfil', 'mensagens', 'suporte'], true)): ?>
            <?= dashboardDetailPanel() ?>
        <?php elseif ($pagina !== 'mensagens' && $pagina !== 'suporte'): ?>
        <aside class="detalhe-area"> <!-- Declara conteúdo auxiliar. -->
            <?php if ($pagina === 'sobre'): ?>
                <h2>Contato</h2> <!-- Declara subtítulo de segundo nível. -->
                <p>Fale com a equipe DevIN para conhecer melhor o projeto, enviar sugestões ou pedir suporte.</p> <!-- Declara parágrafo. -->
                <p><strong>E-mail:</strong> contato@devin.com.br</p> <!-- Declara parágrafo. A linha reúne múltiplos elementos. -->
            <?php elseif ($pagina === 'perfil'): ?>
                <h2>Explicando tudo sobre a vaga selecionada</h2> <!-- Declara subtítulo de segundo nível. -->
                <p>Use este espaço para visualizar detalhes da vaga, pessoa ou post escolhido no painel.</p> <!-- Declara parágrafo. -->
            <?php else: ?>
                <h2 id="detailTitle"><?= h($pagina === 'candidatos' ? 'Vaga em que o candidato se inscreveu' : 'Detalhes da vaga') ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                <p id="detailText">Selecione uma vaga para ver sua descrição completa aqui.</p> <!-- Declara parágrafo. -->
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
                <label>Nome da empresa<input name="nome" type="text" value="<?= h($perfilAtual['nome']) ?>" readonly aria-readonly="true"></label> <!-- Declara rótulo associado a um campo. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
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
    <?php if ($pagina === 'suporte'): ?>
        <script src="../js/support-locale.js?v=<?= filemtime(__DIR__ . '/../js/support-locale.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
        <script src="../js/support-ui.js?v=<?= filemtime(__DIR__ . '/../js/support-ui.js') ?>" defer></script> <!-- Inicializa o suporte sem sair do dashboard. -->
    <?php endif; ?>
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <?php if ($pagina === 'inicio'): ?> <!-- Detalhe DevIN: Compõe a navegação autorizada do dashboard. -->
        <script src="../js/company-talents.js?v=<?= filemtime(__DIR__ . '/../js/company-talents.js') ?>" defer></script> <!-- Detalhe DevIN: Habilita abertura de perfis e atalhos de conversa ou denúncia. -->
    <?php endif; ?>
    <?php if ($pagina === 'mensagens'): ?>
        <script src="../js/chat.js?v=<?= filemtime(__DIR__ . '/../js/chat.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->
