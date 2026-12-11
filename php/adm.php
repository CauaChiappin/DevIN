<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/adm.php
 * Finalidade: adm.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ProfileController.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/JobReports.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/JobSchema.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ProfileReports.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/helpers.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/Security/AdminGate.php'; // Inclui dependência PHP necessária à execução do módulo.

// Garante que apenas uma sessão administrativa alcance ações de moderação.
$usuarioAtual = requireWebAuth('adm'); // Atribui um valor à variável PHP $usuarioAtual.

$tipo    = 'adm'; // Atribui um valor à variável PHP $tipo.
$nome    = $_SESSION['usuario_nome']  ?? 'Administrador'; // Atribui um valor à variável PHP $nome.
$email   = $_SESSION['usuario_email'] ?? 'adm@devin.com'; // Atribui um valor à variável PHP $email.
$pagina  = requestString($_GET, 'pagina'); // Detalhe DevIN: Identifica a página solicitada na navegação ADM.
if ($pagina === 'estatisticas') $pagina = 'inicio'; // Detalhe DevIN: Links antigos de Estatísticas exibem o novo Início do ADM.
$categoriaReport = requestString($_GET, 'categoria'); // Atribui um valor à variável PHP $categoriaReport.
$categoriasReport = ['vagas', 'empresas', 'pessoas']; // Atribui um valor à variável PHP $categoriasReport.
if (!in_array($categoriaReport, $categoriasReport, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    $categoriaReport = 'vagas'; // Atribui um valor à variável PHP $categoriaReport.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$paginasPermitidas = ['inicio', 'empresas', 'candidatos', 'posts', 'reports', 'suporte', 'sobre', 'perfil']; // Detalhe DevIN: Atribui um valor à variável PHP $paginasPermitidas.
if (!in_array($pagina, $paginasPermitidas, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Usa uma lista permitida para evitar que a URL selecione páginas arbitrárias.
    $pagina = 'inicio'; // Atribui um valor à variável PHP $pagina.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| PROCESSAMENTO DE AÇÕES DE MODERAÇÃO E PERFIL (POST) // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Toda alteração administrativa precisa trazer o token associado à sessão atual.
    requireValidCsrf(false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    // Gate obrigatório no backend: não depende de JS nem do modal de exclusão.
    AdminGate::interceptAdminPost(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $action = requestString($_POST, 'action'); // Atribui um valor à variável PHP $action.

        // A mesma ação trata exclusões de três tipos; um mapa fechado escolhe tabela e chave primária.
        if (in_array($action, ['admin_delete_pessoa', 'admin_delete_empresa', 'admin_delete_vaga'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $id = (int) requestString($_POST, 'id'); // Atribui um valor à variável PHP $id.
            if ($id <= 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Registro inválido.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $targets = [ // Atribui um valor à variável PHP $targets.
                'admin_delete_pessoa'  => ['pessoa', 'id_pessoa'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'admin_delete_empresa' => ['empresa', 'id_empresa'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'admin_delete_vaga'    => ['vagas', 'id_vaga'], // Declara ou continua um valor literal usado pela instrução em andamento.
            ]; // Finaliza expressão, lista, função ou bloco sintático.

            /* A lista fechada limita quais tabelas/colunas podem ser usadas no SQL dinâmico.
             * O identificador do registro permanece como parâmetro preparado. */
            [$table, $column] = $targets[$action]; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.

            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                $stmt = $conn->prepare("DELETE FROM {$table} WHERE {$column} = ?"); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->bind_param('i', $id); // Prepara, parametriza ou executa operação SQL por interface do banco.
                $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.

                if ($stmt->affected_rows !== 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new RuntimeException('Registro não encontrado.'); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                $stmt->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['admin_success'] = 'Registro excluído com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: adm.php?pagina=' . ($action === 'admin_delete_vaga' ? 'posts' : ($action === 'admin_delete_empresa' ? 'empresas' : 'candidatos'))); // Detalhe DevIN: Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'resolve_job_report') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $reportId = filter_var($_POST['id_report'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $reportId.
            $verdict = requestString($_POST, 'veredito'); // Atribui um valor à variável PHP $verdict.
            if ($reportId === false) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Denúncia inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ensureJobReportsSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $notificationsDelivered = decideJobReport($conn, $reportId, $verdict, (int) $_SESSION['usuario_id']); // Atribui um valor à variável PHP $notificationsDelivered.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['admin_success'] = $notificationsDelivered // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'Denúncia analisada. As notificações foram encaminhadas para a aba de conversas.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Decisão registrada; algumas notificações estão pendentes e serão reenviadas automaticamente.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: adm.php?pagina=reports'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'resolve_profile_report') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $reportId = filter_var($_POST['id_report'] ?? null, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $reportId.
            $categoria = requestString($_POST, 'categoria'); // Atribui um valor à variável PHP $categoria.
            $verdict = requestString($_POST, 'veredito'); // Atribui um valor à variável PHP $verdict.
            if ($reportId === false || !in_array($categoria, $categoriasReport, true) || !in_array($verdict, ['manter', 'excluir'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Denúncia inválida.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                ensureProfileReportsSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $notificationDelivered = decideProfileReport($conn, $reportId, $verdict, (int) $_SESSION['usuario_id']); // Atribui um valor à variável PHP $notificationDelivered.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $_SESSION['admin_success'] = $notificationDelivered // Atribui propriedade, resultado ou associação de chave e valor.
                ? ($verdict === 'excluir' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ? 'Denúncia aceita. O perfil denunciado foi removido e o denunciante foi notificado.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : 'Denúncia recusada. O perfil foi mantido e o denunciante foi notificado.') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Decisão registrada, mas não foi possível enviar a mensagem ao denunciante.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: adm.php?pagina=reports&categoria=' . rawurlencode($categoria)); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_profile') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $savedProfile = updateProfile($tipo, (int) $_SESSION['usuario_id'], $_POST, $_FILES['foto'] ?? null); // Atribui um valor à variável PHP $savedProfile.
            $_SESSION['usuario_nome'] = $savedProfile['nome']; // Atribui propriedade, resultado ou associação de chave e valor.
            $_SESSION['usuario_email'] = $savedProfile['email']; // Atribui propriedade, resultado ou associação de chave e valor.
            $_SESSION['profile_success'] = !empty($savedProfile['email_alterado']) // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'E-mail alterado com sucesso. No próximo acesso, entre com o novo endereço.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Perfil atualizado com sucesso.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: adm.php?pagina=' . rawurlencode($pagina) . '&perfil=meu'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'update_settings') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            updateLanguage($tipo, (int) $_SESSION['usuario_id'], requestString($_POST, 'idioma') ?: 'pt-BR'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $_SESSION['settings_success'] = 'Idioma salvo com sucesso.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: adm.php?pagina=' . rawurlencode($pagina) . '&configuracoes=1'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if ($action === 'delete_account') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            deleteProfile($tipo, (int) $_SESSION['usuario_id']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            header('Location: logout.php?destino=index'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('Erro no dashboard ADM: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        if ($action === 'update_settings') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['settings_error'] = 'Não foi possível salvar o idioma. Tente novamente.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: adm.php?pagina=' . rawurlencode($pagina) . '&configuracoes=1'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } elseif (str_starts_with($action, 'admin_delete_')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['admin_error'] = 'Não foi possível excluir o registro. Ele pode possuir dados vinculados no sistema.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: adm.php?pagina=' . ($action === 'admin_delete_vaga' ? 'posts' : ($action === 'admin_delete_empresa' ? 'empresas' : 'candidatos'))); // Detalhe DevIN: Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } elseif ($action === 'resolve_job_report') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['admin_error'] = $exception instanceof InvalidArgumentException // Atribui propriedade, resultado ou associação de chave e valor.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível registrar a decisão da denúncia.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: adm.php?pagina=reports'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } elseif ($action === 'resolve_profile_report') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['admin_error'] = $exception instanceof InvalidArgumentException // Atribui propriedade, resultado ou associação de chave e valor.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível concluir a denúncia.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            $categoria = requestString($_POST, 'categoria'); // Atribui um valor à variável PHP $categoria.
            if (!in_array($categoria, $categoriasReport, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $categoria = 'vagas'; // Atribui um valor à variável PHP $categoria.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            header('Location: adm.php?pagina=reports&categoria=' . rawurlencode($categoria)); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } elseif ($action === 'update_profile') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $_SESSION['profile_error'] = $exception instanceof InvalidArgumentException // Atribui propriedade, resultado ou associação de chave e valor.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível atualizar o perfil. Seus dados foram mantidos.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            header('Location: adm.php?pagina=' . rawurlencode($pagina) . '&perfil=meu'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } else { // Define ramo alternativo para condição anterior.
            $_SESSION['profile_error'] = 'Não foi possível concluir a operação. Tente novamente.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: adm.php?pagina=perfil'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

/*
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
| CONSULTA DE DADOS PARA MODERAÇÃO // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
|-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
*/

$admId       = (int) $_SESSION['usuario_id']; // Atribui um valor à variável PHP $admId.
$perfilAtual = findProfile($tipo, $admId); // Atribui um valor à variável PHP $perfilAtual.

if (!$perfilAtual) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    header('Location: logout.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
    exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$idiomaAtual = getProfileLanguage($tipo, $admId); // Atribui um valor à variável PHP $idiomaAtual.

$empresasAdmin = []; // Atribui um valor à variável PHP $empresasAdmin.
$usuariosAdmin = []; // Atribui um valor à variável PHP $usuariosAdmin.
$vagasAdmin    = []; // Atribui um valor à variável PHP $vagasAdmin.
$reportsAdmin  = []; // Atribui um valor à variável PHP $reportsAdmin.
$profileReportsAdmin = []; // Atribui um valor à variável PHP $profileReportsAdmin.
$reportCounts = ['vagas' => 0, 'empresas' => 0, 'pessoas' => 0]; // Atribui um valor à variável PHP $reportCounts.
$totalReportsAdmin = 0; // Atribui um valor à variável PHP $totalReportsAdmin.

try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $conn = getDatabaseConnection(); // Atribui um valor à variável PHP $conn.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        // A consulta reúne os dados necessários para montar a lista de empresas moderáveis.
        $resultEmpresas = $conn->query('SELECT id_empresa AS id, nome, email, cnpj FROM empresa ORDER BY nome'); // Executa ou lê resultados de uma consulta ao banco.
        $empresasAdmin  = $resultEmpresas ? $resultEmpresas->fetch_all(MYSQLI_ASSOC) : []; // Executa ou lê resultados de uma consulta ao banco.

        // LEFT JOIN mantém candidatos sem currículo na lista e COALESCE evita valores nulos na interface.
        $resultPessoas  = $conn->query('
            SELECT p.id_pessoa AS id, p.nome, p.email, p.cpf,
                COALESCE(cu.nome_social, "") AS nome_social,
                COALESCE(cu.grau_de_escolaridade, "") AS grau_de_escolaridade,
                COALESCE(cu.cursos, "") AS cursos,
                COALESCE(cu.experiencia, "") AS experiencia,
                COALESCE(cu.idiomas, "") AS idiomas
            FROM pessoa p
            LEFT JOIN curriculo cu ON cu.id_pessoa = p.id_pessoa
            ORDER BY p.nome
        '); // Declara ou continua um valor literal usado pela instrução em andamento.
        $usuariosAdmin  = $resultPessoas ? $resultPessoas->fetch_all(MYSQLI_ASSOC) : []; // Executa ou lê resultados de uma consulta ao banco.

        // Consulta as vagas apenas na aba responsável por moderá-las.
        if ($pagina === 'posts') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            ensureJobCompensationSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $resultVagas = $conn->query("
                SELECT v.id_vaga AS id, v.titulo, COALESCE(v.descricao, '') AS descricao, e.nome AS empresa,
                       v.salario_mensal, v.limite_aprovados, v.tempo_vaga, v.data_encerramento, v.encerrada_em
                FROM vagas v
                INNER JOIN empresa e ON e.id_empresa = v.id_empresa
                ORDER BY v.id_vaga DESC
            "); // Declara ou continua um valor literal usado pela instrução em andamento.
            $vagasAdmin = $resultVagas ? $resultVagas->fetch_all(MYSQLI_ASSOC) : []; // Executa ou lê resultados de uma consulta ao banco.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        ensureJobReportsSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            if (!dispatchJobReportNotifications($conn)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $_SESSION['admin_error'] = 'Algumas notificações de análises anteriores ainda estão pendentes de entrega.'; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (Throwable $notificationException) { // Captura exceção ou erro para tratar a falha de execução.
            error_log('Não foi possível reenviar notificações de denúncias: ' . $notificationException->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $_SESSION['admin_error'] = 'Algumas notificações de análises anteriores ainda estão pendentes de entrega.'; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $resultReports = $conn->query('
            SELECT r.*,
                   e.email AS email_empresa,
                   COALESCE(rp.email, re.email, \'\') AS email_denunciante,
                   COALESCE(NULLIF(r.descricao_vaga, \'\'), v.descricao, \'\') AS descricao_exibicao,
                   CASE WHEN r.descricao_vaga IS NULL THEN COALESCE(v.salario_mensal, r.salario_mensal) ELSE r.salario_mensal END AS salario_exibicao,
                   CASE WHEN r.descricao_vaga IS NULL THEN COALESCE(v.limite_aprovados, r.limite_aprovados) ELSE r.limite_aprovados END AS limite_exibicao
            FROM reports_vagas r
            LEFT JOIN vagas v ON v.id_vaga = r.id_vaga
            LEFT JOIN empresa e ON e.id_empresa = r.id_empresa
            LEFT JOIN pessoa rp ON r.tipo_denunciante = "pessoa" AND rp.id_pessoa = r.id_denunciante
            LEFT JOIN empresa re ON r.tipo_denunciante = "empresa" AND re.id_empresa = r.id_denunciante
            WHERE r.status = "pendente"
               OR r.analisado_em >= DATE_SUB(NOW(), INTERVAL 1 DAY)
            ORDER BY FIELD(r.status, "pendente", "mantida", "excluida"), r.criado_em DESC, r.id DESC
        '); // Declara ou continua um valor literal usado pela instrução em andamento.
        $reportsAdmin = $resultReports->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.

        if ($pagina === 'reports') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            ensureProfileReportsSchema($conn); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                if (!dispatchProfileReportNotifications($conn)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    $_SESSION['admin_error'] = 'Algumas notificações de denúncias de perfil estão pendentes de entrega.'; // Atribui propriedade, resultado ou associação de chave e valor.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } catch (Throwable $notificationException) { // Captura exceção ou erro para tratar a falha de execução.
                error_log('Não foi possível reenviar notificações de denúncias de perfil: ' . $notificationException->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                $_SESSION['admin_error'] = 'Algumas notificações de denúncias de perfil estão pendentes de entrega.'; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $resultProfileReports = $conn->query('
                SELECT r.*,
                       COALESCE(tp.email, te.email, \'\') AS email_denunciado,
                       COALESCE(te.cnpj, \'\') AS cnpj_denunciado,
                       COALESCE(rp.email, re.email, \'\') AS email_denunciante
                FROM reports_perfis r
                LEFT JOIN pessoa tp ON r.tipo_denunciado = "pessoa" AND tp.id_pessoa = r.id_denunciado
                LEFT JOIN empresa te ON r.tipo_denunciado = "empresa" AND te.id_empresa = r.id_denunciado
                LEFT JOIN pessoa rp ON r.tipo_denunciante = "pessoa" AND rp.id_pessoa = r.id_denunciante
                LEFT JOIN empresa re ON r.tipo_denunciante = "empresa" AND re.id_empresa = r.id_denunciante
                WHERE r.status = "pendente"
                   OR r.analisado_em >= DATE_SUB(NOW(), INTERVAL 1 DAY)
                ORDER BY FIELD(r.status, "pendente", "concluida"), r.criado_em DESC, r.id DESC
            '); // Declara ou continua um valor literal usado pela instrução em andamento.
            $profileReportsAdmin = $resultProfileReports->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
            $reportCounts['vagas'] = count($reportsAdmin); // Atribui propriedade, resultado ou associação de chave e valor.
            foreach ($profileReportsAdmin as $profileReport) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
                $category = $profileReport['tipo_denunciado'] === 'empresa' ? 'empresas' : 'pessoas'; // Atribui um valor à variável PHP $category.
                $reportCounts[$category]++; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $totalReportsAdmin = $reportCounts[$categoriaReport]; // Atribui um valor à variável PHP $totalReportsAdmin.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $conn->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Erro ao carregar moderação ADM: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $_SESSION['admin_error'] = 'Não foi possível carregar os registros de moderação.'; // Atribui propriedade, resultado ou associação de chave e valor.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="<?= h($idiomaAtual) ?>"> <!-- Declara elemento raiz do documento HTML. Contém dado dinâmico processado pelo PHP. -->
<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | Dashboard Administrativo</title> <!-- Declara elemento de marcação. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/dashboard.css?v=<?= filemtime(__DIR__ . '/../css/dashboard.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <link rel="stylesheet" href="../css/ui-consistency.css?v=<?= filemtime(__DIR__ . '/../css/ui-consistency.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->
<body> <!-- Declara corpo visível da página. -->
    <main class="dashboard-shell page-<?= h($pagina) ?>" data-tipo="<?= h($tipo) ?>"> <!-- Declara conteúdo principal da página. Contém dado dinâmico processado pelo PHP. -->
        <aside class="sidebar"> <!-- Declara conteúdo auxiliar. -->
            <div class="sidebar-topo"> <!-- Declara agrupamento de elementos. -->
                <a class="brand" href="adm.php"> <!-- Declara link de navegação. -->
                    <span class="brand-text">Dev<span>IN</span></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </a> <!-- Fecha elemento a do documento. -->
                <button class="menu-toggle" type="button" aria-label="Abrir ou fechar menu" aria-expanded="true" data-toggle-menu> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                    <span></span><span></span><span></span> <!-- Declara trecho em linha. A linha reúne múltiplos elementos. -->
                </button> <!-- Fecha elemento button do documento. -->
            </div> <!-- Fecha elemento div do documento. -->

            <nav class="menu-principal" aria-label="Menu principal"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
                <a class="<?= ativo($pagina, 'inicio') ?>" href="adm.php?pagina=inicio" aria-current="<?= $pagina === 'inicio' ? 'page' : 'false' ?>"><?= dashboardIcon('home') ?><span class="menu-text">Início</span></a> <!-- Detalhe DevIN: Abre o painel estatístico como página inicial com ícone de casinha. -->
                <a class="<?= ativo($pagina, 'empresas') ?>" href="adm.php?pagina=empresas"><?= dashboardIcon('building') ?><span class="menu-text">Empresas</span></a> <!-- Detalhe DevIN: Mantém as empresas em uma seção administrativa exclusiva. -->
                <a class="<?= ativo($pagina, 'posts') ?>" href="adm.php?pagina=posts"><?= dashboardIcon('briefcase') ?><span class="menu-text">Vagas</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <a class="<?= ativo($pagina, 'candidatos') ?>" href="adm.php?pagina=candidatos"><?= dashboardIcon('user') ?><span class="menu-text">Pessoas</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <a class="<?= ativo($pagina, 'reports') ?>" href="adm.php?pagina=reports"><?= dashboardIcon('flag') ?><span class="menu-text">Reports</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <!-- Suporte possui um ícone exclusivo de boia e exibe chamados dos usuários. -->
                <a class="<?= ativo($pagina, 'suporte') ?>" href="adm.php?pagina=suporte"><?= dashboardIcon('lifebuoy') ?><span class="menu-text">Suporte</span><span data-support-menu-count class="message-unread-badge" hidden></span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <a class="<?= ativo($pagina, 'sobre') ?>" href="adm.php?pagina=sobre"><?= dashboardIcon('info') ?><span class="menu-text">Sobre nós</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
            </nav> <!-- Fecha elemento nav do documento. -->

            <div class="conta"> <!-- Declara agrupamento de elementos. -->
                <details class="perfil-dropdown"> <!-- Declara elemento de marcação. -->
                    <summary class="perfil-link"><?= profileAvatar($perfilAtual, 'avatar-mini') ?><span class="menu-text">Perfil</span></summary> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                    <div class="perfil-menu"> <!-- Declara agrupamento de elementos. -->
                        <button type="button" data-open-profile aria-label="Meu perfil"><?= profileAvatar($perfilAtual, 'avatar-foto') ?><span class="menu-text">Meu perfil</span></button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                        <button type="button" data-open-settings aria-label="Configurações"><?= dashboardIcon('settings') ?><span class="menu-text">Configurações</span></button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                        <a href="JarvisT.php"><?= dashboardIcon('settings') ?><span class="menu-text">Configurar Token 2</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </details> <!-- Fecha elemento details do documento. -->
                <a class="sair" href="logout.php" data-confirm-logout="Tem certeza que deseja sair da sua conta?"><?= dashboardIcon('logout') ?><span class="menu-text">Sair da Conta</span></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
            </div> <!-- Fecha elemento div do documento. -->
        </aside> <!-- Fecha elemento aside do documento. -->

        <section class="lista-area"> <!-- Declara seção temática. -->
            <?php if (!empty($_SESSION['admin_error'])): ?>
                <div class="dashboard-toast dashboard-toast--error" data-auto-dismiss-toast role="alert"> <!-- Declara agrupamento de elementos. -->
                    <p class="dashboard-toast__msg dashboard-toast__msg--error"><?= h($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                    <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                </div> <!-- Fecha elemento div do documento. -->
            <?php endif; ?>
            <?php if (!empty($_SESSION['admin_success'])): ?>
                <div class="dashboard-toast dashboard-toast--success" data-auto-dismiss-toast role="status"> <!-- Declara agrupamento de elementos. -->
                    <p class="dashboard-toast__msg dashboard-toast__msg--success"><?= h($_SESSION['admin_success']); unset($_SESSION['admin_success']); ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                    <button class="dashboard-toast__close" type="button" data-toast-close aria-label="Fechar">×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                </div> <!-- Fecha elemento div do documento. -->
            <?php endif; ?>

            <?php if (!in_array($pagina, ['sobre', 'suporte', 'inicio'], true)): ?> <!-- Detalhe DevIN: Compõe a navegação autorizada do dashboard. -->
                <?= dashboardListHeader( // Combina execução de código com conteúdo HTML gerado dinamicamente.
                    $pagina, // Continua expressão ou bloco pertencente a marcação button.
                    $pagina === 'candidatos' ? 'Pessoas' : ($pagina === 'posts' ? 'Vagas' : ($pagina === 'reports' ? 'Reports de ' . $categoriaReport : ($pagina === 'perfil' ? 'Perfil' : 'Empresas'))), // Atribui um valor à variável PHP $pagina.
                    $pagina === 'empresas' ? 'Pesquisar empresas por nome ou e-mail...' : ($pagina === 'posts' ? 'Pesquisar vagas por título ou empresa...' : 'Pesquisar por nome ou habilidade...'), // Detalhe DevIN: Atribui um valor à variável PHP $pagina.
                    $pagina === 'candidatos' ? count($usuariosAdmin) . ' candidatos' : ($pagina === 'posts' ? count($vagasAdmin) . ' vagas' : ($pagina === 'reports' ? $totalReportsAdmin . ' reports' : ($pagina === 'empresas' ? count($empresasAdmin) . ' empresas' : ''))) // Detalhe DevIN: Atribui um valor à variável PHP $pagina.
                ) ?>
                <?php if (in_array($pagina, ['empresas', 'candidatos', 'posts', 'reports'], true)): ?> <!-- Detalhe DevIN: Compõe a navegação autorizada do dashboard. -->
                    <?php if ($pagina === 'reports'): ?>
                        <nav class="report-folders" aria-label="Categorias de denúncias"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
                            <a class="<?= $categoriaReport === 'vagas' ? 'ativo' : '' ?>" href="adm.php?pagina=reports&categoria=vagas"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                                <?= dashboardIcon('briefcase') ?><span>Vagas</span><strong><?= $reportCounts['vagas'] ?></strong>
                            </a> <!-- Fecha elemento a do documento. -->
                            <a class="<?= $categoriaReport === 'empresas' ? 'ativo' : '' ?>" href="adm.php?pagina=reports&categoria=empresas"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                                <?= dashboardIcon('building') ?><span>Empresas</span><strong><?= $reportCounts['empresas'] ?></strong>
                            </a> <!-- Fecha elemento a do documento. -->
                            <a class="<?= $categoriaReport === 'pessoas' ? 'ativo' : '' ?>" href="adm.php?pagina=reports&categoria=pessoas"> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
                                <?= dashboardIcon('user') ?><span>Pessoas</span><strong><?= $reportCounts['pessoas'] ?></strong>
                            </a> <!-- Fecha elemento a do documento. -->
                        </nav> <!-- Fecha elemento nav do documento. -->
                        <p class="list-section-label"><?= $categoriaReport === 'vagas' ? 'Denúncias de vagas' : ($categoriaReport === 'empresas' ? 'Denúncias de empresas' : 'Denúncias de pessoas') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                    <?php else: ?>
                        <p class="list-section-label">Disponíveis</p> <!-- Declara parágrafo. -->
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($pagina === 'inicio'): ?> <!-- Detalhe DevIN: Compõe a navegação autorizada do dashboard. -->
                <?php require __DIR__ . '/components/admin-overview.php'; ?>
            <?php elseif ($pagina === 'suporte'): ?>
                <?php require __DIR__ . '/components/support-admin.php'; ?>
            <?php elseif ($pagina === 'sobre'): ?>
                <?= aboutPage() ?>
            <?php elseif ($pagina === 'perfil'): ?>
                <section class="perfil-card"> <!-- Declara seção temática. -->
                    <a class="fechar-card" href="adm.php?pagina=inicio">×</a> <!-- Declara link de navegação. -->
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
                <?php if (!$usuariosAdmin): ?><p class="empty-state">Nenhum candidato cadastrado.</p><?php endif; ?>
                <?php foreach ($usuariosAdmin as $usuario): ?>
                    <?php $detalhesCandidato = dashboardCandidateDetails($usuario); ?>
                    <article class="item-card" data-detail="<?= h($detalhesCandidato['summary']) ?>" data-detail-name="<?= h($detalhesCandidato['name']) ?>" data-detail-summary="<?= h($detalhesCandidato['summary']) ?>" data-detail-role="Candidato DevIN" data-detail-tags="<?= h($detalhesCandidato['tags']) ?>" data-filter-tags="<?= h('Candidato|' . ($usuario['grau_de_escolaridade'] ?: 'Formação não informada')) ?>" data-detail-experience="<?= h($detalhesCandidato['experience']) ?>" data-detail-action-label="Excluir registro"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                        <span class="card-avatar"><?= dashboardIcon('user') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <div> <!-- Declara agrupamento de elementos. -->
                            <h2><?= h($usuario['nome']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                            <p><?= h($usuario['email']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                            <?= dashboardCardTags('Candidato|Perfil ativo') ?>
                        </div> <!-- Fecha elemento div do documento. -->
                        <form method="post" onsubmit="return confirm('Excluir este candidato permanentemente?');"> <!-- Declara formulário de entrada de dados. Vincula um evento da interface. -->
                            <input type="hidden" name="action" value="admin_delete_pessoa"> <!-- Declara campo de entrada. -->
                            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                            <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                            <button class="btn danger" type="submit" data-detail-action-target>Excluir perfil</button> <!-- Declara botão de ação. -->
                        </form> <!-- Fecha elemento form do documento. -->
                    </article> <!-- Fecha elemento article do documento. -->
                <?php endforeach; ?>
            <?php elseif ($pagina === 'posts'): ?>
                <?php if (!$vagasAdmin): ?><p class="empty-state">Nenhuma vaga publicada.</p><?php endif; ?>
                <?php foreach ($vagasAdmin as $vaga): ?>
                    <?php // Abre código PHP interpretado no servidor.
                    $salarioExibido = (float)$vaga['salario_mensal'] > 0 ? 'R$ ' . number_format((float)$vaga['salario_mensal'], 2, ',', '.') : 'A combinar'; // Atribui um valor à variável PHP $salarioExibido.
                    $limiteExibido = (int)$vaga['limite_aprovados'] > 0 ? (string)$vaga['limite_aprovados'] : 'Sem limite'; // Atribui um valor à variável PHP $limiteExibido.
                    $encerramentoExibido = !empty($vaga['data_encerramento']) ? date('d/m/Y H:i', strtotime($vaga['data_encerramento'])) : 'Sem prazo'; // Atribui um valor à variável PHP $encerramentoExibido.
                    $vagaStatus = !empty($vaga['encerrada_em']) ? 'Encerrada' : 'Publicada'; // Atribui um valor à variável PHP $vagaStatus.
                    ?>
                    <article class="item-card" data-detail="<?= h($vaga['descricao'] ?: 'Sem descrição informada.') ?>" data-job-title="<?= h($vaga['titulo']) ?>" data-detail-role="<?= h('Vaga publicada por ' . $vaga['empresa']) ?>" data-detail-tags="Vaga|<?= h($vaga['empresa'] . '|' . $vagaStatus) ?>" data-detail-meta="<?= h($vagaStatus) ?>" data-detail-experience="<?= h('Publicação::' . date('d/m/Y', strtotime($vaga['tempo_vaga'])) . '|Salário mensal::' . $salarioExibido . '|Limite de vagas::' . $limiteExibido . '|Encerramento::' . $encerramentoExibido) ?>" data-detail-action-label="Excluir vaga"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                        <span class="card-avatar"><?= dashboardIcon('briefcase') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <div> <!-- Declara agrupamento de elementos. -->
                            <h2><?= h($vaga['titulo']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                            <p><?= h($vaga['empresa']) ?> · <?= h($vaga['descricao'] ?: 'Sem descrição informada.') ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                            <?= dashboardCardTags('Vaga|' . $vaga['empresa'] . '|' . $vagaStatus) ?>
                        </div> <!-- Fecha elemento div do documento. -->
                        <form method="post" onsubmit="return confirm('Excluir esta vaga?');"> <!-- Declara formulário de entrada de dados. Vincula um evento da interface. -->
                            <input type="hidden" name="action" value="admin_delete_vaga"> <!-- Declara campo de entrada. -->
                            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                            <input type="hidden" name="id" value="<?= (int) $vaga['id'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                            <button class="btn danger" type="submit" data-detail-action-target>Excluir vaga</button> <!-- Declara botão de ação. -->
                        </form> <!-- Fecha elemento form do documento. -->
                    </article> <!-- Fecha elemento article do documento. -->
                <?php endforeach; ?>
            <?php elseif ($pagina === 'reports'): ?>
                <?php if ($categoriaReport === 'vagas'): ?>
                    <?php if (!$reportsAdmin): ?><p class="empty-state">Nenhuma vaga foi denunciada.</p><?php endif; ?>
                    <?php foreach ($reportsAdmin as $report): ?>
                    <?php // Abre código PHP interpretado no servidor.
                    if ($report['status'] === 'mantida') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $statusReport = 'Vaga mantida'; // Atribui um valor à variável PHP $statusReport.
                    } elseif ($report['status'] === 'excluida') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        $statusReport = 'Vaga excluída'; // Atribui um valor à variável PHP $statusReport.
                    } else { // Define ramo alternativo para condição anterior.
                        $statusReport = 'Aguardando análise'; // Atribui um valor à variável PHP $statusReport.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    $motivosReport = [ // Atribui um valor à variável PHP $motivosReport.
                        'fraude' => 'Fraude ou golpe', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'informacao_falsa' => 'Informações falsas ou enganosas', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'discriminacao' => 'Discriminação', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'conteudo_inadequado' => 'Conteúdo inadequado', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'vaga_expirada' => 'Vaga expirada ou indisponível', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'outro' => 'Outro', // Declara ou continua um valor literal usado pela instrução em andamento.
                    ]; // Finaliza expressão, lista, função ou bloco sintático.
                    $descricaoVaga = trim((string) ($report['descricao_exibicao'] ?? '')); // Atribui um valor à variável PHP $descricaoVaga.
                    $salarioVaga = (float) ($report['salario_exibicao'] ?? 0) > 0 // Atribui um valor à variável PHP $salarioVaga.
                        ? 'R$ ' . number_format((float) $report['salario_exibicao'], 2, ',', '.') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : 'A combinar'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    $limiteAprovados = (int) ($report['limite_exibicao'] ?? 0) > 0 // Atribui um valor à variável PHP $limiteAprovados.
                        ? (string) $report['limite_exibicao'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : 'Sem limite'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    $analiseReport = $report['status'] === 'pendente' // Atribui um valor à variável PHP $analiseReport.
                        ? 'Aguardando decisão' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : (string) $report['parecer']; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ?>
                    <article class="item-card report-card" data-job-report-card data-detail="<?= h($descricaoVaga ?: 'Sem descrição informada.') ?>" data-report-job-description="<?= h($descricaoVaga ?: 'Sem descrição informada.') ?>" data-report-job-salary="<?= h($salarioVaga) ?>" data-report-job-limit="<?= h($limiteAprovados) ?>" data-detail-name="<?= h($report['titulo_vaga']) ?>" data-report-id="<?= (int) $report['id'] ?>" data-report-created-at="<?= h(date('d/m/Y H:i', strtotime($report['criado_em']))) ?>" data-report-target-id="<?= (int) $report['id_vaga'] ?>" data-report-company="<?= h($report['nome_empresa']) ?>" data-report-company-email="<?= h($report['email_empresa'] ?? '') ?>" data-report-reporter="<?= h($report['nome_denunciante']) ?>" data-report-reporter-email="<?= h($report['email_denunciante'] ?? '') ?>" data-report-reporter-type="<?= h($report['tipo_denunciante'] === 'empresa' ? 'Empresa' : 'Pessoa') ?>" data-report-reporter-id="<?= (int) $report['id_denunciante'] ?>" data-report-reason="<?= h($motivosReport[$report['motivo']] ?? $report['motivo']) ?>" data-report-message="<?= h($report['detalhes']) ?>" data-report-analysis="<?= h($analiseReport) ?>" data-report-decision="<?= $report['status'] === 'pendente' ? 'true' : 'false' ?>"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                        <span class="card-avatar"><?= dashboardIcon('info') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <div class="report-card-content"> <!-- Declara agrupamento de elementos. -->
                            <h2><?= h($report['titulo_vaga']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                            <p><span>Empresa:</span> <?= h($report['nome_empresa']) ?> · <span>Denunciante:</span> <?= h($report['nome_denunciante']) ?> (<span><?= h($report['tipo_denunciante'] === 'empresa' ? 'Empresa' : 'Pessoa') ?></span> #<?= (int) $report['id_denunciante'] ?>)</p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                            <?php if (!empty($report['email_denunciante'])): ?><p class="report-card-meta"><?= h($report['email_denunciante']) ?></p><?php endif; ?>
                            <p class="report-card-meta"><span>Denúncia #</span><?= (int) $report['id'] ?> · <span>Vaga #</span><?= (int) $report['id_vaga'] ?> · <span>Enviada em</span> <?= h(date('d/m/Y H:i', strtotime($report['criado_em']))) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                            <p><span>Motivo:</span> <span><?= h($motivosReport[$report['motivo']] ?? $report['motivo']) ?></span></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                            <p><?= h($report['detalhes']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                            <?= dashboardCardTags($statusReport) ?>
                        </div> <!-- Fecha elemento div do documento. -->
                        <?php if ($report['status'] === 'pendente'): ?>
                            <div class="report-card-actions"> <!-- Declara agrupamento de elementos. -->
                                <button class="btn primary" type="button" data-open-report-analysis>Fazer análise</button> <!-- Declara botão de ação. -->
                            </div> <!-- Fecha elemento div do documento. -->
                            <form hidden method="post" data-report-keep-form> <!-- Declara formulário de entrada de dados. -->
                                <input type="hidden" name="action" value="resolve_job_report"> <!-- Declara campo de entrada. -->
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <input type="hidden" name="id_report" value="<?= (int) $report['id'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <input type="hidden" name="veredito" value="manter"> <!-- Declara campo de entrada. -->
                            </form> <!-- Fecha elemento form do documento. -->
                            <form hidden method="post" data-report-delete-form data-report-exclusion-form> <!-- Declara formulário de entrada de dados. -->
                                <input type="hidden" name="action" value="resolve_job_report"> <!-- Declara campo de entrada. -->
                                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <input type="hidden" name="id_report" value="<?= (int) $report['id'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                <input type="hidden" name="veredito" value="excluir"> <!-- Declara campo de entrada. -->
                            </form> <!-- Fecha elemento form do documento. -->
                        <?php endif; ?>
                    </article> <!-- Fecha elemento article do documento. -->
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php // Abre código PHP interpretado no servidor.
                    $tipoPerfilReport = $categoriaReport === 'empresas' ? 'empresa' : 'pessoa'; // Atribui um valor à variável PHP $tipoPerfilReport.
                    $perfilReportsCategoria = array_values(array_filter( // Atribui um valor à variável PHP $perfilReportsCategoria.
                        $profileReportsAdmin, // Continua expressão ou bloco pertencente a marcação input.
                        static fn (array $report): bool => $report['tipo_denunciado'] === $tipoPerfilReport // Continua expressão ou bloco pertencente a marcação input.
                    )); // Finaliza expressão, lista, função ou bloco sintático.
                    $rotuloPerfilReport = $tipoPerfilReport === 'empresa' ? 'Empresa' : 'Pessoa'; // Atribui um valor à variável PHP $rotuloPerfilReport.
                    $motivosPerfilReport = [ // Atribui um valor à variável PHP $motivosPerfilReport.
                        'assedio' => 'Assédio ou comportamento abusivo', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'fraude' => 'Fraude ou golpe', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'falsidade' => 'Informações falsas', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'conteudo_inadequado' => 'Conteúdo inadequado', // Declara ou continua um valor literal usado pela instrução em andamento.
                        'outro' => 'Outro', // Declara ou continua um valor literal usado pela instrução em andamento.
                    ]; // Finaliza expressão, lista, função ou bloco sintático.
                    ?>
                    <?php if (!$perfilReportsCategoria): ?><p class="empty-state">Nenhum perfil foi denunciado.</p><?php endif; ?>
                    <?php foreach ($perfilReportsCategoria as $report): ?>
                        <?php // Abre código PHP interpretado no servidor.
                        $statusPerfilReport = $report['status'] === 'pendente' ? 'Aguardando análise' : 'Concluída'; // Atribui um valor à variável PHP $statusPerfilReport.
                        $tipoDenunciante = $report['tipo_denunciante'] === 'empresa' ? 'Empresa' : 'Pessoa'; // Atribui um valor à variável PHP $tipoDenunciante.
                        ?>
                        <article class="item-card report-card profile-report-card"
                            data-detail="<?= h($report['detalhes']) ?>"
                            data-detail-name="<?= h($report['nome_denunciado']) ?>"
                            data-profile-report-card
                            data-report-id="<?= (int) $report['id'] ?>"
                            data-report-created-at="<?= h(date('d/m/Y H:i', strtotime($report['criado_em']))) ?>"
                            data-report-target-id="<?= (int) $report['id_denunciado'] ?>"
                            data-profile-report-role="<?= h($rotuloPerfilReport) ?>"
                            data-profile-report-reporter="<?= h($report['nome_denunciante']) ?>"
                            data-profile-report-reporter-email="<?= h($report['email_denunciante'] ?? '') ?>"
                            data-profile-report-reporter-type="<?= h($tipoDenunciante) ?>"
                            data-profile-report-reporter-id="<?= (int) $report['id_denunciante'] ?>"
                            data-profile-report-target-email="<?= h($report['email_denunciado'] ?? '') ?>"
                            data-profile-report-target-cnpj="<?= h($report['cnpj_denunciado'] ?? '') ?>"
                            data-profile-report-reason="<?= h($motivosPerfilReport[$report['motivo']] ?? $report['motivo']) ?>"
                            data-profile-report-message="<?= h($report['detalhes']) ?>"
                            data-profile-report-analysis="<?= h($report['status'] === 'pendente' ? 'Aguardando decisão' : (string) $report['parecer']) ?>"
                            data-detail-tags="<?= h($rotuloPerfilReport . '|' . $statusPerfilReport) ?>"
                            data-report-decision="<?= $report['status'] === 'pendente' ? 'true' : 'false' ?>">
                            <span class="card-avatar"><?= dashboardIcon($tipoPerfilReport === 'empresa' ? 'building' : 'user') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                            <div class="report-card-content"> <!-- Declara agrupamento de elementos. -->
                                <h2><?= h($report['nome_denunciado']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                                <p><span><?= h($rotuloPerfilReport) ?></span> #<?= (int) $report['id_denunciado'] ?> · <span>Denunciante:</span> <?= h($report['nome_denunciante']) ?> (<span><?= h($tipoDenunciante) ?></span> #<?= (int) $report['id_denunciante'] ?>)</p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                                <?php if (!empty($report['email_denunciado'])): ?><p class="report-card-meta"><?= h($report['email_denunciado']) ?><?= !empty($report['cnpj_denunciado']) ? ' · CNPJ ' . h($report['cnpj_denunciado']) : '' ?></p><?php endif; ?>
                                <?php if (!empty($report['email_denunciante'])): ?><p class="report-card-meta"><span>E-mail do denunciante:</span> <?= h($report['email_denunciante']) ?></p><?php endif; ?>
                                <p class="report-card-meta"><span>Denúncia #</span><?= (int) $report['id'] ?> · <span>Enviada em</span> <?= h(date('d/m/Y H:i', strtotime($report['criado_em']))) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                                <p><span>Motivo:</span> <span><?= h($motivosPerfilReport[$report['motivo']] ?? $report['motivo']) ?></span></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                                <p><?= h($report['detalhes']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                                <?= dashboardCardTags($statusPerfilReport) ?>
                            </div> <!-- Fecha elemento div do documento. -->
                            <?php if ($report['status'] === 'pendente'): ?>
                                <div class="report-card-actions"> <!-- Declara agrupamento de elementos. -->
                                    <button class="btn primary" type="button" data-open-report-analysis>Fazer análise</button> <!-- Declara botão de ação. -->
                                </div> <!-- Fecha elemento div do documento. -->
                                <form hidden method="post" data-report-keep-form> <!-- Declara formulário de entrada de dados. -->
                                    <input type="hidden" name="action" value="resolve_profile_report"> <!-- Declara campo de entrada. -->
                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <input type="hidden" name="id_report" value="<?= (int) $report['id'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <input type="hidden" name="categoria" value="<?= h($categoriaReport) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <input type="hidden" name="veredito" value="manter"> <!-- Declara campo de entrada. -->
                                </form> <!-- Fecha elemento form do documento. -->
                                <form hidden method="post" data-report-delete-form> <!-- Declara formulário de entrada de dados. -->
                                    <input type="hidden" name="action" value="resolve_profile_report"> <!-- Declara campo de entrada. -->
                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <input type="hidden" name="id_report" value="<?= (int) $report['id'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <input type="hidden" name="categoria" value="<?= h($categoriaReport) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                                    <input type="hidden" name="veredito" value="excluir"> <!-- Declara campo de entrada. -->
                                </form> <!-- Fecha elemento form do documento. -->
                            <?php endif; ?>
                        </article> <!-- Fecha elemento article do documento. -->
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php else: ?>
                <?php if (!$empresasAdmin): ?><p class="empty-state">Nenhuma empresa cadastrada.</p><?php endif; ?>
                <?php foreach ($empresasAdmin as $empresa): ?>
                    <article class="item-card" data-detail="<?= h('E-mail: ' . $empresa['email'] . ' | CNPJ: ' . $empresa['cnpj']) ?>" data-detail-role="Empresa cadastrada" data-detail-tags="Empresa|Perfil ativo" data-detail-experience="<?= h('Cadastro na plataforma::CNPJ ' . $empresa['cnpj']) ?>" data-detail-action-label="Excluir registro"> <!-- Declara conteúdo independente. Contém dado dinâmico processado pelo PHP. -->
                        <span class="card-avatar"><?= dashboardIcon('building') ?></span> <!-- Declara trecho em linha. Contém dado dinâmico processado pelo PHP. -->
                        <div> <!-- Declara agrupamento de elementos. -->
                            <h2><?= h($empresa['nome']) ?></h2> <!-- Declara subtítulo de segundo nível. Contém dado dinâmico processado pelo PHP. -->
                            <p><?= h($empresa['email']) ?></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. -->
                            <?= dashboardCardTags('Empresa|Perfil ativo') ?>
                        </div> <!-- Fecha elemento div do documento. -->
                        <form method="post" onsubmit="return confirm('Excluir esta empresa permanentemente?');"> <!-- Declara formulário de entrada de dados. Vincula um evento da interface. -->
                            <input type="hidden" name="action" value="admin_delete_empresa"> <!-- Declara campo de entrada. -->
                            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                            <input type="hidden" name="id" value="<?= (int) $empresa['id'] ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                            <button class="btn danger" type="submit" data-detail-action-target>Excluir empresa</button> <!-- Declara botão de ação. -->
                        </form> <!-- Fecha elemento form do documento. -->
                    </article> <!-- Fecha elemento article do documento. -->
                <?php endforeach; ?>

            <?php endif; ?>
            <?php if ($pagina === 'sobre'): ?>
                <?php require __DIR__ . '/components/dashboard-footer.php'; ?>
            <?php endif; ?>
        </section> <!-- Fecha elemento section do documento. -->

        <?php if ($pagina === 'reports'): ?>
            <dialog class="settings-modal report-confirm-modal" data-report-confirm-dialog aria-labelledby="reportConfirmTitle"> <!-- Declara elemento de marcação. Inclui atributos de acessibilidade. -->
                <div class="modal-form"> <!-- Declara agrupamento de elementos. -->
                    <span class="report-confirm-icon" aria-hidden="true"><?= dashboardIcon('info') ?></span> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
                    <h2 id="reportConfirmTitle">Excluir vaga denunciada?</h2> <!-- Declara subtítulo de segundo nível. -->
                    <p class="settings-description">A vaga será removida e a empresa e a pessoa denunciante receberão uma mensagem de conclusão.</p> <!-- Declara parágrafo. -->
                    <div class="report-confirm-actions"> <!-- Declara agrupamento de elementos. -->
                        <button class="btn secondary" type="button" data-cancel-report-exclusion>Cancelar</button> <!-- Declara botão de ação. -->
                        <button class="btn danger" type="button" data-confirm-report-exclusion>Excluir vaga</button> <!-- Declara botão de ação. -->
                    </div> <!-- Fecha elemento div do documento. -->
                </div> <!-- Fecha elemento div do documento. -->
            </dialog> <!-- Fecha elemento dialog do documento. -->
        <?php endif; ?>

        <?php if ($pagina === 'inicio'): ?> <!-- Detalhe DevIN: Compõe a navegação autorizada do dashboard. -->
            <!-- Estatísticas ocupam toda a área sem painel de detalhes de registros. -->
        <?php elseif ($pagina !== 'sobre' && $pagina !== 'perfil'): ?>
            <?= dashboardDetailPanel() ?>
        <?php else: ?>
        <aside class="detalhe-area"> <!-- Declara conteúdo auxiliar. -->
            <?php if ($pagina === 'sobre'): ?>
                <h2>Contato</h2> <!-- Declara subtítulo de segundo nível. -->
                <p>Equipe DevIN - Acesso Restrito ADM.</p> <!-- Declara parágrafo. -->
            <?php elseif ($pagina === 'perfil'): ?>
                <h2>Seu Perfil</h2> <!-- Declara subtítulo de segundo nível. -->
                <p>Controles de segurança da conta.</p> <!-- Declara parágrafo. -->
            <?php else: ?>
                <h2>Explicando tudo sobre o post selecionado</h2> <!-- Declara subtítulo de segundo nível. -->
                <p id="detailText">Selecione um post ou candidato para analisar as informações.</p> <!-- Declara parágrafo. -->
                <button class="btn danger fixed-action" type="button">Excluir Registro</button> <!-- Declara botão de ação. -->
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
                <div class="profile-photo" aria-label="Foto de perfil"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                    <?= profileAvatar($perfilAtual, 'profile-photo-preview') ?>
                </div> <!-- Fecha elemento div do documento. -->
                <div> <!-- Declara agrupamento de elementos. -->
                    <strong><?= h($perfilAtual['nome']) ?></strong> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                    <small><?= h($perfilAtual['email']) ?></small> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
                </div> <!-- Fecha elemento div do documento. -->
            </div> <!-- Fecha elemento div do documento. -->
            <div class="profile-fields"> <!-- Declara agrupamento de elementos. -->
                <label>Nome<input name="nome" type="text" value="<?= h($perfilAtual['nome']) ?>" required></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <label>E-mail<input name="email" type="email" value="<?= h($perfilAtual['email']) ?>" maxlength="254" autocomplete="email" required></label> <!-- Declara rótulo associado a um campo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <label>Senha atual (somente para alterar e-mail)<input name="senha_atual" type="password" autocomplete="current-password" maxlength="256" placeholder="Confirme sua senha se mudar o e-mail"></label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
            </div> <!-- Fecha elemento div do documento. -->
            <button class="profile-save" type="submit">Salvar</button> <!-- Declara botão de ação. -->
        </form> <!-- Fecha elemento form do documento. -->
        <form method="post" class="modal-form account-delete-form"> <!-- Declara formulário de entrada de dados. -->
            <input type="hidden" name="action" value="delete_account"> <!-- Declara campo de entrada. -->
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
            <button class="btn danger" type="submit" data-delete-account>Excluir conta</button> <!-- Declara botão de ação. -->
        </form> <!-- Fecha elemento form do documento. -->
    </dialog> <!-- Fecha elemento dialog do documento. -->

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

    <?php require __DIR__ . '/components/jarvis-admin-widget.php'; ?>
    <link rel="stylesheet" href="../css/jarvis-admin.css?v=<?= filemtime(__DIR__ . '/../css/jarvis-admin.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/jarvis-dock.js?v=<?= filemtime(__DIR__ . '/../js/jarvis-dock.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/jarvis-intents.js?v=<?= filemtime(__DIR__ . '/../js/jarvis-intents.js') ?>" defer></script> <!-- Interpreta pedidos do ADM localmente antes de consultar IA. -->
    <script src="../js/jarvis-cases.js?v=<?= filemtime(__DIR__ . '/../js/jarvis-cases.js') ?>" defer></script> <!-- Carrega chat de casos antes do JARVIS. -->
    <script src="../js/jarvis-admin-natural.js?v=<?= filemtime(__DIR__ . '/../js/jarvis-admin-natural.js') ?>" defer></script> <!-- Interpreta comandos administrativos existentes, sem enviar consultas locais ao modelo externo. -->
    <script src="../js/jarvis-semantic.js?v=<?= filemtime(__DIR__ . '/../js/jarvis-semantic.js') ?>" defer></script> <!-- Roteia apenas intenções de consulta aprovadas pelo servidor. -->
    <script src="../js/jarvis-admin.js?v=<?= filemtime(__DIR__ . '/../js/jarvis-admin.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <!-- Suporte usa estilos isolados para não alterar os componentes existentes. -->
    <?php if ($pagina === 'suporte'): ?>
        <link rel="stylesheet" href="../css/support.css?v=<?= filemtime(__DIR__ . '/../css/support.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
        <script src="../js/support-locale.js?v=<?= filemtime(__DIR__ . '/../js/support-locale.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
        <script src="../js/support-ui.js?v=<?= filemtime(__DIR__ . '/../js/support-ui.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <?php endif; ?>
 <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/site-navigation.js?v=<?= filemtime(__DIR__ . '/../js/site-navigation.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <!-- Badge de atendimento visível em todas as telas do administrador. -->
    <script src="../js/support-badge.js?v=<?= filemtime(__DIR__ . '/../js/support-badge.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/dashboard-menu.js"></script> <!-- Declara script ou dependência JavaScript. -->
    <script src="../js/dashboard-i18n.js?v=<?= filemtime(__DIR__ . '/../js/dashboard-i18n.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/dashboard.js?v=<?= filemtime(__DIR__ . '/../js/dashboard.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/konami-arcade.js?v=<?= filemtime(__DIR__ . '/../js/konami-arcade.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/mobile-arcade-secret.js?v=<?= filemtime(__DIR__ . '/../js/mobile-arcade-secret.js') ?>" defer></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->
