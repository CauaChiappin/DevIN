<?php // Abre código PHP interpretado no servidor.
/**
 * Componente interno da central de atendimento para ADMs.
 * A API confere novamente a sessão; ocultar um botão nunca concede permissão.
 * Nomes, e-mails e descrições são exibidos como texto, sem HTML dinâmico.
 */
?>
<section class="support-admin-view" translate="no" data-support-root data-role="admin"
         data-endpoint="support_api.php" data-csrf="<?= h(csrfToken()) ?>">
    <header class="support-admin-head"> <!-- Declara cabeçalho da seção ou página. -->
        <span class="support-eyebrow">CENTRAL DE ATENDIMENTO · DEVIN</span> <!-- Declara trecho em linha. -->
        <h1>Suporte aos usuários</h1> <!-- Declara título principal. -->
        <p>Chamados recebidos de candidatos e empresas, com acompanhamento, anexos e resposta individual.</p> <!-- Declara parágrafo. -->
        <div class="support-status-row"> <!-- Declara agrupamento de elementos. -->
            <span data-support-stat-open>Carregando chamados...</span> <!-- Declara trecho em linha. -->
            <button type="button" data-support-refresh class="support-secondary">Atualizar</button> <!-- Declara botão de ação. -->
        </div> <!-- Fecha elemento div do documento. -->
    </header> <!-- Fecha elemento header do documento. -->
    <!-- Em celular, alterna entre caixa de entrada e atendimento sem rolagem horizontal. -->
    <div class="support-mobile-tabs" data-support-mobile-tabs role="group" aria-label="Áreas do atendimento"> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
        <button type="button" class="support-mobile-tab" data-support-mobile-target="inbox" aria-pressed="true">Caixa de entrada</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
        <button type="button" class="support-mobile-tab" data-support-mobile-target="detail" aria-pressed="false">Atendimento</button> <!-- Declara botão de ação. Inclui atributos de acessibilidade. -->
    </div> <!-- Fecha elemento div do documento. -->
    <p class="support-mobile-message" data-support-mobile-message role="status" aria-live="polite"></p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
    <div class="support-admin-grid support-mobile-panels" data-mobile-view="inbox"> <!-- Declara agrupamento de elementos. -->
        <section class="support-panel support-inbox-pane" aria-labelledby="support-inbox-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <h2 id="support-inbox-title">Caixa de entrada</h2> <!-- Declara subtítulo de segundo nível. -->
            <label for="support-admin-search">Encontrar chamado</label> <!-- Declara rótulo associado a um campo. -->
            <input id="support-admin-search" type="search" data-support-search
                   placeholder="Nome, e-mail, categoria ou número..." maxlength="100">
            <!-- Filtro rápido, útil quando o ADM atende vários chamados pelo celular. -->
            <label for="support-admin-status">Filtrar atendimento</label> <!-- Declara rótulo associado a um campo. -->
            <select id="support-admin-status" data-support-status-filter> <!-- Declara seleção de opções. -->
                <option value="all">Todos os chamados</option> <!-- Declara opção selecionável. -->
                <option value="aberto">Aguardando resposta</option> <!-- Declara opção selecionável. -->
                <option value="respondido">Respondidos</option> <!-- Declara opção selecionável. -->
                <option value="fechado">Encerrados</option> <!-- Declara opção selecionável. -->
            </select> <!-- Fecha elemento select do documento. -->
            <label for="support-admin-representative">Responsável pelo chamado</label> <!-- Declara rótulo associado a um campo. -->
            <select id="support-admin-representative" data-support-representative-filter> <!-- Declara seleção de opções. -->
                <option value="all">Fila compartilhada — todos os ADMs</option> <!-- Declara opção selecionável. -->
                <option value="mine">Sob minha responsabilidade</option> <!-- Declara opção selecionável. -->
                <option value="unassigned">Aguardando representante</option> <!-- Declara opção selecionável. -->
            </select> <!-- Fecha elemento select do documento. -->
            <div data-support-list class="support-ticket-list"> <!-- Declara agrupamento de elementos. -->
                <p class="support-hint">Carregando solicitações...</p> <!-- Declara parágrafo. -->
            </div> <!-- Fecha elemento div do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
        <section class="support-panel support-detail-pane" aria-labelledby="support-answer-title"> <!-- Declara seção temática. Inclui atributos de acessibilidade. -->
            <div class="support-detail-head"> <!-- Declara agrupamento de elementos. -->
                <h2 id="support-answer-title">Detalhes e resposta</h2> <!-- Declara subtítulo de segundo nível. -->
                <button type="button" class="support-secondary support-mobile-back" data-support-back>Voltar à lista</button> <!-- Declara botão de ação. -->
            </div> <!-- Fecha elemento div do documento. -->
            <div data-support-detail class="support-ticket-detail"> <!-- Declara agrupamento de elementos. -->
                <p class="support-hint">Escolha um chamado à esquerda para ler a descrição, ver anexos e responder.</p> <!-- Declara parágrafo. -->
            </div> <!-- Fecha elemento div do documento. -->
            <!-- O botão de envio não existe até um chamado válido ser selecionado. -->
            <form data-support-reply hidden> <!-- Declara formulário de entrada de dados. -->
                <label for="support-admin-message">Responder como Suporte DevIN</label> <!-- Declara rótulo associado a um campo. -->
                <textarea id="support-admin-message" name="message" rows="6"
                          minlength="2" maxlength="3000" required
                          placeholder="Escreva uma resposta clara e respeitosa. Não solicite senhas ou tokens."></textarea>
                <!-- Contador acessível: ajuda a evitar respostas cortadas pelo limite de 3.000 caracteres. -->
                <div class="support-counter" data-support-reply-counter aria-live="off">0 / 3000 caracteres</div> <!-- Declara agrupamento de elementos. Inclui atributos de acessibilidade. -->
                <div class="support-actions"> <!-- Declara agrupamento de elementos. -->
                    <button type="submit" class="support-primary">Responder ao usuário</button> <!-- Declara botão de ação. -->
                    <button type="button" data-support-close class="support-secondary">Encerrar chamado</button> <!-- Declara botão de ação. -->
                </div> <!-- Fecha elemento div do documento. -->
                <p class="support-feedback" data-support-feedback role="status" aria-live="polite"></p> <!-- Declara parágrafo. Inclui atributos de acessibilidade. -->
                <p class="support-hint">Ao responder, o usuário recebe a mensagem na plataforma e uma tentativa de e-mail. Se o SMTP falhar, uma opção de reenvio ficará disponível.</p> <!-- Declara parágrafo. -->
            </form> <!-- Fecha elemento form do documento. -->
        </section> <!-- Fecha elemento section do documento. -->
    </div> <!-- Fecha elemento div do documento. -->
</section> <!-- Fecha elemento section do documento. -->
