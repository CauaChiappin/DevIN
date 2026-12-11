<?php // Abre código PHP interpretado no servidor.
declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/components/jarvis-admin-widget.php
 * Finalidade: jarvis admin widget.
 * Domínio: assistência administrativa.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

// Montado pelo dashboard após autenticação ADM.
require_once __DIR__ . '/../controllers/Security/AdminStepUp.php'; // Inclui dependência PHP necessária à execução do módulo.
$jarvisStepUpEnabled = AdminStepUp::enabled(); // Atribui um valor à variável PHP $jarvisStepUpEnabled.
$toolsEnabled = (string) ($_ENV['DEVIN_JARVIS_ACTIONS_ENABLED'] // Atribui um valor à variável PHP $toolsEnabled.
    ?? $_SERVER['DEVIN_JARVIS_ACTIONS_ENABLED'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    ?? getenv('DEVIN_JARVIS_ACTIONS_ENABLED') ?: '0') === '1'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
?>
<section class="jarvis-admin" id="jarvisAdmin" data-endpoint="api/jarvis/chat.php" data-cases="api/jarvis/cases.php" data-semantic="api/jarvis/intent.php" data-conversations="api/jarvis/conversations.php" data-tasks="api/jarvis/tasks.php" data-tools="api/jarvis/admin_tools.php" data-tools-enabled="<?= $toolsEnabled ? '1' : '0' ?>" data-csrf="<?= h(csrfToken()) ?>" data-page="<?= h($pagina) ?>"> <!-- Declara seção temática. Contém dado dinâmico processado pelo PHP. -->
    <button class="jarvis-admin__launcher" type="button" aria-label="Abrir JarvisDevIN; segure e arraste para mover" title="JarvisDevIN — toque para abrir, segure para mover" aria-controls="jarvisAdminPanel" aria-expanded="false" data-jarvis-toggle><img class="jarvis-admin__jd-image" src="../img/jarvisdevin-jd.webp?v=<?= filemtime(__DIR__ . '/../../img/jarvisdevin-jd.webp') ?>" alt="" draggable="false" aria-hidden="true"></button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. A linha reúne múltiplos elementos. -->
    <section class="jarvis-admin__panel" id="jarvisAdminPanel" role="dialog" aria-modal="false" aria-label="Assistente JarvisDevIn" hidden> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
        <header class="jarvis-admin__header"> <!-- Declara cabeçalho da seção ou página. -->
            <img class="jarvis-admin__jd-image" src="../img/jarvisdevin-jd.webp?v=<?= filemtime(__DIR__ . '/../../img/jarvisdevin-jd.webp') ?>" alt="" draggable="false" aria-hidden="true"> <!-- Declara imagem na interface. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
            <div class="jarvis-admin__identity"><strong>JarvisDevIn</strong><small>Copiloto administrativo · DevIN</small></div> <!-- Declara agrupamento de elementos. A linha reúne múltiplos elementos. -->
            <button type="button" class="jarvis-admin__icon-button" aria-label="Expandir chat" aria-pressed="false" aria-controls="jarvisAdminPanel" title="Expandir chat" data-jarvis-expand>⛶</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            <button type="button" class="jarvis-admin__icon-button" aria-label="Fechar chat" data-jarvis-close>×</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
        </header> <!-- Fecha elemento header do documento. -->
        <nav class="jarvis-admin__tabs" aria-label="Seções do JARVIS"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
            <button type="button" class="is-active" aria-pressed="true" data-jarvis-tab="chat">Conversas</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            <button type="button" aria-pressed="false" data-jarvis-tab="tasks">Atividades</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            <button type="button" aria-pressed="false" data-jarvis-tab="lookup" <?= $toolsEnabled ? '' : 'disabled title="Exige instalação da migration e ativação no servidor"' ?>>Consultar</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
            <button type="button" aria-pressed="false" data-jarvis-tab="outbox" <?= $toolsEnabled ? '' : 'disabled title="Exige instalação da migration e ativação no servidor"' ?>>Mensagens</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
            <button type="button" aria-pressed="false" data-jarvis-tab="audit" <?= $toolsEnabled ? '' : 'disabled title="Exige instalação da migration e ativação no servidor"' ?>>Histórico</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. Contém dado dinâmico processado pelo PHP. -->
            <button type="button" aria-pressed="false" data-jarvis-tab="overview" <?= $toolsEnabled ? '' : 'disabled title="Ferramentas administrativas desligadas"' ?>>Painel ADM</button> <!-- Detalhe DevIN: Elemento da interface administrativa do assistente. -->
        </nav> <!-- Fecha elemento nav do documento. -->
        <?php if ($jarvisStepUpEnabled): ?>
        <p class="jarvis-admin__stepup-link"><a href="admin_security_ai.php">Desbloquear IA com Token 1 e Token 2</a></p> <!-- Declara parágrafo. A linha reúne múltiplos elementos. -->
        <?php endif; ?>
        <section class="jarvis-admin__pane jarvis-admin__pane--chat" data-jarvis-pane="chat" aria-label="Conversas"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <div class="jarvis-admin__conversation-bar"> <!-- Declara agrupamento de elementos. -->
                <select aria-label="Escolher conversa" data-jarvis-conversation><option value="">Nova conversa</option></select> <!-- Declara seleção de opções. Inclui atributos de acessibilidade. A linha reúne múltiplos elementos. -->
                <button type="button" title="Nova conversa" aria-label="Nova conversa" data-jarvis-new>＋</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
                <button type="button" title="Excluir conversa atual" aria-label="Excluir conversa atual" data-jarvis-delete>⌫</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            </div> <!-- Fecha elemento div do documento. -->
            <label class="jarvis-admin__search-wrap"><span class="jarvis-admin__sr-only">Pesquisar conversas</span><input type="search" maxlength="80" placeholder="Buscar palavras no histórico…" data-jarvis-search></label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
            <p class="jarvis-admin__status" role="status" aria-live="polite" data-jarvis-search-status></p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
            <div class="jarvis-admin__messages" role="log" aria-live="polite" aria-label="Mensagens do JARVIS" data-jarvis-messages> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                <p class="jarvis-admin__welcome" data-jarvis-welcome>Olá! Suas conversas ficam salvas para continuar no computador ou celular. O JARVIS ainda não executa alterações administrativas.</p> <!-- Declara parágrafo. -->
            </div> <!-- Fecha elemento div do documento. -->
            <div class="jarvis-admin__quick-actions"><button type="button" data-jarvis-summary>Resumo do DevIN</button></div> <!-- Declara agrupamento de elementos. A linha reúne múltiplos elementos. -->
            <label class="jarvis-admin__context-option" title="Somente com sua autorização, mensagens anteriores desta conversa serão enviadas ao modelo externo."><input type="checkbox" data-jarvis-use-history><span>Usar mensagens anteriores como contexto da IA</span></label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
            <p class="jarvis-admin__status" role="status" aria-live="polite" data-jarvis-status></p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
            <form class="jarvis-admin__composer" data-jarvis-form> <!-- Declara formulário de entrada de dados. -->
                <label class="jarvis-admin__sr-only" for="jarvisAdminInput">Mensagem para o JarvisDevIn</label> <!-- Declara rótulo associado a um campo. -->
                <textarea id="jarvisAdminInput" rows="1" maxlength="3000" placeholder="Pergunte ao JarvisDevIn..." data-jarvis-input></textarea> <!-- Declara campo de texto multilinha. -->
                <button type="submit" aria-label="Enviar mensagem" data-jarvis-send>➤</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
            </form> <!-- Fecha elemento form do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
        <section class="jarvis-admin__pane jarvis-admin__pane--tasks" data-jarvis-pane="tasks" aria-label="Central de atividades" hidden> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <p class="jarvis-admin__tasks-info">Organize atividades e decisões. Marcar uma tarefa como concluída <strong>não executa alterações</strong> no DevIN.</p> <!-- Declara parágrafo. A linha reúne múltiplos elementos. -->
            <div class="jarvis-admin__examples" aria-label="Exemplos de atividades"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                <span>Experimente criar uma atividade:</span> <!-- Declara trecho em linha. -->
                <button type="button" data-jarvis-task-example="reports">Analisar denúncias</button> <!-- Declara botão de ação. -->
                <button type="button" data-jarvis-task-example="jobs">Revisar vagas</button> <!-- Declara botão de ação. -->
                <button type="button" data-jarvis-task-example="metrics">Preparar relatório</button> <!-- Declara botão de ação. -->
            </div> <!-- Fecha elemento div do documento. -->
            <form class="jarvis-admin__task-form" data-jarvis-task-form> <!-- Declara formulário de entrada de dados. -->
                <label>Nova atividade<input type="text" maxlength="150" required placeholder="Ex.: Analisar denúncias pendentes" data-jarvis-task-title></label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
                <label>Descrição (opcional)<textarea rows="2" maxlength="1200" placeholder="O que precisa ser verificado?" data-jarvis-task-description></textarea></label> <!-- Declara rótulo associado a um campo. A linha reúne múltiplos elementos. -->
                <button type="submit" data-jarvis-task-add>Adicionar à fila</button> <!-- Declara botão de ação. -->
            </form> <!-- Fecha elemento form do documento. -->
            <p class="jarvis-admin__status" role="status" aria-live="polite" data-jarvis-task-status></p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
            <div class="jarvis-admin__tasks-list" data-jarvis-tasks-list></div> <!-- Declara agrupamento de elementos. -->
        </section> <!-- Fecha elemento section do documento. -->
        <section class="jarvis-admin__pane jarvis-admin__pane--tools" data-jarvis-pane="lookup" aria-label="Consultas controladas" hidden> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <p class="jarvis-admin__tasks-info">Consultas administrativas, análise com IA e exclusão supervisionada de vagas, candidatos ou empresas quando autorizada no servidor. Toda exclusão exige confirmação humana.</p> <!-- Declara parágrafo. -->
            <form class="jarvis-admin__tool-form" data-jarvis-lookup-form> <!-- Declara formulário de entrada de dados. -->
                <label>Pesquisar em <!-- Declara rótulo associado a um campo. -->
                    <select data-jarvis-record-kind> <!-- Declara seleção de opções. -->
                        <option value="vaga">Vagas</option> <!-- Declara opção selecionável. -->
                        <option value="pessoa">Candidatos</option> <!-- Declara opção selecionável. -->
                        <option value="empresa">Empresas</option> <!-- Declara opção selecionável. -->
                        <option value="reports_vagas">Denúncias de vagas</option> <!-- Declara opção selecionável. -->
                        <option value="reports_perfis">Denúncias de perfis</option> <!-- Declara opção selecionável. -->
                    </select> <!-- Fecha elemento select do documento. -->
                </label> <!-- Fecha elemento label do documento. -->
                <label>Nome, título ou ID <!-- Declara rótulo associado a um campo. -->
                    <input type="search" maxlength="100" placeholder="Pesquisar registros" data-jarvis-record-query> <!-- Declara campo de entrada. -->
                </label> <!-- Fecha elemento label do documento. -->
                <button type="submit">Consultar registros</button> <!-- Declara botão de ação. -->
            </form> <!-- Fecha elemento form do documento. -->
            <p class="jarvis-admin__status" role="status" data-jarvis-lookup-status></p> <!-- Declara parágrafo. -->
            <div class="jarvis-admin__tool-results" data-jarvis-record-results></div> <!-- Declara agrupamento de elementos. -->
            <label class="jarvis-admin__tool-question">Pergunta para análise (opcional) <!-- Declara rótulo associado a um campo. -->
                <textarea rows="2" maxlength="450" placeholder="O que a IA deve verificar?" data-jarvis-record-question></textarea> <!-- Declara campo de texto multilinha. -->
            </label> <!-- Fecha elemento label do documento. -->
            <div class="jarvis-admin__analysis" role="status" data-jarvis-analysis></div> <!-- Declara agrupamento de elementos. -->
        </section> <!-- Fecha elemento section do documento. -->
        <section class="jarvis-admin__pane jarvis-admin__pane--tools" data-jarvis-pane="outbox" aria-label="Mensagens oficiais" hidden> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <p class="jarvis-admin__tasks-info">O JARVIS prepara mensagens individuais em nome de Support DevIN. Nenhum envio acontece sem revisão e aprovação explícita do ADM. Limite: 15 por ADM/dia e 2 por destinatário/dia.</p> <!-- Declara parágrafo. -->
            <form class="jarvis-admin__tool-form" data-jarvis-compose-form> <!-- Declara formulário de entrada de dados. -->
                <label>Destinatário <!-- Declara rótulo associado a um campo. -->
                    <select data-jarvis-recipient-type> <!-- Declara seleção de opções. -->
                        <option value="pessoa">Candidato</option> <!-- Declara opção selecionável. -->
                        <option value="empresa">Empresa</option> <!-- Declara opção selecionável. -->
                    </select> <!-- Fecha elemento select do documento. -->
                </label> <!-- Fecha elemento label do documento. -->
                <label>ID do destinatário <!-- Declara rótulo associado a um campo. -->
                    <input type="number" min="1" step="1" required data-jarvis-recipient-id placeholder="ID do perfil"> <!-- Declara campo de entrada. -->
                </label> <!-- Fecha elemento label do documento. -->
                <label>Orientação para o JARVIS <!-- Declara rótulo associado a um campo. -->
                    <textarea rows="2" maxlength="450" placeholder="Escreva uma mensagem educada sobre..." data-jarvis-brief></textarea> <!-- Declara campo de texto multilinha. -->
                </label> <!-- Fecha elemento label do documento. -->
                <button type="submit">Gerar rascunho com IA</button> <!-- Declara botão de ação. -->
            </form> <!-- Fecha elemento form do documento. -->
            <p class="jarvis-admin__status" role="status" data-jarvis-outbox-status></p> <!-- Declara parágrafo. -->
            <div class="jarvis-admin__tool-results" data-jarvis-outbox-list></div> <!-- Declara agrupamento de elementos. -->
        </section> <!-- Fecha elemento section do documento. -->
        <section class="jarvis-admin__pane jarvis-admin__pane--tools" data-jarvis-pane="audit" aria-label="Histórico de ações" hidden> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <p class="jarvis-admin__tasks-info">Histórico de operações do JARVIS; exclusões supervisionadas possuem auditoria própria no banco. Nenhuma exclusão é decidida automaticamente pela IA.</p> <!-- Declara parágrafo. -->
            <button type="button" class="jarvis-admin__tool-refresh" data-jarvis-audit-refresh>Atualizar histórico</button> <!-- Declara botão de ação. -->
            <p class="jarvis-admin__status" role="status" data-jarvis-audit-status></p> <!-- Declara parágrafo. -->
            <div class="jarvis-admin__tool-results" data-jarvis-audit-list></div> <!-- Declara agrupamento de elementos. -->
        </section> <!-- Fecha elemento section do documento. -->
        <section class="jarvis-admin__pane jarvis-admin__pane--tools" data-jarvis-pane="overview" aria-label="Visão geral administrativa" hidden> <!-- Detalhe DevIN: Elemento da interface administrativa do assistente. -->
            <p class="jarvis-admin__tasks-info">Indicadores da página inicial dos administradores, consultados diretamente no banco do DevIN.</p> <!-- Detalhe DevIN: Elemento da interface administrativa do assistente. -->
            <button type="button" class="jarvis-admin__tool-refresh" data-jarvis-overview-refresh>Atualizar indicadores</button> <!-- Detalhe DevIN: Elemento da interface administrativa do assistente. -->
            <p class="jarvis-admin__status" role="status" data-jarvis-overview-status></p> <!-- Detalhe DevIN: Elemento da interface administrativa do assistente. -->
            <div class="jarvis-admin__tool-results" data-jarvis-overview-list></div> <!-- Detalhe DevIN: Elemento da interface administrativa do assistente. -->
        </section> <!-- Detalhe DevIN: Elemento da interface administrativa do assistente. -->
        <p class="jarvis-admin__disclaimer">IA experimental. Não envie senhas, tokens ou dados pessoais desnecessários. Mensagens oficiais exigem aprovação humana.</p> <!-- Declara parágrafo. -->
    </section> <!-- Fecha elemento section do documento. -->
</section> <!-- Fecha elemento section do documento. -->
