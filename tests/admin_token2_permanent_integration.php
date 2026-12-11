<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — tests/admin_token2_permanent_integration.php
 * Finalidade: admin token2 permanent integration.
 * Domínio: testes e prevenção de regressões.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


if (getenv('LGPD_TEST_DB') !== 'devin_lgpd_test') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    throw new RuntimeException('Somente banco descartável.'); // Interrompe o fluxo atual levantando exceção ou erro.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$_ENV['APP_ENV'] = 'development'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_JWT_SECRET'] = 'test-only-secret-do-not-use'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DB_HOST'] = getenv('LGPD_TEST_HOST') ?: '127.0.0.1'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DB_PORT'] = '3306'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DB_NAME'] = 'devin_lgpd_test'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DB_USER'] = getenv('LGPD_TEST_USER') ?: 'root'; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DB_PASS'] = getenv('LGPD_TEST_PASSWORD') ?: ''; // Atribui propriedade, resultado ou associação de chave e valor.
$_ENV['DEVIN_ADMIN_STEPUP_ENABLED'] = '1'; // Atribui propriedade, resultado ou associação de chave e valor.
$_SERVER['REMOTE_ADDR'] = '192.0.2.89'; // Atribui propriedade, resultado ou associação de chave e valor.
require_once dirname(__DIR__) . '/php/controllers/Security/AdminStepUp.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once dirname(__DIR__) . '/php/controllers/Security/AdminToken2Enrollment.php'; // Inclui dependência PHP necessária à execução do módulo.

// Detalhe DevIN: Método assertPermanent: encapsula uma responsabilidade reutilizável do módulo no contexto de admin token2 permanent integration. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
function assertPermanent(bool $condition, string $reason): void { // Declara função/método assertPermanent, com seus parâmetros e comportamento.
    if (!$condition) throw new RuntimeException('Token 2 permanente: ' . $reason); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
$db->query('ALTER TABLE administrador ADD COLUMN senha_hash VARCHAR(255) NULL'); // Executa ou lê resultados de uma consulta ao banco.
$login = 'senha-de-login@' . bin2hex(random_bytes(7)); // Atribui um valor à variável PHP $login.
$loginHash = password_hash($login, PASSWORD_DEFAULT); // Executa operação criptográfica de senha ou comparação protegida.
// Detalhe DevIN: Prepara SQL para receber valores vinculados; evita interpolar dados do usuário na consulta.
$stmt = $db->prepare('INSERT INTO administrador (id_administrador,senha_hash) VALUES (?,?)'); // Prepara, parametriza ou executa operação SQL por interface do banco.
foreach ([401,402,403,404] as $id) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
    $stmt->bind_param('is', $id, $loginHash); // Prepara, parametriza ou executa operação SQL por interface do banco.
    $stmt->execute(); // Prepara, parametriza ou executa operação SQL por interface do banco.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$stmt->close(); // Continua expressão ou bloco pertencente a função assertPermanent.
$db->close(); // Continua expressão ou bloco pertencente a função assertPermanent.

startSecureSession(); // Continua expressão ou bloco pertencente a função assertPermanent.
$_SESSION['logado'] = true; // Atribui propriedade, resultado ou associação de chave e valor.
$_SESSION['usuario_tipo'] = 'adm'; // Atribui propriedade, resultado ou associação de chave e valor.
$_SESSION['usuario_id'] = 401; // Atribui propriedade, resultado ou associação de chave e valor.
$_SESSION['auth_time'] = time(); // Atribui propriedade, resultado ou associação de chave e valor.
$_SESSION['last_activity'] = time(); // Atribui propriedade, resultado ou associação de chave e valor.

// O formulário deve ser inacessível a não-ADMs ou a contas ADM ausentes no banco.
assertPermanent(AdminToken2Enrollment::requireVerifiedAdminAccount() === 401, 'conta ADM real confirmada no banco'); // Continua expressão ou bloco pertencente a função assertPermanent.
$_SESSION['usuario_tipo'] = 'pessoa'; // Atribui propriedade, resultado ou associação de chave e valor.
$deniedType = false; // Atribui um valor à variável PHP $deniedType.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    AdminToken2Enrollment::requireVerifiedAdminAccount(); // Continua expressão ou bloco pertencente a função assertPermanent.
} catch (DomainException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    $deniedType = true; // Atribui um valor à variável PHP $deniedType.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertPermanent($deniedType, 'tipo pessoa não pode cadastrar Token 2'); // Continua expressão ou bloco pertencente a função assertPermanent.
$_SESSION['usuario_tipo'] = 'adm'; // Atribui propriedade, resultado ou associação de chave e valor.
$_SESSION['usuario_id'] = 999; // Atribui propriedade, resultado ou associação de chave e valor.
$deniedMissing = false; // Atribui um valor à variável PHP $deniedMissing.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    AdminToken2Enrollment::requireVerifiedAdminAccount(); // Continua expressão ou bloco pertencente a função assertPermanent.
} catch (DomainException $exception) { // Captura exceção ou erro para tratar a falha de execução.
    $deniedMissing = true; // Atribui um valor à variável PHP $deniedMissing.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
assertPermanent($deniedMissing, 'ID ADM inexistente não pode abrir formulário'); // Continua expressão ou bloco pertencente a função assertPermanent.
$_SESSION['usuario_id'] = 401; // Atribui propriedade, resultado ou associação de chave e valor.

assertPermanent(!AdminToken2Enrollment::configured(), 'ADM inicialmente sem chave'); // Continua expressão ou bloco pertencente a função assertPermanent.
$chosen = str_repeat('uma-chave-sem-limite-de-caracteres-ç!@', 70); // Atribui um valor à variável PHP $chosen.
assertPermanent(strlen($chosen) > 72, 'a senha de teste excede 72 bytes'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(AdminToken2Enrollment::save($login, null, $chosen, $chosen), 'primeiro cadastro sem convite temporário'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(AdminToken2Enrollment::configured(), 'primeiro cadastro persistido'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(AdminStepUp::verifySite($chosen), 'Token 2 longo aceito nas ações'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(AdminStepUp::verifyAiFirst($login), 'IA ainda pede Token 1'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(AdminStepUp::verifyAiSecond($chosen), 'IA aceita Token 2 novo'); // Continua expressão ou bloco pertencente a função assertPermanent.

$db = getDatabaseConnection(); // Atribui um valor à variável PHP $db.
$stored = $db->query('SELECT token2_hash, token2_configured_at FROM administrador WHERE id_administrador = 401')->fetch_assoc(); // Executa ou lê resultados de uma consulta ao banco.
assertPermanent($stored['token2_hash'] !== $chosen, 'apenas hash salvo'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent($stored['token2_configured_at'] !== null, 'nenhum prazo de expiração da senha'); // Continua expressão ou bloco pertencente a função assertPermanent.
$db->close(); // Continua expressão ou bloco pertencente a função assertPermanent.

assertPermanent(!AdminToken2Enrollment::save($login, 'incorreto', 'novo-segredo-proprio-123456789', 'novo-segredo-proprio-123456789'), 'troca recusa Token 2 anterior errado'); // Continua expressão ou bloco pertencente a função assertPermanent.
$changed = 'novo-segredo-proprio-123456789'; // Atribui um valor à variável PHP $changed.
assertPermanent(AdminToken2Enrollment::save($login, $chosen, $changed, $changed), 'próprio ADM troca quando quiser'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(!AdminStepUp::allowed('site') && !AdminStepUp::allowed('ai'), 'troca revoga ambos os grants'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(!AdminStepUp::verifySite($chosen), 'Token 2 antigo revogado'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(AdminStepUp::verifySite($changed), 'Token 2 novo válido'); // Continua expressão ou bloco pertencente a função assertPermanent.
$_SESSION['usuario_id'] = 402; // Atribui propriedade, resultado ou associação de chave e valor.
assertPermanent(!AdminToken2Enrollment::configured(), 'conta diferente permanece sem senha'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(!AdminToken2Enrollment::save('senha-inválida', null, 'individual-402-seguro-123456', 'individual-402-seguro-123456'), 'cadastro exige Token 1'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(!AdminToken2Enrollment::save($login, null, $changed, $changed), 'outro ADM não pode escolher chave igual'); // Continua expressão ou bloco pertencente a função assertPermanent.
assertPermanent(AdminToken2Enrollment::save($login, null, 'individual-402-seguro-123456', 'individual-402-seguro-123456'), 'outro ADM cadastra própria senha'); // Continua expressão ou bloco pertencente a função assertPermanent.
$_SESSION['usuario_id'] = 401; // Atribui propriedade, resultado ou associação de chave e valor.
assertPermanent(AdminStepUp::verifySite($changed), 'credencial persistiu entre utilizações'); // Continua expressão ou bloco pertencente a função assertPermanent.
session_destroy(); // Continua expressão ou bloco pertencente a função assertPermanent.
echo "ADM Token 2 permanente: OK\n"; // Produz saída ou conteúdo da resposta do programa.
