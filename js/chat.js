/*
 * REVISÃO DETALHADA DEVIN — js/chat.js
 * Finalidade: chat.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

    const app = document.querySelector('[data-chat-app]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!app) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    const translate = (value) => window.DevINTranslate?.(value) ?? value; // Interage com a página, elementos visíveis ou eventos do navegador.
    const locale = document.documentElement.lang === 'en' // Interage com a página, elementos visíveis ou eventos do navegador.
        ? 'en-US' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        : document.documentElement.lang === 'es' ? 'es-ES' : 'pt-BR'; // Interage com a página, elementos visíveis ou eventos do navegador.
    const apiUrl = app.dataset.api; // Declara variável JavaScript apiUrl para reutilizar valor ou resultado.
    const csrfToken = app.dataset.csrf; // Declara variável JavaScript csrfToken para reutilizar valor ou resultado.
    const contactsElement = app.querySelector('[data-chat-contacts]'); // Declara variável JavaScript contactsElement para reutilizar valor ou resultado.
    const contactsStatus = app.querySelector('[data-chat-contacts-status]'); // Declara variável JavaScript contactsStatus para reutilizar valor ou resultado.
    const searchInput = app.querySelector('[data-chat-search]'); // Declara variável JavaScript searchInput para reutilizar valor ou resultado.
    const unreadTotalElement = app.querySelector('[data-chat-unread-total]'); // Declara variável JavaScript unreadTotalElement para reutilizar valor ou resultado.
    const notificationElement = app.querySelector('[data-chat-notification]'); // Declara variável JavaScript notificationElement para reutilizar valor ou resultado.
    const titleElement = app.querySelector('[data-chat-title]'); // Declara variável JavaScript titleElement para reutilizar valor ou resultado.
    const subtitleElement = app.querySelector('[data-chat-subtitle]'); // Declara variável JavaScript subtitleElement para reutilizar valor ou resultado.
    const conversationAvatar = app.querySelector('[data-chat-avatar]'); // Declara variável JavaScript conversationAvatar para reutilizar valor ou resultado.
    const profileDialog = document.querySelector('[data-chat-profile-dialog]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const profileNameElement = profileDialog?.querySelector('[data-chat-profile-name]'); // Declara variável JavaScript profileNameElement para reutilizar valor ou resultado.
    const profileTypeElement = profileDialog?.querySelector('[data-chat-profile-type]'); // Declara variável JavaScript profileTypeElement para reutilizar valor ou resultado.
    const profileAvatarElement = profileDialog?.querySelector('[data-chat-profile-avatar]'); // Declara variável JavaScript profileAvatarElement para reutilizar valor ou resultado.
    const profileDeletedNotice = profileDialog?.querySelector('[data-chat-profile-deleted]'); // Declara variável JavaScript profileDeletedNotice para reutilizar valor ou resultado.
    const profileReportButton = profileDialog?.querySelector('[data-chat-profile-report-open]'); // Declara variável JavaScript profileReportButton para reutilizar valor ou resultado.
    const profileReportForm = profileDialog?.querySelector('[data-chat-profile-report-form]'); // Declara variável JavaScript profileReportForm para reutilizar valor ou resultado.
    const profileReportReason = profileDialog?.querySelector('[data-chat-profile-reason]'); // Declara variável JavaScript profileReportReason para reutilizar valor ou resultado.
    const profileReportDetails = profileDialog?.querySelector('[data-chat-profile-details]'); // Declara variável JavaScript profileReportDetails para reutilizar valor ou resultado.
    const profileStatus = profileDialog?.querySelector('[data-chat-profile-status]'); // Declara variável JavaScript profileStatus para reutilizar valor ou resultado.
    const profileFeedbackToast = profileStatus?.closest('[data-feedback-toast]'); // Declara variável JavaScript profileFeedbackToast para reutilizar valor ou resultado.
    const profileSubmitButton = profileDialog?.querySelector('[data-chat-profile-submit]'); // Declara variável JavaScript profileSubmitButton para reutilizar valor ou resultado.
    const backToContactsButton = app.querySelector('[data-chat-back]'); // Declara variável JavaScript backToContactsButton para reutilizar valor ou resultado.
    const profileTrigger = app.querySelector('[data-chat-profile-open]'); // Declara variável JavaScript profileTrigger para reutilizar valor ou resultado.
    const conversationMenu = app.querySelector('.chat-conversation-menu'); // Declara variável JavaScript conversationMenu para reutilizar valor ou resultado.
    const conversationMenuToggle = app.querySelector('[data-chat-menu-toggle]'); // Declara variável JavaScript conversationMenuToggle para reutilizar valor ou resultado.
    const deleteConversationButton = app.querySelector('[data-chat-delete-conversation]'); // Declara variável JavaScript deleteConversationButton para reutilizar valor ou resultado.
    const messagesElement = app.querySelector('[data-chat-messages]'); // Declara variável JavaScript messagesElement para reutilizar valor ou resultado.
    const form = app.querySelector('[data-chat-form]'); // Declara variável JavaScript form para reutilizar valor ou resultado.
    const messageInput = app.querySelector('[data-chat-input]'); // Declara variável JavaScript messageInput para reutilizar valor ou resultado.
    const defaultMessagePlaceholder = messageInput?.placeholder || ''; // Declara variável JavaScript defaultMessagePlaceholder para reutilizar valor ou resultado.
    const sendButton = app.querySelector('[data-chat-send]'); // Declara variável JavaScript sendButton para reutilizar valor ou resultado.
    const sendStatus = app.querySelector('[data-chat-send-status]'); // Declara variável JavaScript sendStatus para reutilizar valor ou resultado.

    let activeContact = null; // Declara variável JavaScript activeContact para reutilizar valor ou resultado.
    let lastMessageId = 0; // Declara variável JavaScript lastMessageId para reutilizar valor ou resultado.
    let messageViewVersion = 0; // Declara variável JavaScript messageViewVersion para reutilizar valor ou resultado.
    let requestInProgress = false; // Declara variável JavaScript requestInProgress para reutilizar valor ou resultado.
    let contactsRequestInProgress = false; // Declara variável JavaScript contactsRequestInProgress para reutilizar valor ou resultado.
    let contacts = []; // Declara variável JavaScript contacts para reutilizar valor ou resultado.
    let contactsLoaded = false; // Declara variável JavaScript contactsLoaded para reutilizar valor ou resultado.
    let searchResults = null; // Declara variável JavaScript searchResults para reutilizar valor ou resultado.
    let searchVersion = 0; // Declara variável JavaScript searchVersion para reutilizar valor ou resultado.
    let unreadTotal = 0; // Declara variável JavaScript unreadTotal para reutilizar valor ou resultado.
    let notificationTimeout = 0; // Declara variável JavaScript notificationTimeout para reutilizar valor ou resultado.
    let searchTimeout = 0; // Declara variável JavaScript searchTimeout para reutilizar valor ou resultado.
    let profileReportTarget = null; // Detalhe DevIN: Mantém o comportamento validado do dashboard.
    let initializingChat = true; // Declara variável JavaScript initializingChat para reutilizar valor ou resultado.
    let openingProfile = false; // Declara variável JavaScript openingProfile para reutilizar valor ou resultado.
    let autoReportFromDirectory = false; // Detalhe DevIN: Guarda a intenção voluntária de denunciar selecionada pela empresa. // Detalhe DevIN: Declara variável JavaScript profileReportTarget para reutilizar valor ou resultado.

    const request = async (query, options = {}) => { // Declara variável JavaScript request para reutilizar valor ou resultado.
        const url = new URL(apiUrl, window.location.href); // Interage com a página, elementos visíveis ou eventos do navegador.
        Object.entries(query).forEach(([key, value]) => url.searchParams.set(key, String(value))); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        const response = await fetch(url, { // Inicia solicitação HTTP assíncrona a um endereço configurado.
            credentials: 'same-origin', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ...options, // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            headers: { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                ...(options.body ? { 'Content-Type': 'application/json' } : {}), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ...(options.headers || {}), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const data = await response.json(); // Declara variável JavaScript data para reutilizar valor ou resultado.
        if (!response.ok || data.sucesso !== true) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const error = new Error(translate(data.mensagem || 'Não foi possível concluir a solicitação.')); // Declara variável JavaScript error para reutilizar valor ou resultado.
            error.status = response.status; // Atribui propriedade, resultado ou associação de chave e valor.
            throw error; // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return data; // Retorna ou produz resultado da função, conforme a expressão informada.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const initials = (name) => String(name).trim().split(/\s+/).slice(0, 2) // Declara variável JavaScript initials para reutilizar valor ou resultado.
        .map((part) => part.charAt(0)).join('').toLocaleUpperCase(locale) || 'DI'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.

    const renderAvatar = (element, contact) => { // Declara variável JavaScript renderAvatar para reutilizar valor ou resultado.
        if (!element) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        const fallback = initials(contact.nome); // Declara variável JavaScript fallback para reutilizar valor ou resultado.
        element.textContent = fallback; // Atribui propriedade, resultado ou associação de chave e valor.
        if (contact.tipo === 'sistema' || contact.excluida) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        const url = new URL(apiUrl, window.location.href); // Interage com a página, elementos visíveis ou eventos do navegador.
        url.searchParams.set('acao', 'foto'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        url.searchParams.set('tipo', contact.tipo); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        url.searchParams.set('id', String(contact.id)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        const image = document.createElement('img'); // Interage com a página, elementos visíveis ou eventos do navegador.
        image.src = url.toString(); // Atribui propriedade, resultado ou associação de chave e valor.
        image.alt = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        image.addEventListener('error', () => { // Registra callback para responder a uma interação ou evento do navegador.
            element.textContent = fallback; // Atribui propriedade, resultado ou associação de chave e valor.
        }, { once: true }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        element.replaceChildren(image); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const renderContacts = () => { // Declara variável JavaScript renderContacts para reutilizar valor ou resultado.
        contactsElement.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        const filter = searchInput.value.trim().toLocaleLowerCase(locale); // Declara variável JavaScript filter para reutilizar valor ou resultado.
        const searching = filter.length >= 2; // Declara variável JavaScript searching para reutilizar valor ou resultado.
        const source = searching ? (searchResults || []) : contacts; // Declara variável JavaScript source para reutilizar valor ou resultado.
        const visibleContacts = searching // Declara variável JavaScript visibleContacts para reutilizar valor ou resultado.
            ? source // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : source.filter((contact) => // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                `${contact.nome} ${contact.rotulo}`.toLocaleLowerCase(locale).includes(filter)); // Declara ou continua um valor literal usado pela instrução em andamento.

        if (visibleContacts.length === 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            contactsStatus.textContent = searching // Atribui propriedade, resultado ou associação de chave e valor.
                ? translate(searchResults === null ? 'Buscando pessoas e empresas...' : 'Nenhum usuário encontrado.') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : translate(filter.length === 1 // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ? 'Digite pelo menos 2 caracteres para buscar.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : (filter ? 'Nenhum contato encontrado.' : 'Nenhuma conversa por aqui. Busque alguém para começar.')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        contactsStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        visibleContacts.forEach((contact) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const button = document.createElement('button'); // Interage com a página, elementos visíveis ou eventos do navegador.
            button.type = 'button'; // Atribui propriedade, resultado ou associação de chave e valor.
            button.className = 'chat-contact'; // Atribui propriedade, resultado ou associação de chave e valor.
            button.setAttribute('aria-pressed', String(activeContact?.tipo === contact.tipo && activeContact?.id === contact.id)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            button.addEventListener('click', () => openConversation(contact)); // Registra callback para responder a uma interação ou evento do navegador.

            const avatar = document.createElement('span'); // Interage com a página, elementos visíveis ou eventos do navegador.
            avatar.className = 'chat-contact-avatar'; // Atribui propriedade, resultado ou associação de chave e valor.
            renderAvatar(avatar, contact); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

            const copy = document.createElement('span'); // Interage com a página, elementos visíveis ou eventos do navegador.
            copy.className = 'chat-contact-copy'; // Atribui propriedade, resultado ou associação de chave e valor.
            const name = document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
            name.textContent = contact.excluida ? translate('Conta excluída') : contact.nome; // Atribui propriedade, resultado ou associação de chave e valor.
            const type = document.createElement('small'); // Interage com a página, elementos visíveis ou eventos do navegador.
            type.textContent = contact.excluida // Atribui propriedade, resultado ou associação de chave e valor.
                ? `${translate(contact.rotulo)} · ${translate('Conta excluída')}` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : translate(contact.rotulo); // Atribui propriedade, resultado ou associação de chave e valor.
            copy.append(name, type); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            button.append(avatar, copy); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            if (contact.nao_lidas > 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const unread = document.createElement('span'); // Interage com a página, elementos visíveis ou eventos do navegador.
                unread.className = 'chat-contact-unread'; // Atribui propriedade, resultado ou associação de chave e valor.
                unread.textContent = String(contact.nao_lidas); // Atribui propriedade, resultado ou associação de chave e valor.
                unread.setAttribute('aria-label', translate(`${contact.nao_lidas} mensagens não lidas`)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                button.appendChild(unread); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            contactsElement.appendChild(button); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const refreshContacts = async () => { // Declara variável JavaScript refreshContacts para reutilizar valor ou resultado.
        if (contactsRequestInProgress) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        contactsRequestInProgress = true; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const data = await request({ acao: 'contatos' }); // Declara variável JavaScript data para reutilizar valor ou resultado.
            const previousContacts = contacts; // Declara variável JavaScript previousContacts para reutilizar valor ou resultado.
            const previousUnreadTotal = unreadTotal; // Declara variável JavaScript previousUnreadTotal para reutilizar valor ou resultado.
            contacts = data.contatos; // Atribui propriedade, resultado ou associação de chave e valor.
            unreadTotal = Math.max(0, Number.parseInt(String(data.nao_lidas), 10) || 0); // Normaliza a contagem antes de renderizar.

            if (unreadTotalElement) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                unreadTotalElement.hidden = unreadTotal === 0; // Atribui propriedade, resultado ou associação de chave e valor.
                unreadTotalElement.textContent = String(unreadTotal); // Atribui propriedade, resultado ou associação de chave e valor.
                unreadTotalElement.setAttribute('aria-label', translate(`${unreadTotal} mensagens não lidas`)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (contactsLoaded && unreadTotal > previousUnreadTotal && notificationElement) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const contactWithNewMessages = contacts.find((contact) => { // Declara variável JavaScript contactWithNewMessages para reutilizar valor ou resultado.
                    const previous = previousContacts.find((item) => // Declara variável JavaScript previous para reutilizar valor ou resultado.
                        item.tipo === contact.tipo && item.id === contact.id); // Atribui propriedade, resultado ou associação de chave e valor.
                    return contact.nao_lidas > (previous?.nao_lidas || 0); // Retorna ou produz resultado da função, conforme a expressão informada.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                notificationElement.textContent = contactWithNewMessages // Atribui propriedade, resultado ou associação de chave e valor.
                    ? (document.documentElement.lang === 'en' // Interage com a página, elementos visíveis ou eventos do navegador.
                        ? `New message from ${contactWithNewMessages.nome}. ${unreadTotal} unread messages.` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : document.documentElement.lang === 'es' // Interage com a página, elementos visíveis ou eventos do navegador.
                            ? `Nuevo mensaje de ${contactWithNewMessages.nome}. ${unreadTotal} mensajes sin leer.` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                            : `Nova mensagem de ${contactWithNewMessages.nome}. ${unreadTotal} mensagens não lidas.`) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : translate(`${unreadTotal} mensagens não lidas.`); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                window.clearTimeout(notificationTimeout); // Interage com a página, elementos visíveis ou eventos do navegador.
                notificationTimeout = window.setTimeout(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
                    notificationElement.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
                }, 6000); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            contactsLoaded = true; // Atribui propriedade, resultado ou associação de chave e valor.
            renderContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            contactsRequestInProgress = false; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const searchContacts = async () => { // Declara variável JavaScript searchContacts para reutilizar valor ou resultado.
        const term = searchInput.value.trim(); // Declara variável JavaScript term para reutilizar valor ou resultado.
        const version = ++searchVersion; // Declara variável JavaScript version para reutilizar valor ou resultado.
        window.clearTimeout(searchTimeout); // Interage com a página, elementos visíveis ou eventos do navegador.

        if (term.length < 2) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            searchResults = null; // Atribui propriedade, resultado ou associação de chave e valor.
            renderContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        searchResults = null; // Atribui propriedade, resultado ou associação de chave e valor.
        renderContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        searchTimeout = window.setTimeout(async () => { // Interage com a página, elementos visíveis ou eventos do navegador.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                const data = await request({ acao: 'buscar_contatos', termo: term }); // Declara variável JavaScript data para reutilizar valor ou resultado.
                if (version !== searchVersion || searchInput.value.trim() !== term) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                searchResults = data.contatos; // Atribui propriedade, resultado ou associação de chave e valor.
                renderContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                if (version !== searchVersion) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                searchResults = []; // Atribui propriedade, resultado ou associação de chave e valor.
                contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
                contactsElement.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }, 250); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const renderMessage = (message, existingBubble = null) => { // Declara variável JavaScript renderMessage para reutilizar valor ou resultado.
        const bubble = document.createElement('article'); // Interage com a página, elementos visíveis ou eventos do navegador.
        bubble.className = `chat-bubble${message.minha ? ' chat-bubble--mine' : ''}`; // Atribui propriedade, resultado ou associação de chave e valor.
        bubble.dataset.chatMessageId = String(message.id); // Atribui propriedade, resultado ou associação de chave e valor.

        const text = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
        if (message.apagada_para_todos) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            bubble.classList.add('chat-bubble--deleted'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            text.textContent = translate(message.minha ? 'Você apagou esta mensagem' : 'Esta mensagem foi apagada'); // Atribui propriedade, resultado ou associação de chave e valor.
        } else { // Define ramo alternativo para condição anterior.
            text.textContent = message.mensagem; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const time = document.createElement('time'); // Interage com a página, elementos visíveis ou eventos do navegador.
        const date = new Date(message.enviada_em); // Declara variável JavaScript date para reutilizar valor ou resultado.
        time.dateTime = message.enviada_em; // Atribui propriedade, resultado ou associação de chave e valor.
        if (!Number.isNaN(date.getTime())) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            time.textContent = date.toLocaleTimeString(locale, { hour: '2-digit', minute: '2-digit' }); // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        bubble.append(text, time); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        if (!message.apagada_para_todos) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const menu = document.createElement('details'); // Interage com a página, elementos visíveis ou eventos do navegador.
            menu.className = 'chat-message-menu'; // Atribui propriedade, resultado ou associação de chave e valor.
            const menuButton = document.createElement('summary'); // Interage com a página, elementos visíveis ou eventos do navegador.
            menuButton.setAttribute('aria-label', translate('Ações da mensagem')); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            menuButton.textContent = '⋮'; // Atribui propriedade, resultado ou associação de chave e valor.
            const menuItems = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
            menuItems.className = 'chat-message-menu-items'; // Atribui propriedade, resultado ou associação de chave e valor.

            menu.addEventListener('toggle', () => { // Registra callback para responder a uma interação ou evento do navegador.
                if (menu.open) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    messagesElement.querySelectorAll('.chat-message-menu[open]').forEach((openMenu) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                        if (openMenu !== menu) openMenu.open = false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                bubble.classList.toggle('chat-bubble--menu-open', menu.open); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            const addAction = (label, action) => { // Declara variável JavaScript addAction para reutilizar valor ou resultado.
                const button = document.createElement('button'); // Interage com a página, elementos visíveis ou eventos do navegador.
                button.type = 'button'; // Atribui propriedade, resultado ou associação de chave e valor.
                button.textContent = label; // Atribui propriedade, resultado ou associação de chave e valor.
                button.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
                    menu.open = false; // Atribui propriedade, resultado ou associação de chave e valor.
                    void action(button); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                menuItems.appendChild(button); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (!message.minha) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const translation = document.createElement('section'); // Interage com a página, elementos visíveis ou eventos do navegador.
                translation.className = 'chat-translation'; // Atribui propriedade, resultado ou associação de chave e valor.
                translation.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
                const translationLabel = document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
                translationLabel.textContent = translate('Tradução'); // Atribui propriedade, resultado ou associação de chave e valor.
                const translationText = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
                translation.append(translationLabel, translationText); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                bubble.appendChild(translation); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                addAction(translate('Traduzir mensagem'), async (button) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
                    button.textContent = translate('Traduzindo...'); // Atribui propriedade, resultado ou associação de chave e valor.
                    translation.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
                    translationLabel.textContent = translate('Tradução'); // Atribui propriedade, resultado ou associação de chave e valor.
                    translationText.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
                    try { // Inicia bloco de operação com tratamento de possíveis falhas.
                        const data = await request({}, { // Declara variável JavaScript data para reutilizar valor ou resultado.
                            method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                            headers: { 'X-CSRF-Token': csrfToken }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                            body: JSON.stringify({ acao: 'traduzir', texto: message.mensagem }), // Converte dados entre estrutura interna e representação JSON.
                        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                        translationText.textContent = data.traducao; // Atribui propriedade, resultado ou associação de chave e valor.
                    } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                        translationLabel.textContent = translate('Falha na tradução'); // Atribui propriedade, resultado ou associação de chave e valor.
                        translationText.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
                    } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
                        button.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
                        button.textContent = translate('Traduzir novamente'); // Atribui propriedade, resultado ou associação de chave e valor.
                    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            addAction(translate('Excluir para mim'), (button) => // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                deleteMessage(message.id, 'excluir_mensagem', button)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            if (message.minha) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                addAction(translate('Excluir para todos'), (button) => // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    deleteMessage(message.id, 'excluir_para_todos', button)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            menu.append(menuButton, menuItems); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            bubble.appendChild(menu); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (existingBubble) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            existingBubble.replaceWith(bubble); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } else { // Define ramo alternativo para condição anterior.
            const dayKey = Number.isNaN(date.getTime()) ? '' : date.toDateString(); // Declara variável JavaScript dayKey para reutilizar valor ou resultado.
            bubble.dataset.chatDay = dayKey; // Atribui propriedade, resultado ou associação de chave e valor.
            const lastBubble = messagesElement.querySelector('.chat-bubble:last-of-type'); // Declara variável JavaScript lastBubble para reutilizar valor ou resultado.
            if (dayKey && (!lastBubble || lastBubble.dataset.chatDay !== dayKey)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const now = new Date(); // Declara variável JavaScript now para reutilizar valor ou resultado.
                const yesterday = new Date(now); // Declara variável JavaScript yesterday para reutilizar valor ou resultado.
                yesterday.setDate(now.getDate() - 1); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                const separator = document.createElement('div'); // Interage com a página, elementos visíveis ou eventos do navegador.
                separator.className = 'chat-day-separator'; // Atribui propriedade, resultado ou associação de chave e valor.
                const label = document.createElement('span'); // Interage com a página, elementos visíveis ou eventos do navegador.
                label.textContent = dayKey === now.toDateString() // Atribui propriedade, resultado ou associação de chave e valor.
                    ? translate('Hoje') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : dayKey === yesterday.toDateString() // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        ? translate('Ontem') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : date.toLocaleDateString(locale, { day: '2-digit', month: 'long', year: 'numeric' }); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                separator.appendChild(label); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                messagesElement.appendChild(separator); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            messagesElement.appendChild(bubble); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const loadMessages = async (reset = false) => { // Declara variável JavaScript loadMessages para reutilizar valor ou resultado.
        if (!activeContact || requestInProgress) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const requestedContact = activeContact; // Declara variável JavaScript requestedContact para reutilizar valor ou resultado.
        const requestedVersion = messageViewVersion; // Declara variável JavaScript requestedVersion para reutilizar valor ou resultado.
        requestInProgress = true; // Atribui propriedade, resultado ou associação de chave e valor.
        let shouldReload = false; // Declara variável JavaScript shouldReload para reutilizar valor ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const data = await request({ // Declara variável JavaScript data para reutilizar valor ou resultado.
                acao: 'conversa', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                tipo: requestedContact.tipo, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                id: requestedContact.id, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                depois_de: reset ? 0 : lastMessageId, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (activeContact !== requestedContact || messageViewVersion !== requestedVersion) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            sendStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
            if (reset) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                messagesElement.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                lastMessageId = 0; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            data.mensagens.forEach((message) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if (message.id <= lastMessageId) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    const existingBubble = messagesElement.querySelector(`[data-chat-message-id="${message.id}"]`); // Declara variável JavaScript existingBubble para reutilizar valor ou resultado.
                    if (message.apagada_para_todos && existingBubble) renderMessage(message, existingBubble); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    return; // Retorna ou produz resultado da função, conforme a expressão informada.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                renderMessage(message); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                lastMessageId = message.id; // Atribui propriedade, resultado ou associação de chave e valor.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (!messagesElement.querySelector('.chat-bubble')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                messagesElement.replaceChildren(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const empty = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
                empty.className = 'chat-empty'; // Atribui propriedade, resultado ou associação de chave e valor.
                empty.textContent = translate('Esta conversa ainda não tem mensagens. Envie a primeira!'); // Atribui propriedade, resultado ou associação de chave e valor.
                messagesElement.appendChild(empty); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } else { // Define ramo alternativo para condição anterior.
                messagesElement.querySelector('.chat-empty')?.remove(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                messagesElement.scrollTop = messagesElement.scrollHeight; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            deleteConversationButton.disabled = !messagesElement.querySelector('.chat-bubble'); // Atribui propriedade, resultado ou associação de chave e valor.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            if (activeContact === requestedContact) sendStatus.textContent = error.message; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            shouldReload = activeContact !== requestedContact || messageViewVersion !== requestedVersion; // Atribui propriedade, resultado ou associação de chave e valor.
            requestInProgress = false; // Atribui propriedade, resultado ou associação de chave e valor.
            if (shouldReload) void loadMessages(true); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const deleteMessage = async (messageId, action, button) => { // Declara variável JavaScript deleteMessage para reutilizar valor ou resultado.
        if (!activeContact) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const excluirParaTodos = action === 'excluir_para_todos'; // Declara variável JavaScript excluirParaTodos para reutilizar valor ou resultado.
        const confirmacao = translate(excluirParaTodos // Declara variável JavaScript confirmacao para reutilizar valor ou resultado.
            ? 'Excluir esta mensagem para você e para o outro participante?' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'Excluir esta mensagem só para você?'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if (!window.confirm(confirmacao)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        sendStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            await request({}, { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { 'X-CSRF-Token': csrfToken }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                body: JSON.stringify({ acao: action, id_mensagem: messageId }), // Converte dados entre estrutura interna e representação JSON.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            messageViewVersion += 1; // Atribui propriedade, resultado ou associação de chave e valor.
            await loadMessages(true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                await refreshContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            sendStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            button.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const openContactProfile = async () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!activeContact || activeContact.tipo === 'sistema' || !profileDialog || openingProfile) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        openingProfile = true; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        const requestedContact = { ...activeContact }; // Declara variável JavaScript requestedContact para reutilizar valor ou resultado.
        const requestedVersion = messageViewVersion; // Declara variável JavaScript requestedVersion para reutilizar valor ou resultado.
        profileTrigger.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        sendStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const query = { // Declara variável JavaScript query para reutilizar valor ou resultado.
                acao: 'perfil', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                tipo: requestedContact.tipo, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                id: requestedContact.id, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            let data; // Declara variável JavaScript data para reutilizar valor ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                data = await request(query); // Atribui propriedade, resultado ou associação de chave e valor.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                // Repete somente a leitura do perfil em caso de falha temporária do servidor.
                if (!autoReportFromDirectory || error.status < 500 || !error.status) throw error; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                data = await request(query); // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                activeContact?.tipo !== requestedContact.tipo // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                || activeContact?.id !== requestedContact.id // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            ) { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            profileReportTarget = data.perfil; // Atribui propriedade, resultado ou associação de chave e valor.
            profileNameElement.textContent = data.perfil.excluida ? translate('Conta excluída') : data.perfil.nome; // Atribui propriedade, resultado ou associação de chave e valor.
            profileTypeElement.textContent = translate(data.perfil.rotulo); // Atribui propriedade, resultado ou associação de chave e valor.
            renderAvatar(profileAvatarElement, data.perfil); // Detalhe DevIN: Apresenta foto real do contato validado no chat. // Detalhe DevIN: Atribui propriedade, resultado ou associação de chave e valor.
            profileDeletedNotice.hidden = !data.perfil.excluida; // Atribui propriedade, resultado ou associação de chave e valor.
            profileDeletedNotice.textContent = translate('Esta conta foi excluída. O histórico continua disponível, mas não é possível enviar novas mensagens ou denunciar este perfil.'); // Atribui propriedade, resultado ou associação de chave e valor.
            profileFeedbackToast.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
            profileReportForm.reset(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            profileReportForm.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
            profileReportButton.hidden = Boolean(data.perfil.excluida); // Atribui propriedade, resultado ou associação de chave e valor.
            profileSubmitButton.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
            profileDialog.showModal(); // Detalhe DevIN: Mantém o comportamento validado do dashboard.
            if (autoReportFromDirectory) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                autoReportFromDirectory = false; // Atribui propriedade, resultado ou associação de chave e valor.
                if (!data.perfil.excluida) profileReportButton?.click(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            } // Detalhe DevIN: Abre o formulário existente sob pedido do usuário.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            autoReportFromDirectory = false; // Detalhe DevIN: Impede retomada de denúncia após erro.
            sendStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            openingProfile = false; // Atribui propriedade, resultado ou associação de chave e valor.
            autoReportFromDirectory = false; // Atribui propriedade, resultado ou associação de chave e valor.
            if (messageViewVersion === requestedVersion) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                profileTrigger.disabled = !activeContact || activeContact.tipo === 'sistema'; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    profileTrigger?.addEventListener('click', openContactProfile); // Registra callback para responder a uma interação ou evento do navegador.

    profileReportButton?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        profileReportButton.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
        profileReportForm.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
        profileFeedbackToast.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
        profileReportReason.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    profileDialog?.querySelector('[data-chat-profile-report-cancel]')?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        profileReportForm.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
        profileReportButton.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
        profileFeedbackToast.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    profileDialog?.querySelector('[data-chat-profile-close]')?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        profileDialog.close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    profileReportForm?.addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (!profileReportTarget) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        profileSubmitButton.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        profileFeedbackToast.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const data = await request({}, { // Declara variável JavaScript data para reutilizar valor ou resultado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { 'X-CSRF-Token': csrfToken }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                body: JSON.stringify({ // Converte dados entre estrutura interna e representação JSON.
                    acao: 'denunciar_perfil', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    tipo: profileReportTarget.tipo, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    id: profileReportTarget.id, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    motivo: profileReportReason.value, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    detalhes: profileReportDetails.value, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }), // Finaliza expressão, lista, função ou bloco sintático.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            const warnings = Array.isArray(data.avisos) ? data.avisos.map(translate) : []; // Declara variável JavaScript warnings para reutilizar valor ou resultado.
            window.DevINShowToast?.( // Interage com a página, elementos visíveis ou eventos do navegador.
                profileFeedbackToast, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                [translate(data.mensagem || 'Denúncia enviada para análise da equipe DevIN.'), ...warnings].join(' '), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                warnings.length > 0 ? 'warning' : 'success' // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            profileReportForm.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
            profileReportButton.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            window.DevINShowToast?.(profileFeedbackToast, error.message, 'error'); // Interage com a página, elementos visíveis ou eventos do navegador.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            profileSubmitButton.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const openConversation = async (contact) => { // Declara variável JavaScript openConversation para reutilizar valor ou resultado.
        activeContact = { ...contact }; // Atribui propriedade, resultado ou associação de chave e valor.
        const requestedContact = activeContact; // Declara variável JavaScript requestedContact para reutilizar valor ou resultado.
        app.classList.add('chat-conversation-open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        messageViewVersion += 1; // Atribui propriedade, resultado ou associação de chave e valor.
        lastMessageId = 0; // Atribui propriedade, resultado ou associação de chave e valor.
        titleElement.textContent = contact.excluida ? translate('Conta excluída') : contact.nome; // Atribui propriedade, resultado ou associação de chave e valor.
        subtitleElement.textContent = contact.excluida // Atribui propriedade, resultado ou associação de chave e valor.
            ? `${translate(contact.rotulo)} · ${translate('Conta excluída')}` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : `${translate(contact.rotulo)} · ${translate('Atualização automática')}`; // Atribui propriedade, resultado ou associação de chave e valor.
        renderAvatar(conversationAvatar, contact); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        profileTrigger.disabled = contact.tipo === 'sistema'; // Atribui propriedade, resultado ou associação de chave e valor.
        messageInput.disabled = Boolean(contact.excluida); // Atribui propriedade, resultado ou associação de chave e valor.
        sendButton.disabled = Boolean(contact.excluida); // Atribui propriedade, resultado ou associação de chave e valor.
        deleteConversationButton.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        sendStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        messageInput.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        renderContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        messagesElement.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        const loading = document.createElement('p'); // Interage com a página, elementos visíveis ou eventos do navegador.
        loading.className = 'chat-empty'; // Atribui propriedade, resultado ou associação de chave e valor.
        loading.textContent = translate('Carregando conversa...'); // Atribui propriedade, resultado ou associação de chave e valor.
        messagesElement.appendChild(loading); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (requestedContact.excluida) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            messageInput.placeholder = translate('Esta conta foi excluída.'); // Atribui propriedade, resultado ou associação de chave e valor.
            await loadMessages(true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                await refreshContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            return true; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (requestedContact.tipo === 'sistema' && requestedContact.id === 0) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            messageInput.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            sendButton.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            messageInput.placeholder = translate('Notificações da plataforma não aceitam respostas.'); // Atribui propriedade, resultado ou associação de chave e valor.
            await loadMessages(true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                await refreshContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            return true; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        messageInput.placeholder = defaultMessagePlaceholder; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const data = await request({}, { // Declara variável JavaScript data para reutilizar valor ou resultado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { 'X-CSRF-Token': csrfToken }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                body: JSON.stringify({ // Converte dados entre estrutura interna e representação JSON.
                    acao: 'iniciar_conversa', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    tipo: requestedContact.tipo, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    id: requestedContact.id, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }), // Finaliza expressão, lista, função ou bloco sintático.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (activeContact !== requestedContact) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            activeContact = data.contato; // Atribui propriedade, resultado ou associação de chave e valor.
            titleElement.textContent = activeContact.excluida ? translate('Conta excluída') : activeContact.nome; // Atribui propriedade, resultado ou associação de chave e valor.
            subtitleElement.textContent = activeContact.excluida // Atribui propriedade, resultado ou associação de chave e valor.
                ? `${translate(activeContact.rotulo)} · ${translate('Conta excluída')}` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : `${translate(activeContact.rotulo)} · ${translate('Atualização automática')}`; // Atribui propriedade, resultado ou associação de chave e valor.
            renderAvatar(conversationAvatar, activeContact); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            profileTrigger.disabled = activeContact.tipo === 'sistema'; // Atribui propriedade, resultado ou associação de chave e valor.
            messageInput.disabled = Boolean(activeContact.excluida); // Atribui propriedade, resultado ou associação de chave e valor.
            sendButton.disabled = Boolean(activeContact.excluida); // Atribui propriedade, resultado ou associação de chave e valor.
            messageInput.placeholder = activeContact.excluida ? translate('Esta conta foi excluída.') : defaultMessagePlaceholder; // Atribui propriedade, resultado ou associação de chave e valor.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            if (activeContact === requestedContact) sendStatus.textContent = error.message; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return false; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        await loadMessages(true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            await refreshContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    backToContactsButton?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        app.classList.remove('chat-conversation-open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        messageInput.blur(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        contactsElement.querySelector('[aria-pressed="true"]')?.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    conversationMenu?.addEventListener('toggle', () => { // Registra callback para responder a uma interação ou evento do navegador.
        conversationMenuToggle?.setAttribute('aria-expanded', String(conversationMenu.open)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    deleteConversationButton.addEventListener('click', async () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!activeContact || !window.confirm(translate('Excluir esta conversa só para você?'))) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        conversationMenu.open = false; // Atribui propriedade, resultado ou associação de chave e valor.
        deleteConversationButton.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        sendStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            await request({}, { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { 'X-CSRF-Token': csrfToken }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                body: JSON.stringify({ // Converte dados entre estrutura interna e representação JSON.
                    acao: 'excluir_conversa', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    tipo: activeContact.tipo, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    id: activeContact.id, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }), // Finaliza expressão, lista, função ou bloco sintático.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            messageViewVersion += 1; // Atribui propriedade, resultado ou associação de chave e valor.
            lastMessageId = 0; // Atribui propriedade, resultado ou associação de chave e valor.
            await loadMessages(true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                await refreshContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            sendStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            deleteConversationButton.disabled = !activeContact; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    searchInput.addEventListener('input', searchContacts); // Registra callback para responder a uma interação ou evento do navegador.
    document.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!(event.target instanceof Element)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!event.target.closest('.chat-message-menu')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            messagesElement.querySelectorAll('.chat-message-menu[open]').forEach((menu) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                menu.open = false; // Atribui propriedade, resultado ou associação de chave e valor.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (conversationMenu?.open && !conversationMenu.contains(event.target)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            conversationMenu.open = false; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const resizeMessageInput = () => { // Declara variável JavaScript resizeMessageInput para reutilizar valor ou resultado.
        messageInput.style.height = 'auto'; // Atribui propriedade, resultado ou associação de chave e valor.
        const maxHeight = Number.parseFloat(window.getComputedStyle(messageInput).maxHeight); // Interage com a página, elementos visíveis ou eventos do navegador.
        const height = Number.isFinite(maxHeight) // Declara variável JavaScript height para reutilizar valor ou resultado.
            ? Math.min(messageInput.scrollHeight, maxHeight) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : messageInput.scrollHeight; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        messageInput.style.height = `${height}px`; // Atribui propriedade, resultado ou associação de chave e valor.
        messageInput.style.overflowY = messageInput.scrollHeight > height ? 'auto' : 'hidden'; // Atribui propriedade, resultado ou associação de chave e valor.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    messageInput.addEventListener('input', resizeMessageInput); // Registra callback para responder a uma interação ou evento do navegador.
    messageInput.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.key !== 'Enter' || event.shiftKey || event.isComposing || event.keyCode === 229) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (activeContact && !sendButton.disabled) form.requestSubmit(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    form.addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (!activeContact || !messageInput.value.trim()) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        sendButton.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        sendButton.textContent = translate('Enviando...'); // Atribui propriedade, resultado ou associação de chave e valor.
        sendStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            await request({}, { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { 'X-CSRF-Token': csrfToken }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                body: JSON.stringify({ // Converte dados entre estrutura interna e representação JSON.
                    acao: 'enviar', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    tipo: activeContact.tipo, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    id: activeContact.id, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    mensagem: messageInput.value, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }), // Finaliza expressão, lista, função ou bloco sintático.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            messageInput.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
            resizeMessageInput(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            await loadMessages(false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
                await refreshContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
                contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            sendStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
        } finally { // Declara limpeza ou finalização executada ao encerrar a tentativa.
            sendButton.disabled = !activeContact; // Atribui propriedade, resultado ou associação de chave e valor.
            sendButton.textContent = translate('Enviar'); // Atribui propriedade, resultado ou associação de chave e valor.
            messageInput.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const initializeChat = async () => { // Declara variável JavaScript initializeChat para reutilizar valor ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            await refreshContacts(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const parameters = new URLSearchParams(window.location.search); // Interage com a página, elementos visíveis ou eventos do navegador.
            const tipo = parameters.get('contato_tipo'); // Declara variável JavaScript tipo para reutilizar valor ou resultado.
            const id = Number(parameters.get('contato_id')); // Declara variável JavaScript id para reutilizar valor ou resultado.
            if (!['pessoa', 'empresa'].includes(tipo) || !Number.isInteger(id) || id < 1) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            const opened = await openConversation({ // Declara variável JavaScript opened para reutilizar valor ou resultado.
                tipo, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                id, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                nome: translate('Carregando conversa...'), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                rotulo: tipo === 'pessoa' ? 'Pessoa' : 'Empresa', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                nao_lidas: 0, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                ultima_mensagem_id: 0, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            if (!opened) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (parameters.get('reportar') === '1' && tipo === 'pessoa') { // Detalhe DevIN: Reconhece o pedido explícito para reportar candidato.
                autoReportFromDirectory = true; // Detalhe DevIN: Aguarda a autorização de leitura do perfil.
                await openContactProfile(); // Aguarda a abertura do formulário antes de iniciar a atualização automática.
            } // Detalhe DevIN: Finaliza a abertura opcional da denúncia.
            parameters.delete('reportar'); // Detalhe DevIN: Impede repetição involuntária do modal.
            parameters.delete('contato_tipo'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            parameters.delete('contato_id'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const cleanUrl = `${window.location.pathname}?${parameters.toString()}${window.location.hash}`; // Interage com a página, elementos visíveis ou eventos do navegador.
            window.history.replaceState({}, '', cleanUrl); // Interage com a página, elementos visíveis ou eventos do navegador.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    void initializeChat().finally(() => { initializingChat = false; }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    window.setInterval(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
        if (document.visibilityState !== 'visible' || initializingChat || openingProfile) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        loadMessages() // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            .then(refreshContacts) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            .catch((error) => { // Captura exceção ou erro para tratar a falha de execução.
                contactsStatus.textContent = error.message; // Atribui propriedade, resultado ou associação de chave e valor.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }, 4000); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
