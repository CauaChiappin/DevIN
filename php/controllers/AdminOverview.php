<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * Consultas agregadas de administração, sem alterar registros nem revelar dados pessoais.
 * Recursos ainda não instalados retornam null em vez de falsamente informar zero.
 */
function devinAdminOverview(mysqli $db): array // Declara função/método devinAdminOverview, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $queries = [ // Atribui um valor à variável PHP $queries.
        'empresas' => 'SELECT COUNT(*) FROM empresa', // Declara ou continua um valor literal usado pela instrução em andamento.
        'pessoas' => 'SELECT COUNT(*) FROM pessoa', // Declara ou continua um valor literal usado pela instrução em andamento.
        'vagas' => 'SELECT COUNT(*) FROM vagas', // Declara ou continua um valor literal usado pela instrução em andamento.
        'candidaturas' => 'SELECT COUNT(*) FROM candidatura', // Declara ou continua um valor literal usado pela instrução em andamento.
        'contratacoes' => 'SELECT COUNT(*) FROM devin_employment_confirmations WHERE candidate_confirmed_at IS NOT NULL', // Declara ou continua um valor literal usado pela instrução em andamento.
        'denuncias_vagas' => "SELECT COUNT(*) FROM reports_vagas WHERE status = 'pendente'", // Declara ou continua um valor literal usado pela instrução em andamento.
        'denuncias_perfis' => "SELECT COUNT(*) FROM reports_perfis WHERE status = 'pendente'", // Declara ou continua um valor literal usado pela instrução em andamento.
        'suporte_aberto' => "SELECT COUNT(*) FROM support_tickets WHERE status = 'aberto'", // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
    $result = []; // Atribui um valor à variável PHP $result.
    foreach ($queries as $key => $sql) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $response = $db->query($sql); // Executa ou lê resultados de uma consulta ao banco.
            $result[$key] = (int) $response->fetch_row()[0]; // Atribui propriedade, resultado ou associação de chave e valor.
            $response->free(); // Continua expressão ou bloco pertencente a função devinAdminOverview.
        } catch (mysqli_sql_exception $error) { // Captura exceção ou erro para tratar a falha de execução.
            $result[$key] = null; // Atribui propriedade, resultado ou associação de chave e valor.
            error_log('DevIN ADM: métrica ' . $key . ' indisponível (MySQL ' . $error->getCode() . ').'); // Continua expressão ou bloco pertencente a função devinAdminOverview.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $result['denuncias_pendentes'] = $result['denuncias_vagas'] !== null && $result['denuncias_perfis'] !== null // Atribui propriedade, resultado ou associação de chave e valor.
        ? $result['denuncias_vagas'] + $result['denuncias_perfis'] : null; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    $result['top_empresas'] = []; // Atribui propriedade, resultado ou associação de chave e valor.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $ranking = $db->query('SELECT e.nome, COUNT(v.id_vaga) AS vagas FROM empresa e LEFT JOIN vagas v ON v.id_empresa = e.id_empresa GROUP BY e.id_empresa, e.nome ORDER BY vagas DESC, e.nome ASC LIMIT 8'); // Executa ou lê resultados de uma consulta ao banco.
        $result['top_empresas'] = $ranking->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
        $ranking->free(); // Continua expressão ou bloco pertencente a função devinAdminOverview.
    } catch (mysqli_sql_exception $error) { // Captura exceção ou erro para tratar a falha de execução.
        error_log('DevIN ADM: ranking de empresas indisponível (MySQL ' . $error->getCode() . ').'); // Continua expressão ou bloco pertencente a função devinAdminOverview.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return $result; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
