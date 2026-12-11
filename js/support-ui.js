/**
 * Interface única do Suporte DevIN: formulário do usuário e caixa ADM.
 * Sempre cria nós com textContent; conteúdo vindo do MySQL nunca vira HTML.
 * As mutações usam FormData com CSRF e identidade conferida pelo servidor.
 */
(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
    const root = document.querySelector('[data-support-root]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!root) return; // Não executar em outras páginas do portal.
    const admin = root.dataset.role === 'admin'; // Declara variável JavaScript admin para reutilizar valor ou resultado.
    const endpoint = root.dataset.endpoint; // Declara variável JavaScript endpoint para reutilizar valor ou resultado.
    const csrf = root.dataset.csrf; // Declara variável JavaScript csrf para reutilizar valor ou resultado.
    const t = text => typeof window.DevINTranslate === 'function' ? window.DevINTranslate(text) : text; // Interage com a página, elementos visíveis ou eventos do navegador.
    const locale = document.documentElement.lang === 'en' ? 'en-US' : document.documentElement.lang === 'es' ? 'es-ES' : 'pt-BR'; // Interage com a página, elementos visíveis ou eventos do navegador.
    const list = root.querySelector('[data-support-list]'); // Declara variável JavaScript list para reutilizar valor ou resultado.
    const detail = root.querySelector('[data-support-detail]'); // Declara variável JavaScript detail para reutilizar valor ou resultado.
    const feedback = root.querySelector('[data-support-feedback]'); // Declara variável JavaScript feedback para reutilizar valor ou resultado.
    const messageForm = root.querySelector('[data-support-reply]'); // Declara variável JavaScript messageForm para reutilizar valor ou resultado.
    const search = root.querySelector('[data-support-search]'); // Declara variável JavaScript search para reutilizar valor ou resultado.
    const createForm = root.querySelector('[data-support-create]'); // Declara variável JavaScript createForm para reutilizar valor ou resultado.
    // A seleção da fila ADM e o retorno ao histórico são controles apenas de apresentação.
    const representativeFilter = root.querySelector('[data-support-representative-filter]'); // Declara variável JavaScript representativeFilter para reutilizar valor ou resultado.
    const statusFilter = root.querySelector('[data-support-status-filter]'); // Declara variável JavaScript statusFilter para reutilizar valor ou resultado.
    const historyPane = root.querySelector('.support-history-pane'); // Declara variável JavaScript historyPane para reutilizar valor ou resultado.
    const historyBack = root.querySelector('[data-support-history-back]'); // Declara variável JavaScript historyBack para reutilizar valor ou resultado.
    const replyField = messageForm?.querySelector('[name="message"]'); // Declara variável JavaScript replyField para reutilizar valor ou resultado.
    const replyCounter = messageForm?.querySelector('[data-support-reply-counter]'); // Declara variável JavaScript replyCounter para reutilizar valor ou resultado.
    const categories = { // Declara variável JavaScript categories para reutilizar valor ou resultado.
        erro:'Erro no site', duvida:'Dúvida', conta:'Conta e acesso', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        vaga:'Vagas e candidaturas', seguranca:'Segurança e privacidade', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        sugestao:'Sugestão', outro:'Outros assuntos' // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    let tickets = []; // Declara variável JavaScript tickets para reutilizar valor ou resultado.
    let selectedId = null; // Declara variável JavaScript selectedId para reutilizar valor ou resultado.

    // Controla apenas a navegação visual; o servidor continua verificando permissões.
    const mobilePanels = root.querySelector('[data-mobile-view]'); // Declara variável JavaScript mobilePanels para reutilizar valor ou resultado.
    const mobileTabBar = root.querySelector('[data-support-mobile-tabs]'); // Declara variável JavaScript mobileTabBar para reutilizar valor ou resultado.
    const mobileMessage = root.querySelector('[data-support-mobile-message]'); // Declara variável JavaScript mobileMessage para reutilizar valor ou resultado.
    const mobileTabs = [...root.querySelectorAll('[data-support-mobile-target]')]; // Declara variável JavaScript mobileTabs para reutilizar valor ou resultado.
    const isMobile = () => Boolean(window.matchMedia?.('(max-width: 767px)').matches); // Interage com a página, elementos visíveis ou eventos do navegador.

    // Uma área por vez no celular; desktop mantém o formulário e o histórico simultâneos.
    function setMobileView(view, scroll = false) { // Declara função/método setMobileView, com seus parâmetros e comportamento.
        if (!mobilePanels || !mobileTabs.some(tab => tab.dataset.supportMobileTarget === view)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        mobilePanels.dataset.mobileView = view; // Atribui propriedade, resultado ou associação de chave e valor.
        mobileTabs.forEach(tab => tab.setAttribute('aria-pressed', // Continua expressão ou bloco pertencente a função setMobileView.
            String(tab.dataset.supportMobileTarget === view))); // Continua expressão ou bloco pertencente a função setMobileView.
        if (scroll && isMobile() && mobileTabBar) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const reduce = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches; // Interage com a página, elementos visíveis ou eventos do navegador.
            mobileTabBar.scrollIntoView({behavior: reduce ? 'auto' : 'smooth', block:'start'}); // Continua expressão ou bloco pertencente a função setMobileView.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // A pessoa sempre reencontra a lista ao abrir a aba de histórico pelo controle superior.
    function setHistoryView(view) { // Declara função/método setHistoryView, com seus parâmetros e comportamento.
        if (historyPane) historyPane.dataset.supportHistoryView = view; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (historyBack) historyBack.hidden = view !== 'detail'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    mobileTabs.forEach(tab => tab.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!admin && tab.dataset.supportMobileTarget === 'history') setHistoryView('list'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        setMobileView(tab.dataset.supportMobileTarget); // Continua expressão ou bloco pertencente a função setHistoryView.
    })); // Finaliza expressão, lista, função ou bloco sintático.
    historyBack?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        setHistoryView('list'); // Continua expressão ou bloco pertencente a função setHistoryView.
        setMobileView('history', true); // Continua expressão ou bloco pertencente a função setHistoryView.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    root.querySelector('[data-support-back]')?.addEventListener('click', // Registra callback para responder a uma interação ou evento do navegador.
        () => setMobileView('inbox', true)); // Continua expressão ou bloco pertencente a função setHistoryView.

    // O anexo é apenas descrito no navegador: seu conteúdo nunca é lido em JavaScript.
    const attachmentInput = createForm?.querySelector('[name="attachment"]'); // Declara variável JavaScript attachmentInput para reutilizar valor ou resultado.
    const attachmentPreview = createForm?.querySelector('[data-support-file-preview]'); // Declara variável JavaScript attachmentPreview para reutilizar valor ou resultado.
    const attachmentStatus = createForm?.querySelector('[data-support-attachment-status]'); // Declara variável JavaScript attachmentStatus para reutilizar valor ou resultado.
    const attachmentName = createForm?.querySelector('[data-support-file-name]'); // Declara variável JavaScript attachmentName para reutilizar valor ou resultado.
    const clearFile = createForm?.querySelector('[data-support-clear-file]'); // Declara variável JavaScript clearFile para reutilizar valor ou resultado.
    const descriptionField = createForm?.querySelector('[name="description"]'); // Declara variável JavaScript descriptionField para reutilizar valor ou resultado.
    const descriptionCounter = createForm?.querySelector('[data-support-description-counter]'); // Declara variável JavaScript descriptionCounter para reutilizar valor ou resultado.

    function updateAttachment() { // Declara função/método updateAttachment, com seus parâmetros e comportamento.
        if (!attachmentInput || !attachmentPreview || !attachmentStatus) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const file = attachmentInput.files?.[0]; // Declara variável JavaScript file para reutilizar valor ou resultado.
        if (attachmentName) attachmentName.textContent = file ? file.name : t('Nenhum arquivo selecionado'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        attachmentPreview.hidden = !file; // Atribui propriedade, resultado ou associação de chave e valor.
        attachmentStatus.textContent = file // Atribui propriedade, resultado ou associação de chave e valor.
            ? file.name + ' · ' + (file.size / (1024 * 1024)).toFixed(2) + ' MB' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if (file && file.size > 20 * 1024 * 1024) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            attachmentInput.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
            attachmentPreview.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
            attachmentStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
            if (attachmentName) attachmentName.textContent = t('Nenhum arquivo selecionado'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            status('O anexo ultrapassa 20 MB. Escolha um arquivo menor.', true); // Continua expressão ou bloco pertencente a função updateAttachment.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    attachmentInput?.addEventListener('change', updateAttachment); // Registra callback para responder a uma interação ou evento do navegador.
    clearFile?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        attachmentInput.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        updateAttachment(); // Continua expressão ou bloco pertencente a função updateAttachment.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    descriptionField?.addEventListener('input', () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (descriptionCounter) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            descriptionCounter.textContent = Array.from(descriptionField.value).length // Atribui propriedade, resultado ou associação de chave e valor.
                + ' / 4000 ' + t('caracteres'); // Continua expressão ou bloco pertencente a função updateAttachment.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Consulta JSON autenticada ou FormData CSRF; erro HTTP nunca vira sucesso.
    // Contador de resposta acompanha o maxlength do navegador, inclusive emojis compostos.
    function updateReplyCounter() { // Declara função/método updateReplyCounter, com seus parâmetros e comportamento.
        if (replyField && replyCounter) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            replyCounter.textContent = replyField.value.length + ' / 3000 ' + t('caracteres'); // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    replyField?.addEventListener('input', updateReplyCounter); // Registra callback para responder a uma interação ou evento do navegador.
    updateReplyCounter(); // Continua expressão ou bloco pertencente a função updateReplyCounter.
    async function request(query = {}, payload = null) { // Declara função/método request, com seus parâmetros e comportamento.
        const url = new URL(endpoint, location.href); // Declara variável JavaScript url para reutilizar valor ou resultado.
        Object.entries(query).forEach(([key, value]) => url.searchParams.set(key, String(value))); // Continua expressão ou bloco pertencente a função request.
        const options = { credentials:'same-origin', cache:'no-store' }; // Declara variável JavaScript options para reutilizar valor ou resultado.
        if (payload) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            options.method = 'POST'; // Atribui propriedade, resultado ou associação de chave e valor.
            options.body = payload; // Atribui propriedade, resultado ou associação de chave e valor.
            if (!payload.has('csrf_token')) payload.set('csrf_token', csrf); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        let response; // Declara variável JavaScript response para reutilizar valor ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            response = await fetch(url.toString(), options); // Inicia solicitação HTTP assíncrona a um endereço configurado.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            // A gravação pode ter ocorrido mesmo se a resposta não chegou; nunca reenviar automaticamente.
            throw new Error(t(payload // Interrompe o fluxo atual levantando exceção ou erro.
                ? 'Não foi possível confirmar o envio. Verifique o histórico antes de tentar novamente.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Não foi possível conectar ao suporte. Verifique sua conexão e tente novamente.')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const data = await response.json().catch(() => null); // Captura exceção ou erro para tratar a falha de execução.
        if (!response.ok || !data?.sucesso) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const failure = new Error(t(data?.mensagem || 'O servidor não conseguiu atender agora.')); // Apresenta erro amigável.
            failure.code = String(data?.codigo || ''); // Preserva código interno para o estado de instalação.
            throw failure; // Interrompe atualização incompleta.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return data; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Cada texto é inserido sem interpolação de HTML, evitando XSS em relatos.
    function node(tag, text = '', className = '') { // Declara função/método node, com seus parâmetros e comportamento.
        const element = document.createElement(tag); // Interage com a página, elementos visíveis ou eventos do navegador.
        if (className) element.className = className; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (text !== '') element.textContent = String(text); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return element; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    function status(text, isError = false) { // Declara função/método status, com seus parâmetros e comportamento.
        const message = t(text); // Declara variável JavaScript message para reutilizar valor ou resultado.
        if (feedback) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            feedback.textContent = message; // Atribui propriedade, resultado ou associação de chave e valor.
            feedback.classList.toggle('is-error', isError); // Continua expressão ou bloco pertencente a função status.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (mobileMessage) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const visible = admin || mobilePanels?.dataset.mobileView !== 'create'; // Declara variável JavaScript visible para reutilizar valor ou resultado.
            mobileMessage.textContent = visible ? message : ''; // Atribui propriedade, resultado ou associação de chave e valor.
            mobileMessage.classList.toggle('is-error', isError); // Continua expressão ou bloco pertencente a função status.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    function label(ticket) { // Declara função/método label, com seus parâmetros e comportamento.
        return t(categories[ticket.category] || ticket.category); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    function button(text, onclick, className = 'support-secondary') { // Declara função/método button, com seus parâmetros e comportamento.
        const b = node('button', text, className); // Declara variável JavaScript b para reutilizar valor ou resultado.
        b.type = 'button'; // Atribui propriedade, resultado ou associação de chave e valor.
        // O callback recebe o próprio botão para bloquear duplo clique.
        b.addEventListener('click', () => void onclick(b)); // Registra callback para responder a uma interação ou evento do navegador.
        return b; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Listagem possui nomes e e-mails apenas para administradores.
    function renderList() { // Declara função/método renderList, com seus parâmetros e comportamento.
        if (!list) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        list.replaceChildren(); // Continua expressão ou bloco pertencente a função renderList.
        const term = (search?.value || '').trim().toLocaleLowerCase(locale); // Declara variável JavaScript term para reutilizar valor ou resultado.
        // O filtro por situação é local aos chamados autorizados já retornados pela API.
        const desiredStatus = statusFilter?.value || 'all'; // Declara variável JavaScript desiredStatus para reutilizar valor ou resultado.
        const desiredOwner = representativeFilter?.value || 'all'; // Declara variável JavaScript desiredOwner para reutilizar valor ou resultado.
        const visible = tickets.filter(item => (desiredStatus === 'all' || item.status === desiredStatus) && // Declara variável JavaScript visible para reutilizar valor ou resultado.
            (desiredOwner === 'all' || (desiredOwner === 'mine' && item.assigned_to_me === true) // Continua expressão ou bloco pertencente a função renderList.
                || (desiredOwner === 'unassigned' && !item.assigned_admin_id)) && // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            (!term || [ // Continua expressão ou bloco pertencente a função renderList.
                item.id, item.requester_name || '', item.requester_email || '', // Continua expressão ou bloco pertencente a função renderList.
                label(item), item.description || '' // Continua expressão ou bloco pertencente a função renderList.
            ].join(' ').toLocaleLowerCase(locale).includes(term))); // Continua expressão ou bloco pertencente a função renderList.
        const count = root.querySelector('[data-support-stat-open]'); // Declara variável JavaScript count para reutilizar valor ou resultado.
        if (count) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const open = tickets.filter(item => item.status === 'aberto').length; // Declara variável JavaScript open para reutilizar valor ou resultado.
            count.textContent = open + ' ' + t('aguardando atendimento') + ' · ' + tickets.length + ' ' + t('chamados exibidos'); // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!visible.length) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            list.append(node('p', t('Nenhum chamado encontrado.'), 'support-hint')); // Continua expressão ou bloco pertencente a função renderList.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        visible.forEach(ticket => { // Continua expressão ou bloco pertencente a função renderList.
            const item = button('', () => loadDetail(Number(ticket.id), true), 'support-ticket'); // Declara variável JavaScript item para reutilizar valor ou resultado.
            item.classList.toggle('is-active', Number(ticket.id) === selectedId); // Continua expressão ou bloco pertencente a função renderList.
            item.append( // Continua expressão ou bloco pertencente a função renderList.
                node('strong', '#' + ticket.id + ' · ' + label(ticket)), // Continua expressão ou bloco pertencente a função renderList.
                node('small', admin // Continua expressão ou bloco pertencente a função renderList.
                    ? (ticket.requester_name + ' · ' + ticket.requester_email) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : new Date(ticket.created_at.replace(' ', 'T')).toLocaleDateString(locale)), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                node('span', (ticket.description || '').slice(0,130), 'support-ticket-snippet'), // Continua expressão ou bloco pertencente a função renderList.
                node('em', t(ticket.status === 'aberto' ? 'Aguardando resposta' // Continua expressão ou bloco pertencente a função renderList.
                    : ticket.status === 'respondido' ? 'Respondido' : 'Encerrado'), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    'support-ticket-state state-' + ticket.status) // Declara ou continua um valor literal usado pela instrução em andamento.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (admin) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const responsibility = ticket.assigned_admin_id // Declara variável JavaScript responsibility para reutilizar valor ou resultado.
                    ? (ticket.assigned_to_me ? 'Você é o representante' : 'Representante: ADM #' + ticket.assigned_admin_id) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : 'Sem representante'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                item.append(node('small', responsibility, 'support-representative-hint')); // Continua expressão ou bloco pertencente a função renderList.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            list.append(item); // Continua expressão ou bloco pertencente a função renderList.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Native modal keeps the selected ticket and the reply form mounted.
    let activeImageViewer = null; // Declara variável JavaScript activeImageViewer para reutilizar valor ou resultado.
    function closeImageViewer() { // Declara função/método closeImageViewer, com seus parâmetros e comportamento.
        if (activeImageViewer?.open) activeImageViewer.close(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    function supportAttachment(ticket, id) { // Declara função/método supportAttachment, com seus parâmetros e comportamento.
        const section = node('section', '', 'support-attachment'); // Declara variável JavaScript section para reutilizar valor ou resultado.
        const link = node('a', t('Baixar anexo:') + ' ' + ticket.attachment_name, 'support-download'); // Declara variável JavaScript link para reutilizar valor ou resultado.
        const url = new URL(endpoint, location.href); // Declara variável JavaScript url para reutilizar valor ou resultado.
        url.searchParams.set('action', 'download'); // Continua expressão ou bloco pertencente a função supportAttachment.
        url.searchParams.set('id', String(id)); // Continua expressão ou bloco pertencente a função supportAttachment.
        link.href = url.toString(); // Atribui propriedade, resultado ou associação de chave e valor.
        link.rel = 'nofollow'; // Atribui propriedade, resultado ou associação de chave e valor.
        // The MIME from the detail is only a hint; preview API revalidates the bytes.
        const types = {png:'image/png',jpg:'image/jpeg',jpeg:'image/jpeg',webp:'image/webp'}; // Declara variável JavaScript types para reutilizar valor ou resultado.
        const extension = String(ticket.attachment_name).split('.').pop().toLowerCase(); // Declara variável JavaScript extension para reutilizar valor ou resultado.
        if (admin && Object.hasOwn(types, extension) && types[extension] === ticket.attachment_mime // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            && url.origin === location.origin) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const preview = new URL(url); // Declara variável JavaScript preview para reutilizar valor ou resultado.
            preview.searchParams.set('action', 'preview'); // Continua expressão ou bloco pertencente a função supportAttachment.
            const thumb = node('button', '', 'support-image-thumb'); // Declara variável JavaScript thumb para reutilizar valor ou resultado.
            thumb.type = 'button'; // Atribui propriedade, resultado ou associação de chave e valor.
            thumb.setAttribute('aria-label', t('Ampliar imagem anexada')); // Continua expressão ou bloco pertencente a função supportAttachment.
            thumb.setAttribute('aria-haspopup', 'dialog'); // Continua expressão ou bloco pertencente a função supportAttachment.
            const image = node('img', '', 'support-image-thumbnail'); // Declara variável JavaScript image para reutilizar valor ou resultado.
            image.alt = t('Imagem anexada ao chamado'); // Atribui propriedade, resultado ou associação de chave e valor.
            image.referrerPolicy = 'no-referrer'; // Atribui propriedade, resultado ou associação de chave e valor.
            const hint = node('span', t('Carregando prévia da imagem…'), 'support-hint'); // Declara variável JavaScript hint para reutilizar valor ou resultado.
            thumb.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            const fail = () => { // Declara variável JavaScript fail para reutilizar valor ou resultado.
                thumb.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
                hint.textContent = t('Prévia indisponível. Use Baixar anexo.'); // Atribui propriedade, resultado ou associação de chave e valor.
            }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            image.addEventListener('load', () => { // Registra callback para responder a uma interação ou evento do navegador.
                thumb.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
                hint.textContent = t('Toque ou pressione Enter para ampliar.'); // Atribui propriedade, resultado ou associação de chave e valor.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            image.addEventListener('error', fail); // Registra callback para responder a uma interação ou evento do navegador.
            thumb.append(image); // Continua expressão ou bloco pertencente a função supportAttachment.
            section.append(thumb, hint); // Continua expressão ou bloco pertencente a função supportAttachment.
            thumb.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
                if (activeImageViewer || thumb.disabled || !thumb.isConnected) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const dialog = node('dialog', '', 'support-image-viewer'); // Declara variável JavaScript dialog para reutilizar valor ou resultado.
                if (typeof dialog.showModal !== 'function') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    hint.textContent = t('Visualizador indisponível. Use Baixar anexo.'); // Atribui propriedade, resultado ou associação de chave e valor.
                    return; // Retorna ou produz resultado da função, conforme a expressão informada.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                dialog.setAttribute('aria-label', t('Imagem anexada ao chamado')); // Continua expressão ou bloco pertencente a função supportAttachment.
                const header = node('div', '', 'support-image-viewer-head'); // Declara variável JavaScript header para reutilizar valor ou resultado.
                const title = node('strong', t('Imagem anexada ao chamado')); // Declara variável JavaScript title para reutilizar valor ou resultado.
                const close = button(t('Fechar'), () => dialog.close()); // Declara variável JavaScript close para reutilizar valor ou resultado.
                close.autofocus = true; // Atribui propriedade, resultado ou associação de chave e valor.
                header.append(title, close); // Continua expressão ou bloco pertencente a função supportAttachment.
                const enlarged = node('img', '', 'support-image-full'); // Declara variável JavaScript enlarged para reutilizar valor ou resultado.
                enlarged.alt = image.alt; // Atribui propriedade, resultado ou associação de chave e valor.
                enlarged.referrerPolicy = 'no-referrer'; // Atribui propriedade, resultado ou associação de chave e valor.
                const fallback = node('p', '', 'support-hint'); // Declara variável JavaScript fallback para reutilizar valor ou resultado.
                fallback.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
                const viewerDownload = link.cloneNode(true); // Declara variável JavaScript viewerDownload para reutilizar valor ou resultado.
                enlarged.addEventListener('error', () => { // Registra callback para responder a uma interação ou evento do navegador.
                    enlarged.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
                    fallback.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
                    fallback.textContent = t('Prévia indisponível. Use Baixar anexo.'); // Atribui propriedade, resultado ou associação de chave e valor.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                dialog.append(header, enlarged, fallback, viewerDownload); // Continua expressão ou bloco pertencente a função supportAttachment.
                dialog.addEventListener('close', () => { // Registra callback para responder a uma interação ou evento do navegador.
                    if (activeImageViewer === dialog) activeImageViewer = null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    dialog.remove(); // Continua expressão ou bloco pertencente a função supportAttachment.
                    if (thumb.isConnected) thumb.focus({preventScroll:true}); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                }, {once:true}); // Continua expressão ou bloco pertencente a função supportAttachment.
                root.append(dialog); // Continua expressão ou bloco pertencente a função supportAttachment.
                activeImageViewer = dialog; // Atribui propriedade, resultado ou associação de chave e valor.
                try { // Inicia bloco de operação com tratamento de possíveis falhas.
                    dialog.showModal(); // Continua expressão ou bloco pertencente a função supportAttachment.
                    close.focus(); // Continua expressão ou bloco pertencente a função supportAttachment.
                    enlarged.src = preview.toString(); // Atribui propriedade, resultado ou associação de chave e valor.
                } catch (_) { // Captura exceção ou erro para tratar a falha de execução.
                    activeImageViewer = null; // Atribui propriedade, resultado ou associação de chave e valor.
                    dialog.remove(); // Continua expressão ou bloco pertencente a função supportAttachment.
                    hint.textContent = t('Visualizador indisponível. Use Baixar anexo.'); // Atribui propriedade, resultado ou associação de chave e valor.
                    thumb.focus({preventScroll:true}); // Continua expressão ou bloco pertencente a função supportAttachment.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            // Load automatically, without a download or click.
            image.src = preview.toString(); // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        section.append(link); // Continua expressão ou bloco pertencente a função supportAttachment.
        return section; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Reconsulta detalhes com verificação de propriedade no PHP.
    async function loadDetail(id, revealMobile = false) { // Declara função/método loadDetail, com seus parâmetros e comportamento.
        // Ao tocar em um cartão, mostrar o detalhe na segunda aba do celular.
        if (revealMobile) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (!admin) setHistoryView('detail'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            setMobileView(admin ? 'detail' : 'history', true); // Continua expressão ou bloco pertencente a função loadDetail.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        closeImageViewer(); // Continua expressão ou bloco pertencente a função supportAttachment.
        selectedId = id; // Atribui propriedade, resultado ou associação de chave e valor.
        renderList(); // Continua expressão ou bloco pertencente a função loadDetail.
        detail.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
        detail.replaceChildren(node('p',t('Buscando detalhes...'),'support-hint')); // Continua expressão ou bloco pertencente a função loadDetail.
        if (messageForm) messageForm.hidden = true; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const { ticket, replies } = await request({action:'detail', id}); // Continua expressão ou bloco pertencente a função loadDetail.
            detail.replaceChildren(); // Continua expressão ou bloco pertencente a função loadDetail.
            detail.append(node('h3','#' + ticket.id + ' · ' + label(ticket))); // Continua expressão ou bloco pertencente a função loadDetail.
            if (admin) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                detail.append( // Continua expressão ou bloco pertencente a função loadDetail.
                    node('p', t('Usuário:') + ' ' + ticket.requester_name), // Continua expressão ou bloco pertencente a função loadDetail.
                    node('p', t('E-mail:') + ' ' + ticket.requester_email), // Continua expressão ou bloco pertencente a função loadDetail.
                    node('p', t('Conta:') + ' ' + t(ticket.requester_type === 'pessoa' ? 'Candidato' : 'Empresa')) // Continua expressão ou bloco pertencente a função loadDetail.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (admin) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const owner = ticket.assigned_admin_id ? Number(ticket.assigned_admin_id) : null; // Declara variável JavaScript owner para reutilizar valor ou resultado.
                const isMine = ticket.assigned_to_me === true; // Declara variável JavaScript isMine para reutilizar valor ou resultado.
                const ownerPanel = node('section', '', 'support-representative-panel'); // Declara variável JavaScript ownerPanel para reutilizar valor ou resultado.
                ownerPanel.append(node('strong', owner // Continua expressão ou bloco pertencente a função loadDetail.
                    ? (isMine ? 'Representante: você' : 'Representante: ADM #' + owner) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : 'Sem representante definido')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ownerPanel.append(node('p', 'Todos os ADMs acompanham o histórico. O representante responde e encerra; outro ADM pode assumir explicitamente.', 'support-hint')); // Continua expressão ou bloco pertencente a função loadDetail.
                if (ticket.status !== 'fechado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    const action = owner === null ? 'claim' : (isMine ? 'release' : 'takeover'); // Declara variável JavaScript action para reutilizar valor ou resultado.
                    const label = action === 'claim' ? 'Atender chamado' // Declara variável JavaScript label para reutilizar valor ou resultado.
                        : action === 'release' ? 'Liberar chamado' : 'Assumir atendimento'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ownerPanel.append(button(label, async control => { // Continua expressão ou bloco pertencente a função loadDetail.
                        if (action === 'takeover' && !window.confirm('Este chamado já é atendido por outro ADM. Assumir a responsabilidade e registrar a transferência?')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        if (action === 'release' && !window.confirm('Liberar esse chamado para outro administrador assumir?')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                        control.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
                        try { // Inicia bloco de operação com tratamento de possíveis falhas.
                            const payload = new FormData(); // Declara variável JavaScript payload para reutilizar valor ou resultado.
                            payload.set('action', action); // Continua expressão ou bloco pertencente a função loadDetail.
                            payload.set('id', String(id)); // Continua expressão ou bloco pertencente a função loadDetail.
                            const result = await request({}, payload); // Declara variável JavaScript result para reutilizar valor ou resultado.
                            await refresh(); // Continua expressão ou bloco pertencente a função loadDetail.
                            status(result.mensagem || 'Representante atualizado.'); // Continua expressão ou bloco pertencente a função loadDetail.
                        } catch(error) { // Captura exceção ou erro para tratar a falha de execução.
                            status(error.message, true); // Continua expressão ou bloco pertencente a função loadDetail.
                            control.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
                        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    }, 'support-secondary')); // Continua expressão ou bloco pertencente a função loadDetail.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                detail.append(ownerPanel); // Continua expressão ou bloco pertencente a função loadDetail.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            detail.append(node('p', t('Aberto em:') + ' ' + ticket.created_at, 'support-hint')); // Continua expressão ou bloco pertencente a função loadDetail.
            detail.append(node('h4',t('Descrição enviada'))); // Continua expressão ou bloco pertencente a função loadDetail.
            detail.append(node('p', ticket.description, 'support-description')); // Continua expressão ou bloco pertencente a função loadDetail.
            if (ticket.attachment_name) detail.append(supportAttachment(ticket, id)); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            detail.append(node('h4',t('Histórico do atendimento'))); // Continua expressão ou bloco pertencente a função loadDetail.
            if (!replies.length) detail.append(node('p',t('Ainda não há respostas da equipe.'),'support-hint')); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            replies.forEach(reply => { // Continua expressão ou bloco pertencente a função loadDetail.
                const box = node('article','','support-answer'); // Declara variável JavaScript box para reutilizar valor ou resultado.
                box.append( // Continua expressão ou bloco pertencente a função loadDetail.
                    node('strong',t('Suporte DevIN ·') + ' ' + reply.created_at), // Continua expressão ou bloco pertencente a função loadDetail.
                    node('p',reply.message, 'support-description') // Continua expressão ou bloco pertencente a função loadDetail.
                ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if (admin && (!reply.chat_sent_at || !reply.email_sent_at)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    const channels = (!reply.chat_sent_at ? t('mensagem interna') + ' ' : '') // Declara variável JavaScript channels para reutilizar valor ou resultado.
                        + (!reply.email_sent_at ? 'e-mail ' : ''); // Continua expressão ou bloco pertencente a função loadDetail.
                    box.append(node('small',t('Entrega pendente:') + ' ' + channels, 'support-hint')); // Continua expressão ou bloco pertencente a função loadDetail.
                    box.append(button(t('Tentar entrega novamente'), async event => { // Continua expressão ou bloco pertencente a função loadDetail.
                        event.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
                        try { // Inicia bloco de operação com tratamento de possíveis falhas.
                            const payload = new FormData(); // Declara variável JavaScript payload para reutilizar valor ou resultado.
                            payload.set('action','retry'); // Continua expressão ou bloco pertencente a função loadDetail.
                            payload.set('reply_id',String(reply.id)); // Continua expressão ou bloco pertencente a função loadDetail.
                            const result = await request({},payload); // Declara variável JavaScript result para reutilizar valor ou resultado.
                            status(t('Mensagens:') + ' ' + t(result.chat_sent ? 'enviadas' : 'pendentes') // Continua expressão ou bloco pertencente a função loadDetail.
                                + ' · ' + t('E-mail:') + ' ' + t(result.email_sent ? 'enviado' : 'pendente')); // Continua expressão ou bloco pertencente a função loadDetail.
                            await loadDetail(id); // Continua expressão ou bloco pertencente a função loadDetail.
                        } catch(error) { status(error.message, true); } // Captura exceção ou erro para tratar a falha de execução.
                        finally { event.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
                    })); // Finaliza expressão, lista, função ou bloco sintático.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                detail.append(box); // Continua expressão ou bloco pertencente a função loadDetail.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (admin && messageForm) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                messageForm.hidden = ticket.status === 'fechado'; // Atribui propriedade, resultado ou associação de chave e valor.
                messageForm.dataset.ticketId = String(id); // Atribui propriedade, resultado ou associação de chave e valor.
                const close = messageForm.querySelector('[data-support-close]'); // Declara variável JavaScript close para reutilizar valor ou resultado.
                if (close) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    close.disabled = ticket.status === 'fechado' || replies.length === 0; // Atribui propriedade, resultado ou associação de chave e valor.
                    close.title = replies.length === 0 ? t('Registre uma resposta antes de encerrar o chamado.') : ''; // Atribui propriedade, resultado ou associação de chave e valor.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if (!replies.length && ticket.status !== 'fechado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    detail.append(node('p', t('Registre uma resposta antes de encerrar o chamado.'), 'support-hint')); // Continua expressão ou bloco pertencente a função loadDetail.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            detail.replaceChildren(node('p', error.message, 'support-error')); // Continua expressão ou bloco pertencente a função loadDetail.
            status(error.message, true); // Continua expressão ou bloco pertencente a função loadDetail.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Atualizar a caixa sem solicitar detalhes ou dados de outras contas.
    async function refresh() { // Declara função/método refresh, com seus parâmetros e comportamento.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const response = await request({action:'list'}); // Declara variável JavaScript response para reutilizar valor ou resultado.
            tickets = response.tickets || []; // Atribui propriedade, resultado ou associação de chave e valor.
            renderList(); // Continua expressão ou bloco pertencente a função refresh.
            if (selectedId && tickets.some(t=>Number(t.id)===selectedId)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                await loadDetail(selectedId); // Continua expressão ou bloco pertencente a função refresh.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (error) { // Erros de rede e de instalação apresentam estados distintos.
            const count = root.querySelector('[data-support-stat-open]'); // Localiza o resumo administrativo.
            if (count) count.textContent = t('Chamados indisponíveis'); // Remove indicador preso em carregamento.
            if (admin && error.code === 'SUPPORT_SCHEMA_MISSING') { // Falta de tabela exige implantação, não repetidas tentativas.
                const notice = node('div', '', 'support-setup-notice'); // Cria aviso seguro sem innerHTML.
                notice.append(node('h3', t('Configuração do suporte pendente'))); // Explica o motivo.
                notice.append(node('p', t('O banco de dados ainda não possui as tabelas do suporte. Após um backup, um administrador deve executar a migração SQL na Hostinger.'))); // Não executa SQL por HTTP.
                const actions = node('div', '', 'support-setup-actions'); // Agrupa orientações e ações.
                const guide = node('a', t('Ver migração SQL'), 'support-secondary'); // Link para instruções versionadas.
                guide.href = 'https://github.com/CauaChiappin/DevIN/blob/main/database/migrations/2026_11_17_005_support_center.sql'; // Migração existente.
                guide.target = '_blank'; // Preserva a sessão do dashboard.
                guide.rel = 'noopener noreferrer'; // Protege nova aba.
                const docs = node('a', t('Guia de instalação'), 'support-secondary'); // Ajuda para implantação.
                docs.href = 'https://github.com/CauaChiappin/DevIN/blob/main/docs/SUPPORT_CENTER.md'; // Instruções oficiais do projeto.
                docs.target = '_blank'; // Não troca a página administrativa.
                docs.rel = 'noopener noreferrer'; // Protege nova aba.
                actions.append(guide, docs); // Insere links úteis ao ADM.
                notice.append(actions); // Monta aviso de configuração.
                list.replaceChildren(notice); // Substitui erro vermelho solto por estado claro.
            } else { // Demais falhas mantêm botão de recuperação.
                list.replaceChildren(node('p', t('Não foi possível carregar os chamados.') + ' ' + t(error.message), 'support-error')); // Mostra causa.
            } // Finaliza apresentação da falha.
            list.append(button(t('Tentar novamente'), () => refresh())); // Atualiza após resolver a causa.
        } // Finaliza tratamento do carregamento.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // O formulário requer categoria, descrição e opcionalmente arquivo <=20MiB.
    createForm?.addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        event.preventDefault(); // Continua expressão ou bloco pertencente a função refresh.
        if (!createForm.reportValidity()) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const file = createForm.querySelector('[name="attachment"]')?.files?.[0]; // Declara variável JavaScript file para reutilizar valor ou resultado.
        if (file && file.size > 20 * 1024 * 1024) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            status('O anexo ultrapassa 20 MB.', true); return; // Continua expressão ou bloco pertencente a função refresh.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const send = createForm.querySelector('[data-support-submit]'); // Declara variável JavaScript send para reutilizar valor ou resultado.
        send.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        status('Enviando sua solicitação...'); // Continua expressão ou bloco pertencente a função refresh.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const data = new FormData(createForm); // Declara variável JavaScript data para reutilizar valor ou resultado.
            data.set('action','create'); // Continua expressão ou bloco pertencente a função refresh.
            // Copia os bytes antes do fetch: arquivos de provedores Android podem perder acesso
            // depois da seleção. Mantém nome, MIME e conteúdo, sem trocar a validação do servidor.
            if (file) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                let bytes; // Declara variável JavaScript bytes para reutilizar valor ou resultado.
                try { // Inicia bloco de operação com tratamento de possíveis falhas.
                    bytes = await file.arrayBuffer(); // Atribui propriedade, resultado ou associação de chave e valor.
                } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                    throw new Error(t('Não foi possível ler o anexo. Selecione o arquivo novamente.')); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                if (bytes.byteLength !== file.size) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    throw new Error(t('Não foi possível ler o anexo. Selecione o arquivo novamente.')); // Interrompe o fluxo atual levantando exceção ou erro.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                data.set('attachment', new Blob([bytes], {type:file.type || 'application/octet-stream'}), file.name); // Continua expressão ou bloco pertencente a função refresh.
            } else { // Define ramo alternativo para condição anterior.
                data.delete('attachment'); // Continua expressão ou bloco pertencente a função refresh.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            const response = await request({},data); // Declara variável JavaScript response para reutilizar valor ou resultado.
            createForm.reset(); // Continua expressão ou bloco pertencente a função refresh.
            updateAttachment(); // Remove a prévia do arquivo que foi enviado com sucesso.
            status(t('Chamado') + ' #' + response.id + ' ' + t('enviado com sucesso.')); // Continua expressão ou bloco pertencente a função refresh.
            await refresh(); // Continua expressão ou bloco pertencente a função refresh.
            await loadDetail(response.id, true); // Continua expressão ou bloco pertencente a função refresh.
        } catch (error) { status(error.message, true); } // Captura exceção ou erro para tratar a falha de execução.
        finally { send.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // O usuário recebe confirmação apenas após a API gravar sua resposta.
    messageForm?.addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        event.preventDefault(); // Continua expressão ou bloco pertencente a função refresh.
        if (!messageForm.reportValidity()) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const send = messageForm.querySelector('button[type="submit"]'); // Declara variável JavaScript send para reutilizar valor ou resultado.
        send.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        status('Registrando a resposta...'); // Continua expressão ou bloco pertencente a função refresh.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const payload = new FormData(messageForm); // Declara variável JavaScript payload para reutilizar valor ou resultado.
            payload.set('action','reply'); // Continua expressão ou bloco pertencente a função refresh.
            payload.set('id',messageForm.dataset.ticketId); // Continua expressão ou bloco pertencente a função refresh.
            const result = await request({},payload); // Declara variável JavaScript result para reutilizar valor ou resultado.
            messageForm.reset(); // Continua expressão ou bloco pertencente a função refresh.
            updateReplyCounter(); // Continua expressão ou bloco pertencente a função refresh.
            status(t('Resposta registrada. Mensagem interna:') + ' ' + t(result.chat_sent ? 'enviada' : 'pendente') // Continua expressão ou bloco pertencente a função refresh.
                + '. ' + t('E-mail:') + ' ' + t(result.email_sent ? 'enviado' : 'pendente') + '.'); // Continua expressão ou bloco pertencente a função refresh.
            await refresh(); // Continua expressão ou bloco pertencente a função refresh.
        } catch (error) { status(error.message, true); } // Captura exceção ou erro para tratar a falha de execução.
        finally { send.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Encerrar também exige confirmação do ADM e validação server-side.
    root.querySelector('[data-support-close]')?.addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!selectedId || !window.confirm(t('Encerrar este chamado? As mensagens continuam registradas.'))) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const payload = new FormData(); // Declara variável JavaScript payload para reutilizar valor ou resultado.
        payload.set('action','close');payload.set('id',String(selectedId)); // Continua expressão ou bloco pertencente a função refresh.
        try { await request({},payload);status('Chamado encerrado.');await refresh(); } // Inicia bloco de operação com tratamento de possíveis falhas.
        catch(error){status(error.message,true);} // Captura exceção ou erro para tratar a falha de execução.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    search?.addEventListener('input', renderList); // Registra callback para responder a uma interação ou evento do navegador.
    statusFilter?.addEventListener('change', renderList); // Registra callback para responder a uma interação ou evento do navegador.
    representativeFilter?.addEventListener('change', renderList); // Registra callback para responder a uma interação ou evento do navegador.
    root.querySelector('[data-support-refresh]')?.addEventListener('click', refresh); // Registra callback para responder a uma interação ou evento do navegador.
    refresh(); // Continua expressão ou bloco pertencente a função refresh.
})(); // Continua expressão ou bloco pertencente a função refresh.
