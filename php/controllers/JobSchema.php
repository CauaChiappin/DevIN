<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/controllers/JobSchema.php
 * Finalidade: adaptar consultas ao esquema real de vagas.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


// Detalhe DevIN: Método ensureJobCompensationSchema: encapsula uma responsabilidade reutilizável do módulo no contexto de adaptar consultas ao esquema real de vagas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function ensureJobCompensationSchema(mysqli $conn): void // Declara função/método ensureJobCompensationSchema, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $textColumns = [ // Atribui um valor à variável PHP $textColumns.
        'titulo' => 50, // Declara ou continua um valor literal usado pela instrução em andamento.
        'descricao' => 1000, // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.
    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
    $stmt = $conn->prepare('
        SELECT COLUMN_NAME, CHARACTER_MAXIMUM_LENGTH, IS_NULLABLE, COLUMN_DEFAULT,
               CHARACTER_SET_NAME, COLLATION_NAME
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = "vagas"
          AND COLUMN_NAME IN ("titulo", "descricao")
    '); // Declara ou continua um valor literal usado pela instrução em andamento.
    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $existingTextColumns = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); // Executa ou lê resultados de uma consulta ao banco.
    $stmt->close(); // Continua expressão ou bloco pertencente a função ensureJobCompensationSchema.

    foreach ($existingTextColumns as $column) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        $name = (string) $column['COLUMN_NAME']; // Atribui um valor à variável PHP $name.
        $maxLength = $textColumns[$name] ?? null; // Atribui um valor à variável PHP $maxLength.
        $currentLength = $column['CHARACTER_MAXIMUM_LENGTH']; // Atribui um valor à variável PHP $currentLength.
        if ($maxLength === null || $currentLength === null || (int) $currentLength >= $maxLength) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            continue; // Controla a continuação ou saída de laço/seleção.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $definition = 'VARCHAR(' . $maxLength . ')'; // Atribui um valor à variável PHP $definition.
        if (!empty($column['CHARACTER_SET_NAME'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $definition .= ' CHARACTER SET ' . $column['CHARACTER_SET_NAME']; // Continua expressão ou bloco pertencente a função ensureJobCompensationSchema.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!empty($column['COLLATION_NAME'])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $definition .= ' COLLATE ' . $column['COLLATION_NAME']; // Continua expressão ou bloco pertencente a função ensureJobCompensationSchema.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        $definition .= $column['IS_NULLABLE'] === 'YES' ? ' NULL' : ' NOT NULL'; // Continua expressão ou bloco pertencente a função ensureJobCompensationSchema.
        if ($column['COLUMN_DEFAULT'] !== null) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            $default = $conn->real_escape_string((string) $column['COLUMN_DEFAULT']); // Atribui um valor à variável PHP $default.
            $definition .= " DEFAULT '" . $default . "'"; // Continua expressão ou bloco pertencente a função ensureJobCompensationSchema.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $conn->query('ALTER TABLE vagas MODIFY COLUMN `' . $name . '` ' . $definition); // Executa ou lê resultados de uma consulta ao banco.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $columns = [ // Atribui um valor à variável PHP $columns.
        'salario_mensal' => 'ALTER TABLE vagas ADD COLUMN salario_mensal DECIMAL(10,2) NOT NULL DEFAULT 0.00', // Declara ou continua um valor literal usado pela instrução em andamento.
        'limite_aprovados' => 'ALTER TABLE vagas ADD COLUMN limite_aprovados INT UNSIGNED NOT NULL DEFAULT 0', // Declara ou continua um valor literal usado pela instrução em andamento.
        'criterio_encerramento' => "ALTER TABLE vagas ADD COLUMN criterio_encerramento VARCHAR(16) NOT NULL DEFAULT 'nenhum'", // Declara ou continua um valor literal usado pela instrução em andamento.
        'data_encerramento' => 'ALTER TABLE vagas ADD COLUMN data_encerramento DATETIME NULL', // Declara ou continua um valor literal usado pela instrução em andamento.
        'encerrada_em' => 'ALTER TABLE vagas ADD COLUMN encerrada_em DATETIME NULL', // Declara ou continua um valor literal usado pela instrução em andamento.
    ]; // Finaliza expressão, lista, função ou bloco sintático.

    // Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
    $stmt = $conn->prepare('
        SELECT COLUMN_NAME
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = "vagas"
          AND COLUMN_NAME IN ("salario_mensal", "limite_aprovados", "criterio_encerramento", "data_encerramento", "encerrada_em")
    '); // Declara ou continua um valor literal usado pela instrução em andamento.
    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $existingColumns = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'COLUMN_NAME'); // Executa ou lê resultados de uma consulta ao banco.
    $stmt->close(); // Continua expressão ou bloco pertencente a função ensureJobCompensationSchema.

    foreach ($columns as $column => $alterSql) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        if (!in_array($column, $existingColumns, true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                $conn->query($alterSql); // Executa ou lê resultados de uma consulta ao banco.
            } catch (mysqli_sql_exception $exception) { // Captura exceção ou erro para tratar a falha de execução.
                if ($exception->getCode() !== 1060) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw $exception; // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    atualizarVagasEncerradas($conn); // Continua expressão ou bloco pertencente a função ensureJobCompensationSchema.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método atualizarVagasEncerradas: encapsula uma responsabilidade reutilizável do módulo no contexto de adaptar consultas ao esquema real de vagas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function atualizarVagasEncerradas(mysqli $conn): void // Declara função/método atualizarVagasEncerradas, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $conn->query("
        UPDATE vagas v
        SET encerrada_em = CURRENT_TIMESTAMP
        WHERE v.encerrada_em IS NULL
          AND (
              (
                  v.criterio_encerramento = 'limite'
                  AND v.limite_aprovados > 0
                  AND (
                      SELECT COUNT(*)
                      FROM candidatura c
                      WHERE c.id_vaga = v.id_vaga AND c.status = 'aprovado'
                  ) >= v.limite_aprovados
              )
              OR (
                  v.criterio_encerramento = 'prazo'
                  AND v.data_encerramento IS NOT NULL
                  AND v.data_encerramento <= CURRENT_TIMESTAMP
              )
              OR (
                  v.criterio_encerramento = 'qualquer'
                  AND (
                      (
                          v.limite_aprovados > 0
                          AND (
                              SELECT COUNT(*)
                              FROM candidatura c
                              WHERE c.id_vaga = v.id_vaga AND c.status = 'aprovado'
                          ) >= v.limite_aprovados
                      )
                      OR (
                          v.data_encerramento IS NOT NULL
                          AND v.data_encerramento <= CURRENT_TIMESTAMP
                      )
                  )
              )
          )
    "); // Declara ou continua um valor literal usado pela instrução em andamento.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método validarSalarioMensal: encapsula uma responsabilidade reutilizável do módulo no contexto de adaptar consultas ao esquema real de vagas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function validarSalarioMensal(string $valor): string // Declara função/método validarSalarioMensal, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $valor = trim($valor); // Atribui um valor à variável PHP $valor.
    if (str_contains($valor, ',')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!preg_match('/^(?:\d{1,8}|\d{1,3}(?:\.\d{3})+)(?:,\d{1,2})?$/D', $valor)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new InvalidArgumentException('Informe um salário mensal válido, com até duas casas decimais.'); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        $valor = str_replace(',', '.', str_replace('.', '', $valor)); // Atribui um valor à variável PHP $valor.
    } elseif (preg_match('/^\d{1,3}(?:\.\d{3})+$/D', $valor)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $valor = str_replace('.', '', $valor); // Atribui um valor à variável PHP $valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $valor) || (float) $valor > 99999999.99) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Informe um salário mensal válido, com até duas casas decimais.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return number_format((float) $valor, 2, '.', ''); // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método validarLimiteAprovados: encapsula uma responsabilidade reutilizável do módulo no contexto de adaptar consultas ao esquema real de vagas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function validarLimiteAprovados(string $valor, bool $permitirSemLimite = false): int // Declara função/método validarLimiteAprovados, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    $limite = filter_var($valor, FILTER_VALIDATE_INT); // Atribui um valor à variável PHP $limite.
    $menorLimite = $permitirSemLimite ? 0 : 1; // Atribui um valor à variável PHP $menorLimite.
    if ($limite === false || $limite < $menorLimite || $limite > 2147483647) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Informe um limite válido de vagas.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return $limite; // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

// Detalhe DevIN: Método validarConfiguracaoEncerramento: encapsula uma responsabilidade reutilizável do módulo no contexto de adaptar consultas ao esquema real de vagas. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function validarConfiguracaoEncerramento(string $criterio, string $dataEncerramento, int $limiteAprovados): ?string // Declara função/método validarConfiguracaoEncerramento, com seus parâmetros e comportamento.
{ // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (!in_array($criterio, ['limite', 'prazo', 'qualquer', 'nenhum'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Selecione uma situação válida para encerrar a vaga.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (in_array($criterio, ['limite', 'qualquer'], true) && $limiteAprovados < 1) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('Informe um limite de candidatos aprovados para usar esse critério.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (!in_array($criterio, ['prazo', 'qualquer'], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    $data = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $dataEncerramento); // Atribui um valor à variável PHP $data.
    $erros = DateTimeImmutable::getLastErrors(); // Atribui um valor à variável PHP $erros.
    if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $data === false // Atribui um valor à variável PHP $data.
        || ($erros !== false && ($erros['warning_count'] > 0 || $erros['error_count'] > 0)) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        || $data->format('Y-m-d\TH:i') !== $dataEncerramento // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    ) { // Continua expressão ou bloco pertencente a função validarConfiguracaoEncerramento.
        throw new InvalidArgumentException('Informe uma data e hora válidas para encerrar a vaga.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if ($data <= new DateTimeImmutable()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        throw new InvalidArgumentException('A data e hora de encerramento devem estar no futuro.'); // Interrompe o fluxo atual levantando exceção ou erro.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    return $data->format('Y-m-d H:i:s'); // Retorna ou produz resultado da função, conforme a expressão informada.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
