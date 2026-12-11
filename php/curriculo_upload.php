<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/curriculo_upload.php
 * Finalidade: curriculo upload.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


require_once __DIR__ . '/middlewares/auth.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/security.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/config/database.php'; // Inclui dependência PHP necessária à execução do módulo.
require_once __DIR__ . '/controllers/ResumeDocument.php'; // Inclui dependência PHP necessária à execução do módulo.

$usuario = requireWebAuth('pessoa'); // Atribui um valor à variável PHP $usuario.
$idPessoa = (int) $usuario['id']; // Atribui um valor à variável PHP $idPessoa.
$erro = ''; // Atribui um valor à variável PHP $erro.
$sucesso = (string) ($_SESSION['resume_upload_success'] ?? ''); // Atribui um valor à variável PHP $sucesso.
unset($_SESSION['resume_upload_success']); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    requireValidCsrf(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    $action = requestString($_POST, 'action'); // Atribui um valor à variável PHP $action.

    if ($action === 'review_choice') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (requestString($_POST, 'choice') === 'yes') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (($_POST['consent'] ?? '') !== 'yes') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                $erro = 'Confirme o envio do documento ao Google Gemini para solicitar a revisão.'; // Atribui um valor à variável PHP $erro.
            } else { // Define ramo alternativo para condição anterior.
                $_SESSION['resume_abnt_consent'] = true; // Atribui propriedade, resultado ou associação de chave e valor.
                header('Location: curriculo_abnt.php'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
                exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } else { // Define ramo alternativo para condição anterior.
            header('Location: pessoa.php?pagina=curriculo'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } elseif ($action === 'upload') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        $newRelativePath = null; // Atribui um valor à variável PHP $newRelativePath.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            $file = $_FILES['curriculo'] ?? null; // Atribui um valor à variável PHP $file.
            if (!is_array($file) || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Selecione um arquivo válido para continuar.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ((int) ($file['size'] ?? 0) < 1 || (int) $file['size'] > 10 * 1024 * 1024) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('O arquivo deve ter no máximo 10 MB.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $originalName = basename((string) ($file['name'] ?? '')); // Atribui um valor à variável PHP $originalName.
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION)); // Atribui um valor à variável PHP $extension.
            $allowedTypes = [ // Atribui um valor à variável PHP $allowedTypes.
                'pdf' => ['application/pdf'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'doc' => ['application/msword', 'application/x-ole-storage', 'application/CDFV2'], // Declara ou continua um valor literal usado pela instrução em andamento.
                'docx' => [ // Declara ou continua um valor literal usado pela instrução em andamento.
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'application/zip', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'application/x-zip', // Declara ou continua um valor literal usado pela instrução em andamento.
                ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            ]; // Finaliza expressão, lista, função ou bloco sintático.
            if (!isset($allowedTypes[$extension])) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('Envie um arquivo PDF, DOC ou DOCX.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            $fileInfo = new finfo(FILEINFO_MIME_TYPE); // Atribui um valor à variável PHP $fileInfo.
            $mimeType = $fileInfo->file((string) $file['tmp_name']); // Atribui um valor à variável PHP $mimeType.
            if (!is_string($mimeType) || !in_array($mimeType, $allowedTypes[$extension], true)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new InvalidArgumentException('O conteúdo do arquivo não corresponde ao formato informado.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $originalName = preg_replace('/[\x00-\x1F\x7F]/u', '', $originalName) ?? ''; // Atribui um valor à variável PHP $originalName.
            $originalName = mb_substr($originalName, 0, 255, 'UTF-8'); // Atribui um valor à variável PHP $originalName.
            $token = bin2hex(random_bytes(16)); // Atribui um valor à variável PHP $token.
            $newRelativePath = 'storage/resumes/' . $token . '.' . $extension; // Atribui um valor à variável PHP $newRelativePath.
            $destination = ResumeDocument::storageDirectory() . DIRECTORY_SEPARATOR . $token . '.' . $extension; // Atribui um valor à variável PHP $destination.
            if (!move_uploaded_file((string) $file['tmp_name'], $destination)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new RuntimeException('Não foi possível guardar o arquivo enviado.'); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            $connection = getDatabaseConnection(); // Atribui um valor à variável PHP $connection.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                $oldPath = ResumeDocument::replaceUpload($connection, $idPessoa, $originalName, $newRelativePath, $mimeType); // Atribui um valor à variável PHP $oldPath.
            } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                $connection->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            ResumeDocument::removeFile($oldPath); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $_SESSION['resume_upload_success'] = 'Currículo enviado com segurança.'; // Atribui propriedade, resultado ou associação de chave e valor.
            header('Location: curriculo_upload.php?etapa=abnt'); // Ajusta cabeçalho, sessão ou resposta HTTP do servidor.
            exit; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
            ResumeDocument::removeFile($newRelativePath); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            error_log('Erro ao enviar currículo: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            $erro = $exception instanceof InvalidArgumentException // Atribui um valor à variável PHP $erro.
                ? $exception->getMessage() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível enviar o currículo. Tente novamente.'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

$documento = []; // Atribui um valor à variável PHP $documento.
try { // Inicia bloco de operação com tratamento de possíveis falhas.
    $connection = getDatabaseConnection(); // Atribui um valor à variável PHP $connection.
    try { // Inicia bloco de operação com tratamento de possíveis falhas.
        $documento = ResumeDocument::find($connection, $idPessoa); // Atribui um valor à variável PHP $documento.
    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
        $connection->close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} catch (Throwable $exception) { // Captura exceção ou erro para tratar a falha de execução.
    error_log('Erro ao carregar documento do currículo: ' . $exception->getMessage()); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
$mostrarEtapaAbnt = requestString($_GET, 'etapa') === 'abnt' && !empty($documento['arquivo_caminho']); // Atribui um valor à variável PHP $mostrarEtapaAbnt.

?>
<!DOCTYPE html> <!-- Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
<html lang="pt-BR"> <!-- Declara elemento raiz do documento HTML. -->

<head> <!-- Declara metadados e dependências do documento. -->
    <meta charset="UTF-8"> <!-- Declara metadado de navegação. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Declara metadado de navegação. -->
    <title>DevIN | <?= $mostrarEtapaAbnt ? 'Revisão ABNT' : 'Enviar currículo' ?></title> <!-- Declara elemento de marcação. Contém dado dinâmico processado pelo PHP. -->
    <link rel="icon" type="image/svg+xml" href="../img/favicon.svg"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/cadastrostyle.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/site-navigation.css"> <!-- Declara dependência ou relação com arquivo externo. -->
    <link rel="stylesheet" href="../css/curriculo.css?v=<?= filemtime(__DIR__ . '/../css/curriculo.css') ?>"> <!-- Declara dependência ou relação com arquivo externo. Contém dado dinâmico processado pelo PHP. -->
</head> <!-- Fecha elemento head do documento. -->

<body class="curriculo-page resume-onboarding-page"> <!-- Declara corpo visível da página. -->
    <main class="resume-onboarding"> <!-- Declara conteúdo principal da página. -->
        <header class="cadastro-header"> <!-- Declara cabeçalho da seção ou página. -->
            <div class="brand-logo"><a href="index.php">Dev<span>IN</span></a></div> <!-- Declara agrupamento de elementos. A linha reúne múltiplos elementos. -->
            <a class="header-action" href="logout.php">Sair</a> <!-- Declara link de navegação. -->
        </header> <!-- Fecha elemento header do documento. -->

        <section class="resume-onboarding__panel" aria-labelledby="upload-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <?php if ($erro !== ''): ?><p class="resume-upload-message" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <?php if ($sucesso !== ''): ?><p class="resume-upload-message resume-upload-message--success" role="status"><?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>

            <?php if ($mostrarEtapaAbnt): ?>
                <p class="resume-onboarding__eyebrow">ARQUIVO RECEBIDO</p> <!-- Declara parágrafo. -->
                <h1 id="upload-title">Quer uma revisão de apresentação?</h1> <!-- Declara título principal. -->
                <p>Podemos analisar a organização do documento com referências gerais da ABNT. Currículos não têm um formato obrigatório definido por essa norma; a análise é orientativa, não um certificado de conformidade.</p> <!-- Declara parágrafo. -->
                <form method="post" class="resume-onboarding__actions"> <!-- Declara formulário de entrada de dados. -->
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    <input type="hidden" name="action" value="review_choice"> <!-- Declara campo de entrada. -->
                    <input type="hidden" name="choice" value="yes"> <!-- Declara campo de entrada. -->
                    <label class="resume-onboarding__consent"> <!-- Declara rótulo associado a um campo. -->
                        <input type="checkbox" name="consent" value="yes" required> <!-- Declara campo de entrada. -->
                        <span>Autorizo o envio do documento ao Google Gemini para gerar a revisão. O arquivo pode conter dados pessoais.</span> <!-- Declara trecho em linha. -->
                    </label> <!-- Fecha elemento label do documento. -->
                    <button class="resume-onboarding__button resume-onboarding__button--primary" type="submit">Sim, revisar</button> <!-- Declara botão de ação. -->
                </form> <!-- Fecha elemento form do documento. -->
                <form method="post" class="resume-onboarding__actions"> <!-- Declara formulário de entrada de dados. -->
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    <input type="hidden" name="action" value="review_choice"> <!-- Declara campo de entrada. -->
                    <input type="hidden" name="choice" value="no"> <!-- Declara campo de entrada. -->
                    <button class="resume-onboarding__button" type="submit">Não, ir para meu currículo</button> <!-- Declara botão de ação. -->
                </form> <!-- Fecha elemento form do documento. -->
            <?php else: ?>
                <p class="resume-onboarding__eyebrow">MEU CURRÍCULO</p> <!-- Declara parágrafo. -->
                <h1 id="upload-title"><?= !empty($documento['arquivo_nome']) ? 'Substituir currículo' : 'Enviar currículo pronto' ?></h1> <!-- Declara título principal. Contém dado dinâmico processado pelo PHP. -->
                <p>Aceitamos PDF, Word DOC ou DOCX de até 10 MB. O arquivo fica privado e só pode ser acessado pela sua conta.</p> <!-- Declara parágrafo. -->
                <?php if (!empty($documento['arquivo_nome'])): ?>
                    <p class="resume-upload-current">Arquivo atual: <strong><?= htmlspecialchars((string) $documento['arquivo_nome'], ENT_QUOTES, 'UTF-8') ?></strong></p> <!-- Declara parágrafo. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data" class="resume-upload-form" data-upload-form> <!-- Declara formulário de entrada de dados. -->
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"> <!-- Declara campo de entrada. Contém dado dinâmico processado pelo PHP. -->
                    <input type="hidden" name="action" value="upload"> <!-- Declara campo de entrada. -->
                    <label class="resume-dropzone" for="resume-file" data-dropzone> <!-- Declara rótulo associado a um campo. -->
                        <span class="resume-dropzone__icon" aria-hidden="true"> <!-- Declara trecho em linha. Inclui atributos de acessibilidade. -->
                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4"/><path d="m7 9 5-5 5 5"/><path d="M5 20h14"/></svg> <!-- Declara gráfico vetorial. A linha reúne múltiplos elementos. -->
                        </span> <!-- Fecha elemento span do documento. -->
                        <strong data-dropzone-title>Arraste seu currículo aqui</strong> <!-- Declara elemento de marcação. -->
                        <small data-dropzone-hint>ou clique para escolher um arquivo · PDF, DOC ou DOCX · até 10 MB</small> <!-- Declara elemento de marcação. -->
                        <input id="resume-file" name="curriculo" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required> <!-- Declara campo de entrada. -->
                    </label> <!-- Fecha elemento label do documento. -->
                    <button class="resume-onboarding__button resume-onboarding__button--primary" type="submit">Enviar currículo</button> <!-- Declara botão de ação. -->
                </form> <!-- Fecha elemento form do documento. -->
                <ul class="resume-upload-tips"> <!-- Declara lista sem numeração. -->
                    <li>Arquivo privado, acessível apenas pela sua conta.</li> <!-- Declara item da lista. -->
                    <li>Você poderá substituir o arquivo quando quiser.</li> <!-- Declara item da lista. -->
                </ul> <!-- Fecha elemento ul do documento. -->
                <a class="resume-onboarding__back" href="pessoa.php?pagina=curriculo">← Voltar para meu currículo</a> <!-- Declara link de navegação. -->
            <?php endif; ?>
        </section> <!-- Fecha elemento section do documento. -->
    </main> <!-- Fecha elemento main do documento. -->
    <script>
        (function () { // Define função anônima usada como operação ou callback.
            var form = document.querySelector('[data-upload-form]'); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (!form) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            var zone = form.querySelector('[data-dropzone]'); // Declara variável JavaScript zone para reutilizar valor ou resultado.
            var input = form.querySelector('input[type="file"]'); // Declara variável JavaScript input para reutilizar valor ou resultado.
            var title = form.querySelector('[data-dropzone-title]'); // Declara variável JavaScript title para reutilizar valor ou resultado.
            var hint = form.querySelector('[data-dropzone-hint]'); // Declara variável JavaScript hint para reutilizar valor ou resultado.
            var defaults = [title.textContent, hint.textContent]; // Declara variável JavaScript defaults para reutilizar valor ou resultado.
            function update() { // Declara função/método update, com seus parâmetros e comportamento.
                var file = input.files && input.files[0]; // Declara variável JavaScript file para reutilizar valor ou resultado.
                zone.classList.toggle('has-file', !!file); // Continua expressão ou bloco pertencente a função update.
                title.textContent = file ? file.name : defaults[0]; // Atribui propriedade, resultado ou associação de chave e valor.
                hint.textContent = file ? (file.size / 1048576).toFixed(2) + ' MB · clique para trocar' : defaults[1]; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            input.addEventListener('change', update); // Registra callback para responder a uma interação ou evento do navegador.
            ['dragenter', 'dragover'].forEach(function (name) { // Define função anônima usada como operação ou callback.
                zone.addEventListener(name, function (event) { event.preventDefault(); zone.classList.add('is-dragging'); }); // Define função anônima usada como operação ou callback.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            ['dragleave', 'drop'].forEach(function (name) { // Define função anônima usada como operação ou callback.
                zone.addEventListener(name, function () { zone.classList.remove('is-dragging'); }); // Define função anônima usada como operação ou callback.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            zone.addEventListener('drop', function (event) { // Define função anônima usada como operação ou callback.
                event.preventDefault(); // Continua expressão ou bloco pertencente a função anônima.
                if (event.dataTransfer && event.dataTransfer.files.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    input.files = event.dataTransfer.files; // Atribui propriedade, resultado ou associação de chave e valor.
                    update(); // Continua expressão ou bloco pertencente a função anônima.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        })(); // Continua expressão ou bloco pertencente a função anônima.
    </script>
    <script src="../js/lenis-global.js?v=<?= filemtime(__DIR__ . '/../js/lenis-global.js') ?>"></script> <!-- Declara script ou dependência JavaScript. Contém dado dinâmico processado pelo PHP. -->
</body> <!-- Fecha elemento body do documento. -->
</html> <!-- Fecha elemento html do documento. -->