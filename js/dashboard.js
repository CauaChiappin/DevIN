/*
 * REVISÃO DETALHADA DEVIN — js/dashboard.js
 * Finalidade: dashboard.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

    const dashboardShell = document.querySelector('.dashboard-shell'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const menuToggle = document.querySelector('[data-toggle-menu]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const detailText = document.querySelector('#detailText'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const detailTitle = document.querySelector('#detailTitle'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const settingsModal = document.querySelector('#settingsModal'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const profileModal = document.querySelector('#profileModal'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const jobReportDialog = document.querySelector('[data-job-report-dialog]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const jobReportForm = jobReportDialog?.querySelector('[data-job-report-form]'); // Declara variável JavaScript jobReportForm para reutilizar valor ou resultado.
    const jobReportButton = document.querySelector('[data-report-job]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const jobReportStatus = jobReportDialog?.querySelector('[data-job-report-status]'); // Declara variável JavaScript jobReportStatus para reutilizar valor ou resultado.
    const jobReportSubmit = jobReportDialog?.querySelector('[data-job-report-submit]'); // Declara variável JavaScript jobReportSubmit para reutilizar valor ou resultado.
    const reportConfirmDialog = document.querySelector('[data-report-confirm-dialog]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    let pendingReportExclusionForm = null; // Declara variável JavaScript pendingReportExclusionForm para reutilizar valor ou resultado.
    const rotatingWord = document.querySelector('[data-rotating-word]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const interfaceLocale = document.documentElement.lang === 'en' ? 'en-US' : document.documentElement.lang === 'es' ? 'es-ES' : 'pt-BR'; // Interage com a página, elementos visíveis ou eventos do navegador.
    const translate = (value) => window.DevINTranslate?.(value) ?? value; // Interage com a página, elementos visíveis ou eventos do navegador.
    const toastTimers = new WeakMap(); // Declara variável JavaScript toastTimers para reutilizar valor ou resultado.
    const dismissToast = (toast) => { // Declara variável JavaScript dismissToast para reutilizar valor ou resultado.
        const timer = toastTimers.get(toast); // Declara variável JavaScript timer para reutilizar valor ou resultado.
        if (timer) window.clearTimeout(timer); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        toastTimers.delete(toast); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        toast.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const showToast = (toast, message, variant = 'success') => { // Declara variável JavaScript showToast para reutilizar valor ou resultado.
        if (!toast) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const messageElement = toast.querySelector('[data-feedback-message], .dashboard-toast__msg'); // Declara variável JavaScript messageElement para reutilizar valor ou resultado.
        if (messageElement) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            messageElement.textContent = message; // Atribui propriedade, resultado ou associação de chave e valor.
            messageElement.classList.remove('dashboard-toast__msg--success', 'dashboard-toast__msg--error', 'dashboard-toast__msg--warning'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            messageElement.classList.add(`dashboard-toast__msg--${variant}`); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        toast.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
        const previousTimer = toastTimers.get(toast); // Declara variável JavaScript previousTimer para reutilizar valor ou resultado.
        if (previousTimer) window.clearTimeout(previousTimer); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        toastTimers.set(toast, window.setTimeout(() => dismissToast(toast), 5000)); // Interage com a página, elementos visíveis ou eventos do navegador.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    document.querySelectorAll('[data-auto-dismiss-toast]').forEach((toast) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        toastTimers.set(toast, window.setTimeout(() => dismissToast(toast), 5000)); // Interage com a página, elementos visíveis ou eventos do navegador.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    document.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!(event.target instanceof Element)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const closeButton = event.target.closest('[data-toast-close]'); // Declara variável JavaScript closeButton para reutilizar valor ou resultado.
        const toast = closeButton?.closest('[data-auto-dismiss-toast], [data-feedback-toast]'); // Declara variável JavaScript toast para reutilizar valor ou resultado.
        if (toast) dismissToast(toast); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    window.DevINShowToast = showToast; // Interage com a página, elementos visíveis ou eventos do navegador.

    // Máscaras locais; o servidor continua validando somente os dígitos.
    const cepField = document.querySelector('#profileModal input[name="cep"]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const phoneField = document.querySelector('#profileModal input[name="telefone"]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const maskCep = (value) => { // Declara variável JavaScript maskCep para reutilizar valor ou resultado.
        const digits = value.replace(/\D/g, '').slice(0, 8); // Declara variável JavaScript digits para reutilizar valor ou resultado.
        return digits.length > 5 ? digits.slice(0, 5) + '-' + digits.slice(5) : digits; // Retorna ou produz resultado da função, conforme a expressão informada.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const maskPhone = (value) => { // Declara variável JavaScript maskPhone para reutilizar valor ou resultado.
        const digits = value.replace(/\D/g, '').slice(0, 11); // Declara variável JavaScript digits para reutilizar valor ou resultado.
        if (/^0[38]00/.test(digits)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return digits.slice(0, 4) + (digits.length > 4 ? ' ' + digits.slice(4, 7) : '') + (digits.length > 7 ? ' ' + digits.slice(7) : ''); // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (digits.length <= 2) return digits; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const rest = digits.slice(2); // Declara variável JavaScript rest para reutilizar valor ou resultado.
        const prefixLength = rest.length > 8 ? 5 : 4; // Declara variável JavaScript prefixLength para reutilizar valor ou resultado.
        return '(' + digits.slice(0, 2) + ') ' + rest.slice(0, prefixLength) + (rest.length > prefixLength ? '-' + rest.slice(prefixLength) : ''); // Retorna ou produz resultado da função, conforme a expressão informada.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    for (const [field, mask] of [[cepField, maskCep], [phoneField, maskPhone]]) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        if (!field) continue; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        field.value = mask(field.value); // Atribui propriedade, resultado ou associação de chave e valor.
        field.addEventListener('input', () => { field.value = mask(field.value); }); // Registra callback para responder a uma interação ou evento do navegador.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-job-closure-mode]').forEach((modeSelect) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        const form = modeSelect.closest('form'); // Declara variável JavaScript form para reutilizar valor ou resultado.
        const dateInput = form?.querySelector('[data-job-closure-date]'); // Declara variável JavaScript dateInput para reutilizar valor ou resultado.
        const approvedLimit = form?.querySelector('[data-job-approved-limit]'); // Declara variável JavaScript approvedLimit para reutilizar valor ou resultado.
        if (!form || !dateInput || !approvedLimit) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        const updateClosureFields = () => { // Declara variável JavaScript updateClosureFields para reutilizar valor ou resultado.
            const requiresDate = ['prazo', 'qualquer'].includes(modeSelect.value); // Declara variável JavaScript requiresDate para reutilizar valor ou resultado.
            dateInput.required = requiresDate; // Atribui propriedade, resultado ou associação de chave e valor.
            dateInput.disabled = !requiresDate; // Atribui propriedade, resultado ou associação de chave e valor.
            const dateLabel = dateInput.closest('label'); // Declara variável JavaScript dateLabel para reutilizar valor ou resultado.
            if (dateLabel) dateLabel.hidden = !requiresDate; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            approvedLimit.min = ['limite', 'qualquer'].includes(modeSelect.value) ? '1' : '0'; // Atribui propriedade, resultado ou associação de chave e valor.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        modeSelect.addEventListener('change', updateClosureFields); // Registra callback para responder a uma interação ou evento do navegador.
        updateClosureFields(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Impede letras, notação científica e sinais nos campos monetários.
    document.querySelectorAll('[data-job-salary]').forEach((input) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        input.inputMode = 'decimal'; // Atribui propriedade, resultado ou associação de chave e valor.
        input.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            if (!event.ctrlKey && !event.metaKey && event.key.length === 1 && !/^[0-9.,]$/.test(event.key)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        input.addEventListener('beforeinput', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            if (event.data && /[^0-9.,]/.test(event.data)) event.preventDefault(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        input.addEventListener('paste', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            const value = event.clipboardData?.getData('text') || ''; // Declara variável JavaScript value para reutilizar valor ou resultado.
            if (!/^\d{1,8}(?:[.,]\d{1,2})?$/.test(value.trim())) event.preventDefault(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-job-salary], [data-job-approved-limit]').forEach((input) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        input.addEventListener('focus', () => { // Registra callback para responder a uma interação ou evento do navegador.
            if (Number(input.value) === 0) input.select(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        input.addEventListener('blur', () => { // Registra callback para responder a uma interação ou evento do navegador.
            if (input.value === '' && !input.validity.badInput && !input.validity.valueMissing) input.value = '0'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (input.dataset.jobSalary !== undefined && input.value !== '') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const salary = Number(input.value); // Declara variável JavaScript salary para reutilizar valor ou resultado.
                if (Number.isFinite(salary) && input.validity.valid) input.value = salary.toFixed(2); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-job-approved-limit]').forEach((input) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        input.addEventListener('input', () => { // Registra callback para responder a uma interação ou evento do navegador.
            input.value = input.value.replace(/[^\d]/g, ''); // Atribui propriedade, resultado ou associação de chave e valor.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const messagesLink = document.querySelector('[data-messages-api]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const unreadBadge = messagesLink?.querySelector('[data-message-unread-badge]'); // Declara variável JavaScript unreadBadge para reutilizar valor ou resultado.
    const refreshMessageCount = async () => { // Declara variável JavaScript refreshMessageCount para reutilizar valor ou resultado.
        if (!messagesLink || !unreadBadge) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const url = new URL(messagesLink.dataset.messagesApi, window.location.href); // Interage com a página, elementos visíveis ou eventos do navegador.
        url.searchParams.set('acao', 'nao_lidas'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        const response = await fetch(url, { credentials: 'same-origin' }); // Inicia solicitação HTTP assíncrona a um endereço configurado.
        const data = await response.json(); // Declara variável JavaScript data para reutilizar valor ou resultado.
        if (!response.ok || data.sucesso !== true) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            throw new Error(translate(data.mensagem || 'Não foi possível atualizar as mensagens não lidas.')); // Interrompe o fluxo atual levantando exceção ou erro.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const unreadCount = Math.max(0, Number.parseInt(String(data.nao_lidas), 10) || 0); // Declara variável JavaScript unreadCount para reutilizar valor ou resultado.
        unreadBadge.hidden = unreadCount === 0; // Atribui propriedade, resultado ou associação de chave e valor.
        unreadBadge.textContent = String(unreadCount); // Atribui propriedade, resultado ou associação de chave e valor.
        unreadBadge.setAttribute('aria-label', translate(`${unreadCount} mensagens não lidas`)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (messagesLink) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        refreshMessageCount().catch((error) => console.error(error)); // Captura exceção ou erro para tratar a falha de execução.
        window.setInterval(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
            if (document.visibilityState === 'visible') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                refreshMessageCount().catch((error) => console.error(error)); // Captura exceção ou erro para tratar a falha de execução.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }, 15000); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-report-exclusion-form]').forEach((form) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        form.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            if (form.dataset.confirmed === 'true') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                delete form.dataset.confirmed; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            pendingReportExclusionForm = form; // Atribui propriedade, resultado ou associação de chave e valor.
            reportConfirmDialog?.showModal(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelector('[data-cancel-report-exclusion]')?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        reportConfirmDialog?.close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        pendingReportExclusionForm = null; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelector('[data-confirm-report-exclusion]')?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!pendingReportExclusionForm) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const form = pendingReportExclusionForm; // Declara variável JavaScript form para reutilizar valor ou resultado.
        pendingReportExclusionForm = null; // Atribui propriedade, resultado ou associação de chave e valor.
        form.dataset.confirmed = 'true'; // Atribui propriedade, resultado ou associação de chave e valor.
        reportConfirmDialog?.close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        form.requestSubmit(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    reportConfirmDialog?.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.target === reportConfirmDialog) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            reportConfirmDialog.close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            pendingReportExclusionForm = null; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    reportConfirmDialog?.addEventListener('close', () => { // Registra callback para responder a uma interação ou evento do navegador.
        pendingReportExclusionForm = null; // Atribui propriedade, resultado ou associação de chave e valor.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Sidebar: preferência fica salva somente no navegador deste usuário.
    if (dashboardShell && menuToggle) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // A correção restaura o menu expandido uma única vez para limpar o estado antigo deixado pela regressão.
        const menuLayoutResetKey = 'devin-menu-layout-restaurado-20261119'; // Declara variável JavaScript menuLayoutResetKey para reutilizar valor ou resultado.
        if (localStorage.getItem(menuLayoutResetKey) !== '1') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            localStorage.removeItem('devin-menu-fechado'); // Lê ou atualiza preferências guardadas no armazenamento local do navegador.
            localStorage.setItem(menuLayoutResetKey, '1'); // Lê ou atualiza preferências guardadas no armazenamento local do navegador.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        let fechado = localStorage.getItem('devin-menu-fechado') === 'true'; // Lê ou atualiza preferências guardadas no armazenamento local do navegador.
        const mobileMenu = window.DevINDashboardMenu?.init({ // Interage com a página, elementos visíveis ou eventos do navegador.
            shell: dashboardShell, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            toggle: menuToggle, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            windowRef: window, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const isMobile = () => mobileMenu?.isMobile?.() === true; // Declara variável JavaScript isMobile para reutilizar valor ou resultado.
        const syncLayout = () => { // Declara variável JavaScript syncLayout para reutilizar valor ou resultado.
            if (isMobile()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                dashboardShell.classList.remove('menu-fechado'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                menuToggle.setAttribute('aria-expanded', String(dashboardShell.classList.contains('mobile-menu-open'))); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            dashboardShell.classList.remove('mobile-menu-open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            dashboardShell.classList.toggle('menu-fechado', fechado); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            menuToggle.setAttribute('aria-expanded', String(!fechado)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        syncLayout(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        window.addEventListener('resize', syncLayout); // Registra callback para responder a uma interação ou evento do navegador.

        menuToggle.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
            if (isMobile()) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                document.querySelector('.perfil-dropdown')?.removeAttribute('open'); // Interage com a página, elementos visíveis ou eventos do navegador.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            const novoEstado = dashboardShell.classList.toggle('menu-fechado'); // Declara variável JavaScript novoEstado para reutilizar valor ou resultado.
            fechado = novoEstado; // Atribui propriedade, resultado ou associação de chave e valor.
            menuToggle.setAttribute('aria-expanded', String(!novoEstado)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            localStorage.setItem('devin-menu-fechado', String(novoEstado)); // Lê ou atualiza preferências guardadas no armazenamento local do navegador.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Cards: impede que botões/formulários internos sejam tratados como seleção do card.
    const detailPanel = document.querySelector('.profile-detail-panel'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const detailCards = [...document.querySelectorAll('.item-card[data-detail]')]; // Interage com a página, elementos visíveis ou eventos do navegador.
    let selectedActionTarget = null; // Declara variável JavaScript selectedActionTarget para reutilizar valor ou resultado.

    const splitItems = (value, fallback) => { // Declara variável JavaScript splitItems para reutilizar valor ou resultado.
        const items = String(value || '').split('|').map((item) => item.trim()).filter(Boolean); // Declara variável JavaScript items para reutilizar valor ou resultado.
        return items.length ? items : fallback; // Retorna ou produz resultado da função, conforme a expressão informada.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const getInitials = (value) => value.split(/\s+/).filter(Boolean).slice(0, 2) // Declara variável JavaScript getInitials para reutilizar valor ou resultado.
        .map((word) => word[0]).join('').toUpperCase() || 'DI'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.

    const jobReportSummary = (card) => { // Declara variável JavaScript jobReportSummary para reutilizar valor ou resultado.
        if (!card.hasAttribute('data-job-report-card')) return ''; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return card.dataset.reportJobDescription || translate('Sem descrição informada.'); // Retorna ou produz resultado da função, conforme a expressão informada.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const renderList = (element, items, timeline = false) => { // Declara variável JavaScript renderList para reutilizar valor ou resultado.
        /* Reconstrói listas a partir dos atributos do card. Usa textContent e nós de texto,
         * não innerHTML, para que nomes e descrições sejam exibidos como texto literal. */
        if (!element) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        element.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        items.forEach((item) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const row = document.createElement('li'); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (timeline) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                const [title, description] = typeof item === 'string' // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    ? item.split('::').map((part) => part.trim()) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : [item.title, item.description]; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                const heading = document.createElement('strong'); // Interage com a página, elementos visíveis ou eventos do navegador.
                heading.textContent = translate(title || 'DevIN'); // Atribui propriedade, resultado ou associação de chave e valor.
                row.appendChild(heading); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if (description) row.append(document.createTextNode(translate(description))); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            } else { // Define ramo alternativo para condição anterior.
                row.textContent = item; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            element.appendChild(row); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const renderDetail = (card) => { // Declara variável JavaScript renderDetail para reutilizar valor ou resultado.
        /* O card concentra resumo, etiquetas e experiência em data-*. Ao selecioná-lo, estes valores
         * preenchem o painel lateral sem uma nova consulta ao servidor. */
        const content = detailPanel?.querySelector('[data-detail-content]'); // Declara variável JavaScript content para reutilizar valor ou resultado.
        if (!detailPanel || !content) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        const title = card.querySelector('h2')?.textContent?.trim() || translate('Detalhes do registro'); // Declara variável JavaScript title para reutilizar valor ou resultado.
        const subtitle = card.querySelector('p')?.textContent?.trim() || translate('Informacoes da plataforma'); // Declara variável JavaScript subtitle para reutilizar valor ou resultado.
        const name = card.dataset.detailName || card.dataset.jobTitle || title; // Declara variável JavaScript name para reutilizar valor ou resultado.
        const jobReport = card.hasAttribute('data-job-report-card'); // Declara variável JavaScript jobReport para reutilizar valor ou resultado.
        const profileReport = card.hasAttribute('data-profile-report-card'); // Declara variável JavaScript profileReport para reutilizar valor ou resultado.
        const role = jobReport // Declara variável JavaScript role para reutilizar valor ou resultado.
            ? `${translate('Empresa:')} ${card.dataset.reportCompany || ''}` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : profileReport // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ? `${translate('Perfil denunciado')} · ${translate(card.dataset.profileReportRole || '')}` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : card.dataset.detailRole || subtitle; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        const summary = jobReportSummary(card) || card.dataset.detailSummary || card.dataset.detail || subtitle; // Declara variável JavaScript summary para reutilizar valor ou resultado.
        const tags = splitItems(card.dataset.detailTags, ['DevIN', translate('Informacao disponivel')]).map(translate); // Declara variável JavaScript tags para reutilizar valor ou resultado.
        const experience = profileReport // Declara variável JavaScript experience para reutilizar valor ou resultado.
            ? [ // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                { title: 'Denúncia #', description: card.dataset.reportId || '' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                { title: 'Enviada em', description: card.dataset.reportCreatedAt || '' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    title: 'Denunciante', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    description: `${card.dataset.profileReportReporter || ''} (${translate(card.dataset.profileReportReporterType || '')} #${card.dataset.profileReportReporterId || ''})` // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                ...(card.dataset.profileReportTargetEmail // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ? [{ title: 'E-mail do perfil', description: card.dataset.profileReportTargetEmail }] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : []), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ...(card.dataset.profileReportTargetCnpj // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ? [{ title: 'CNPJ', description: card.dataset.profileReportTargetCnpj }] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : []), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ...(card.dataset.profileReportReporterEmail // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ? [{ title: 'E-mail do denunciante', description: card.dataset.profileReportReporterEmail }] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : []), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                { title: 'Motivo', description: translate(card.dataset.profileReportReason || '') }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                { title: 'Análise', description: translate(card.dataset.profileReportAnalysis || '') } // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ] // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            : jobReport // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                ? [ // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    { title: 'Denúncia #', description: card.dataset.reportId || '' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    { title: 'Vaga #', description: card.dataset.reportTargetId || '' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    { title: 'Enviada em', description: card.dataset.reportCreatedAt || '' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                        title: 'Denunciante', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                        description: `${card.dataset.reportReporter || ''} (${translate(card.dataset.reportReporterType || '')} #${card.dataset.reportReporterId || ''})` // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    ...(card.dataset.reportReporterEmail // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        ? [{ title: 'E-mail do denunciante', description: card.dataset.reportReporterEmail }] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : []), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ...(card.dataset.reportCompanyEmail // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        ? [{ title: 'E-mail da empresa', description: card.dataset.reportCompanyEmail }] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                        : []), // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    { // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                        title: 'Mensagem da denúncia', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                        description: `${translate('Motivo:')} ${translate(card.dataset.reportReason || '')}\n${card.dataset.reportMessage || ''}` // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                    { title: 'Análise', description: translate(card.dataset.reportAnalysis || '') } // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                ] // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                : splitItems(card.dataset.detailExperience, [`${translate('Registro selecionado')}::${role}`]); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

        detailPanel.querySelector('[data-detail-placeholder]')?.setAttribute('hidden', ''); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        content.hidden = false; // Atribui propriedade, resultado ou associação de chave e valor.
        const avatar = detailPanel.querySelector('[data-detail-avatar]'); // Declara variável JavaScript avatar para reutilizar valor ou resultado.
        const nameElement = detailPanel.querySelector('[data-detail-name]'); // Declara variável JavaScript nameElement para reutilizar valor ou resultado.
        const roleElement = detailPanel.querySelector('[data-detail-role]'); // Declara variável JavaScript roleElement para reutilizar valor ou resultado.
        const metaElement = detailPanel.querySelector('[data-detail-meta]'); // Declara variável JavaScript metaElement para reutilizar valor ou resultado.
        const summaryElement = detailPanel.querySelector('[data-detail-summary]'); // Declara variável JavaScript summaryElement para reutilizar valor ou resultado.
        const experienceList = detailPanel.querySelector('[data-detail-experience]'); // Declara variável JavaScript experienceList para reutilizar valor ou resultado.
        const reportJobFacts = detailPanel.querySelector('[data-report-job-facts]'); // Declara variável JavaScript reportJobFacts para reutilizar valor ou resultado.
        const decisionBlock = detailPanel.querySelector('[data-report-decision-block]'); // Declara variável JavaScript decisionBlock para reutilizar valor ou resultado.
        const applicationSummary = card.dataset.applicationSummary === 'true'; // Declara variável JavaScript applicationSummary para reutilizar valor ou resultado.
        const experienceHeading = detailPanel.querySelector('[data-detail-experience-heading]'); // Declara variável JavaScript experienceHeading para reutilizar valor ou resultado.

        if (avatar) avatar.textContent = getInitials(name); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (nameElement) nameElement.textContent = name; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (roleElement) roleElement.textContent = role; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (metaElement) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            metaElement.textContent = jobReport // Atribui propriedade, resultado ou associação de chave e valor.
                ? `${translate('Denúncia #')}${card.dataset.reportId || ''} · ${translate('Enviada em').toLocaleLowerCase(interfaceLocale)} ${card.dataset.reportCreatedAt || ''}` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : profileReport // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    ? `${translate('Denúncia #')}${card.dataset.reportId || ''} · ${translate('Enviada em').toLocaleLowerCase(interfaceLocale)} ${card.dataset.reportCreatedAt || ''}` // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : card.dataset.detailMeta || translate('Disponivel na plataforma'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (summaryElement) summaryElement.textContent = summary; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (reportJobFacts) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            reportJobFacts.hidden = !jobReport; // Atribui propriedade, resultado ou associação de chave e valor.
            reportJobFacts.querySelector('[data-report-job-salary]').textContent = // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.reportJobSalary || translate('A combinar'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            reportJobFacts.querySelector('[data-report-job-limit]').textContent = // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.reportJobLimit || translate('Sem limite'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (decisionBlock) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const shouldShowDecision = card.dataset.reportDecision === 'true'; // Declara variável JavaScript shouldShowDecision para reutilizar valor ou resultado.
            decisionBlock.hidden = !shouldShowDecision; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const summaryLabel = detailPanel.querySelector('[data-detail-summary-label]'); // Declara variável JavaScript summaryLabel para reutilizar valor ou resultado.
        if (summaryLabel) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            summaryLabel.textContent = translate(jobReport // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'Detalhes da vaga denunciada' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : profileReport ? 'Relato da denúncia' : 'Sobre'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (experienceHeading) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            experienceHeading.textContent = translate(jobReport // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'Detalhes da denúncia' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : profileReport ? 'Dados da denúncia' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                    : applicationSummary ? 'Informações da vaga' : 'Experiência'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        detailPanel.querySelector('[data-detail-tags-section]')?.toggleAttribute('hidden', jobReport); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        renderList(detailPanel.querySelector('[data-detail-tags]'), tags); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        renderList(experienceList, experience, true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        detailPanel.classList.toggle('has-application-summary', applicationSummary); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        experienceList?.classList.toggle('application-summary', applicationSummary); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        experienceList?.closest('.detail-section')?.classList.toggle('application-summary-section', applicationSummary); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        selectedActionTarget = card.querySelector('[data-detail-action-target]'); // Atribui propriedade, resultado ou associação de chave e valor.
        const action = detailPanel.querySelector('[data-detail-action]'); // Declara variável JavaScript action para reutilizar valor ou resultado.
        if (action) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            action.hidden = !selectedActionTarget; // Atribui propriedade, resultado ou associação de chave e valor.
            if (selectedActionTarget) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                action.textContent = translate(card.dataset.detailActionLabel || selectedActionTarget.textContent.trim()); // Atribui propriedade, resultado ou associação de chave e valor.
                action.style.backgroundColor = selectedActionTarget.classList.contains('danger') ? '#b42318' : ''; // Atribui propriedade, resultado ou associação de chave e valor.
            } else { // Define ramo alternativo para condição anterior.
                action.style.backgroundColor = ''; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const chatAction = detailPanel.querySelector('[data-start-chat]'); // Declara variável JavaScript chatAction para reutilizar valor ou resultado.
        if (chatAction) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            chatAction.hidden = !card.dataset.chatType || !card.dataset.chatId; // Atribui propriedade, resultado ou associação de chave e valor.
            chatAction.dataset.chatType = card.dataset.chatType || ''; // Atribui propriedade, resultado ou associação de chave e valor.
            chatAction.dataset.chatId = card.dataset.chatId || ''; // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (jobReportButton) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const canReportJob = Boolean(card.dataset.reportJobId); // Declara variável JavaScript canReportJob para reutilizar valor ou resultado.
            detailPanel.querySelector('[data-report-job-section]')?.toggleAttribute('hidden', !canReportJob); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            jobReportButton.disabled = card.dataset.reportSubmitted === 'true'; // Atribui propriedade, resultado ou associação de chave e valor.
            jobReportButton.dataset.jobId = card.dataset.reportJobId || ''; // Atribui propriedade, resultado ou associação de chave e valor.
            jobReportButton.textContent = translate(card.dataset.reportSubmitted === 'true' // Atribui propriedade, resultado ou associação de chave e valor.
                ? 'Denúncia enviada' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : 'Denunciar esta vaga'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    detailPanel?.querySelectorAll('[data-report-decision]').forEach((button) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        button.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
            const selectedCard = document.querySelector('.item-card.selecionado'); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (!selectedCard) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            const verdict = button.dataset.reportDecision; // Declara variável JavaScript verdict para reutilizar valor ou resultado.
            const form = selectedCard.querySelector(verdict === 'manter' ? '[data-report-keep-form]' : '[data-report-delete-form]'); // Declara variável JavaScript form para reutilizar valor ou resultado.
            if (!form) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            form.requestSubmit?.(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            if (!form.requestSubmit) form.submit(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    detailPanel?.querySelector('[data-detail-action]')?.addEventListener('click', () => selectedActionTarget?.click()); // Registra callback para responder a uma interação ou evento do navegador.
    document.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!(event.target instanceof Element)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const button = event.target.closest('[data-start-chat]:not([hidden])'); // Declara variável JavaScript button para reutilizar valor ou resultado.
        if (!button || !button.dataset.chatType || !button.dataset.chatId) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const destination = new URL(window.location.href); // Interage com a página, elementos visíveis ou eventos do navegador.
        destination.searchParams.set('pagina', 'mensagens'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        destination.searchParams.set('contato_tipo', button.dataset.chatType); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        destination.searchParams.set('contato_id', button.dataset.chatId); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        window.location.assign(destination); // Interage com a página, elementos visíveis ou eventos do navegador.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const clearDetail = () => { // Declara variável JavaScript clearDetail para reutilizar valor ou resultado.
        detailCards.forEach((card) => card.classList.remove('selecionado')); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        selectedActionTarget = null; // Atribui propriedade, resultado ou associação de chave e valor.

        if (!detailPanel) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        detailPanel.querySelector('[data-detail-content]')?.setAttribute('hidden', ''); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        detailPanel.querySelector('[data-detail-placeholder]')?.removeAttribute('hidden'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        detailPanel.querySelector('[data-detail-action]')?.setAttribute('hidden', ''); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        detailPanel.querySelector('[data-start-chat]')?.setAttribute('hidden', ''); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        detailPanel.querySelector('[data-report-decision-block]')?.setAttribute('hidden', ''); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const mobileDetailMedia = window.matchMedia('(max-width: 720px)'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const closeMobileDetail = () => { // Declara variável JavaScript closeMobileDetail para reutilizar valor ou resultado.
        if (!detailPanel) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const selectedCard = detailCards.find((card) => card.classList.contains('selecionado')); // Declara variável JavaScript selectedCard para reutilizar valor ou resultado.
        detailPanel.classList.remove('mobile-detail-open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        detailPanel.removeAttribute('role'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        detailPanel.removeAttribute('aria-modal'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        clearDetail(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (selectedCard) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            selectedCard.setAttribute('tabindex', '-1'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            selectedCard.focus({ preventScroll: true }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    detailPanel?.querySelector('[data-close-detail]')?.addEventListener('click', closeMobileDetail); // Registra callback para responder a uma interação ou evento do navegador.
    detailPanel?.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.target === detailPanel) closeMobileDetail(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    document.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!detailPanel?.classList.contains('mobile-detail-open')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (event.key === 'Escape') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            closeMobileDetail(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (event.key !== 'Tab') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        const focusableElements = [...detailPanel.querySelectorAll('button:not([hidden]):not(:disabled), a[href]')] // Declara variável JavaScript focusableElements para reutilizar valor ou resultado.
            .filter((element) => element.getClientRects().length > 0); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if (!focusableElements.length) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const firstElement = focusableElements[0]; // Declara variável JavaScript firstElement para reutilizar valor ou resultado.
        const lastElement = focusableElements[focusableElements.length - 1]; // Declara variável JavaScript lastElement para reutilizar valor ou resultado.
        if (event.shiftKey && document.activeElement === firstElement) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            lastElement.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } else if (!event.shiftKey && document.activeElement === lastElement) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            firstElement.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    mobileDetailMedia.addEventListener?.('change', (event) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (!event.matches && detailPanel?.classList.contains('mobile-detail-open')) closeMobileDetail(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-open-report-analysis]').forEach((button) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        button.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            event.stopPropagation(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const card = button.closest('.item-card[data-detail]'); // Declara variável JavaScript card para reutilizar valor ou resultado.
            if (!card) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            document.querySelectorAll('.item-card[data-detail]').forEach((item) => { // Interage com a página, elementos visíveis ou eventos do navegador.
                item.classList.remove('selecionado'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            card.classList.add('selecionado'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            renderDetail(card); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

            if (detailPanel && mobileDetailMedia.matches) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                detailPanel.classList.add('mobile-detail-open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                detailPanel.setAttribute('role', 'dialog'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                detailPanel.setAttribute('aria-modal', 'true'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                detailPanel.querySelector('[data-close-detail]')?.focus({ preventScroll: true }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('.item-card[data-detail]').forEach((card) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        card.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            // Cliques em controles internos executam sua ação própria e não trocam a seleção do card.
            if (event.target.closest('button, a, form, summary, input, textarea, select')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            document.querySelectorAll('.item-card[data-detail]').forEach((item) => { // Interage com a página, elementos visíveis ou eventos do navegador.
                item.classList.remove('selecionado'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            card.classList.add('selecionado'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            renderDetail(card); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

            if (detailPanel && mobileDetailMedia.matches) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                detailPanel.classList.add('mobile-detail-open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                detailPanel.setAttribute('role', 'dialog'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                detailPanel.setAttribute('aria-modal', 'true'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                detailPanel.querySelector('[data-close-detail]')?.focus({ preventScroll: true }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (detailText) detailText.textContent = card.dataset.detail || 'Sem detalhes disponíveis.'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (detailTitle && card.dataset.jobTitle) detailTitle.textContent = card.dataset.jobTitle; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Confirmação de saída para pessoa, empresa e administrador.
    document.querySelector('.lista-area')?.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.target.closest('.item-card[data-detail], button, a, form, summary, input, textarea, select, label')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        clearDetail(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-confirm-logout]').forEach((link) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        link.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            const message = link.dataset.confirmLogout || translate('Tem certeza que deseja sair da sua conta?'); // Declara variável JavaScript message para reutilizar valor ou resultado.
            if (!window.confirm(message)) event.preventDefault(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const deleteForms = new Set([...document.querySelectorAll('[data-delete-account]')] // Interage com a página, elementos visíveis ou eventos do navegador.
        .map((button) => button.closest('form')) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        .filter(Boolean)); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    deleteForms.forEach((form) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        form.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            if (form.dataset.deleteConfirmed === 'true') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (!window.confirm(translate('Tem certeza? Esta ação exclui sua conta permanentemente.'))) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            form.closest('dialog')?.close(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            document.body.classList.add('account-deleting'); // Interage com a página, elementos visíveis ou eventos do navegador.
            const delay = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 150 : 380; // Interage com a página, elementos visíveis ou eventos do navegador.
            window.setTimeout(() => HTMLFormElement.prototype.submit.call(form), delay); // Interage com a página, elementos visíveis ou eventos do navegador.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Fecha dialogs sem depender de IDs específicos.
    document.querySelectorAll('[data-close-modal]').forEach((button) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        button.addEventListener('click', () => button.closest('dialog')?.close()); // Registra callback para responder a uma interação ou evento do navegador.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelector('[data-close-job-report]')?.addEventListener('click', () => jobReportDialog?.close()); // Registra callback para responder a uma interação ou evento do navegador.
    jobReportDialog?.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.target === jobReportDialog) jobReportDialog.close(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    jobReportButton?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        const reportId = jobReportButton.dataset.jobId; // Declara variável JavaScript reportId para reutilizar valor ou resultado.
        if (!reportId || !jobReportForm || !jobReportDialog) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        jobReportForm.reset(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        jobReportForm.querySelectorAll('select, textarea').forEach((field) => { field.disabled = false; }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        jobReportForm.querySelector('[data-job-report-id]').value = reportId; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        jobReportStatus.closest('[data-feedback-toast]').hidden = true; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        jobReportStatus.classList.remove('form-success'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        jobReportStatus.textContent = ''; // Atribui propriedade, resultado ou associação de chave e valor.
        jobReportSubmit.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
        jobReportSubmit.textContent = translate('Enviar denúncia'); // Atribui propriedade, resultado ou associação de chave e valor.
        jobReportDialog.showModal(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    jobReportForm?.addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        if (!jobReportSubmit || !jobReportStatus) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

        jobReportSubmit.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
        jobReportSubmit.textContent = translate('Enviando...'); // Atribui propriedade, resultado ou associação de chave e valor.
        jobReportStatus.closest('[data-feedback-toast]').hidden = true; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        jobReportStatus.classList.remove('form-success'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || ''; // Interage com a página, elementos visíveis ou eventos do navegador.
            const response = await fetch(new URL('../php/denunciar_vaga_api.php', window.location.href), { // Inicia solicitação HTTP assíncrona a um endereço configurado.
                method: 'POST', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                credentials: 'same-origin', // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                headers: { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    'Content-Type': 'application/json', // Declara ou continua um valor literal usado pela instrução em andamento.
                    'X-CSRF-Token': csrfToken, // Declara ou continua um valor literal usado pela instrução em andamento.
                }, // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                body: JSON.stringify({ // Converte dados entre estrutura interna e representação JSON.
                    id_vaga: jobReportForm.querySelector('[data-job-report-id]').value, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    motivo: jobReportForm.querySelector('[name="motivo"]').value, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    detalhes: jobReportForm.querySelector('[name="detalhes"]').value.trim(), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                }), // Finaliza expressão, lista, função ou bloco sintático.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            const data = await response.json(); // Declara variável JavaScript data para reutilizar valor ou resultado.
            if (!response.ok || data.sucesso !== true) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                throw new Error(translate(data.mensagem || 'Não foi possível enviar a denúncia.')); // Interrompe o fluxo atual levantando exceção ou erro.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            const warnings = Array.isArray(data.avisos) ? data.avisos.map(translate) : []; // Declara variável JavaScript warnings para reutilizar valor ou resultado.
            showToast( // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                jobReportStatus.closest('[data-feedback-toast]'), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                [translate(data.mensagem), ...warnings].join(' '), // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                warnings.length > 0 ? 'warning' : 'success' // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
            jobReportSubmit.textContent = translate('Denúncia enviada'); // Atribui propriedade, resultado ou associação de chave e valor.
            jobReportForm.querySelectorAll('select, textarea').forEach((field) => { field.disabled = true; }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const reportedCard = detailCards.find((card) => card.dataset.reportJobId === jobReportButton.dataset.jobId); // Declara variável JavaScript reportedCard para reutilizar valor ou resultado.
            if (reportedCard) reportedCard.dataset.reportSubmitted = 'true'; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            jobReportButton.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            jobReportButton.textContent = translate('Denúncia enviada'); // Atribui propriedade, resultado ou associação de chave e valor.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            showToast(jobReportStatus.closest('[data-feedback-toast]'), error.message, 'error'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            jobReportSubmit.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
            jobReportSubmit.textContent = translate('Enviar denúncia'); // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    profileModal?.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.target === profileModal) profileModal.close(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    settingsModal?.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.target === settingsModal) settingsModal.close(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-open-settings]').forEach((button) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        button.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
            document.querySelector('.perfil-dropdown')?.removeAttribute('open'); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (settingsModal?.showModal) settingsModal.showModal(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('[data-open-profile]').forEach((button) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        button.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
            document.querySelector('.perfil-dropdown')?.removeAttribute('open'); // Interage com a página, elementos visíveis ou eventos do navegador.
            if (profileModal?.showModal) profileModal.showModal(); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    document.querySelectorAll('.perfil-dropdown').forEach((dropdown) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        document.addEventListener('click', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            if (event.target instanceof Node && !dropdown.contains(event.target)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                dropdown.removeAttribute('open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Pré-visualização segura da foto.
    document.querySelectorAll(".profile-photo input[type='file']").forEach((input) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        input.addEventListener('change', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            const photo = event.currentTarget.files?.[0]; // Declara variável JavaScript photo para reutilizar valor ou resultado.
            if (!photo) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            const allowed = ['image/jpeg', 'image/png', 'image/webp']; // Declara variável JavaScript allowed para reutilizar valor ou resultado.
            if (!allowed.includes(photo.type) || photo.size > 5 * 1024 * 1024) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                event.currentTarget.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
                window.alert(translate('Selecione uma imagem JPG, PNG ou WEBP de até 5 MB.')); // Interage com a página, elementos visíveis ou eventos do navegador.
                return; // Retorna ou produz resultado da função, conforme a expressão informada.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            const previewUrl = URL.createObjectURL(photo); // Declara variável JavaScript previewUrl para reutilizar valor ou resultado.
            input.closest('.profile-photo')?.querySelectorAll('.current-user-avatar').forEach((preview) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                preview.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                const image = document.createElement('img'); // Interage com a página, elementos visíveis ou eventos do navegador.
                image.src = previewUrl; // Atribui propriedade, resultado ou associação de chave e valor.
                image.alt = translate('Prévia da foto de perfil'); // Atribui propriedade, resultado ou associação de chave e valor.
                preview.appendChild(image); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Loading para qualquer formulário que realmente será enviado.
    document.querySelectorAll('form').forEach((form) => { // Interage com a página, elementos visíveis ou eventos do navegador.
        form.addEventListener('submit', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
            if (event.defaultPrevented || form.matches('[data-chat-form]') || form.closest('.jarvis-admin') || form.closest('[data-support-root]')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const submitter = form.querySelector('button[type="submit"]:focus, button[type="submit"]:last-of-type'); // Declara variável JavaScript submitter para reutilizar valor ou resultado.
            if (!submitter || submitter.dataset.loading === 'true') return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            submitter.dataset.loading = 'true'; // Atribui propriedade, resultado ou associação de chave e valor.
            submitter.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            submitter.dataset.originalText = submitter.textContent; // Atribui propriedade, resultado ou associação de chave e valor.
            submitter.textContent = translate('Processando...'); // Atribui propriedade, resultado ou associação de chave e valor.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Busca local sem enviar uma nova requisição a cada tecla.
    const searchInput = document.querySelector('.busca input[type="search"]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const filterButton = document.querySelector('[data-toggle-filters]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const filterMenu = document.querySelector('[data-filter-menu]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const resetFiltersButton = document.querySelector('[data-reset-filters]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const resultLive = document.querySelector('[data-visible-results]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const totalCount = resultLive?.parentElement?.querySelector('.result-count'); // Declara variável JavaScript totalCount para reutilizar valor ou resultado.
    const filterSelect = document.querySelector('[data-card-filter]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const candidateListSearch = searchInput?.hasAttribute('data-candidate-list-search') === true; // Declara variável JavaScript candidateListSearch para reutilizar valor ou resultado.
    const globalEducationFilter = document.querySelector('[data-candidate-global-education]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const globalCurriculumFilter = document.querySelector('[data-candidate-global-curriculum]'); // Interage com a página, elementos visíveis ou eventos do navegador.
    const candidatePanels = [...document.querySelectorAll('.candidate-vacancy-panel')]; // Interage com a página, elementos visíveis ou eventos do navegador.
    const searchEmptyState = detailCards.length // Declara variável JavaScript searchEmptyState para reutilizar valor ou resultado.
        ? document.createElement('p') // Interage com a página, elementos visíveis ou eventos do navegador.
        : null; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    if (searchEmptyState) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        searchEmptyState.className = 'empty-state search-empty-state'; // Atribui propriedade, resultado ou associação de chave e valor.
        searchEmptyState.setAttribute('role', 'status'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        searchEmptyState.setAttribute('aria-live', 'polite'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        searchEmptyState.textContent = translate('Nenhum resultado encontrado.'); // Atribui propriedade, resultado ou associação de chave e valor.
        searchEmptyState.hidden = true; // Atribui propriedade, resultado ou associação de chave e valor.
        (candidatePanels[0] || detailCards[0]).before(searchEmptyState); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const normalizeSearch = (value) => String(value || '').trim().toLocaleLowerCase(interfaceLocale) // Declara variável JavaScript normalizeSearch para reutilizar valor ou resultado.
        .normalize('NFD').replace(/[\u0300-\u036f]/g, ''); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const splitCandidateFilterItems = (value) => String(value || '') // Declara variável JavaScript splitCandidateFilterItems para reutilizar valor ou resultado.
        .split(/[\r\n,;|]+/).map((item) => item.trim()).filter(Boolean); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const cardTags = (card) => String(card.dataset.detailTags || '') // Declara variável JavaScript cardTags para reutilizar valor ou resultado.
        .split('|').map((tag) => tag.trim()).filter(Boolean); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const filterTags = (card) => card.hasAttribute('data-filter-tags') // Declara variável JavaScript filterTags para reutilizar valor ou resultado.
        ? String(card.dataset.filterTags || '').split('|').map((tag) => tag.trim()).filter(Boolean) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        : cardTags(card); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const uniqueNormalized = (items) => [...new Map(items.map((item) => [normalizeSearch(item), item])).values()]; // Declara variável JavaScript uniqueNormalized para reutilizar valor ou resultado.
    const updateCardVisibility = () => { // Declara variável JavaScript updateCardVisibility para reutilizar valor ou resultado.
        /* Compara o termo com texto visível e metadados do card, além da categoria selecionada.
         * A busca é local: não faz uma requisição a cada tecla nem altera dados armazenados. */
        const term = normalizeSearch(searchInput?.value); // Declara variável JavaScript term para reutilizar valor ou resultado.
        const activeFilter = filterSelect?.value || ''; // Declara variável JavaScript activeFilter para reutilizar valor ou resultado.
        const globalCurriculumTerm = normalizeSearch(globalCurriculumFilter?.value); // Declara variável JavaScript globalCurriculumTerm para reutilizar valor ou resultado.
        const globalEducation = normalizeSearch(globalEducationFilter?.value); // Declara variável JavaScript globalEducation para reutilizar valor ou resultado.
        const hasGlobalCandidateFilters = candidateListSearch // Declara variável JavaScript hasGlobalCandidateFilters para reutilizar valor ou resultado.
            && (term !== '' || activeFilter !== '' || globalCurriculumTerm !== '' || globalEducation !== ''); // Continua a expressão lógica, encadeamento ou associação do comando anterior.

        detailCards.forEach((card) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const searchableContent = [ // Declara variável JavaScript searchableContent para reutilizar valor ou resultado.
                card.textContent, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.detailName, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.detailSummary, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.detailRole, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.detailTags, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.detailExperience, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.candidateNameEmail, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                card.dataset.candidateCurriculum, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            ].join(' '); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const candidateNameEmail = normalizeSearch(card.dataset.candidateNameEmail); // Declara variável JavaScript candidateNameEmail para reutilizar valor ou resultado.
            const normalizedSearchableContent = normalizeSearch(searchableContent); // Declara variável JavaScript normalizedSearchableContent para reutilizar valor ou resultado.
            const matchesSearch = term === '' || (candidateListSearch // Declara variável JavaScript matchesSearch para reutilizar valor ou resultado.
                ? candidateNameEmail.includes(term) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : normalizedSearchableContent.includes(term)); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const matchesFilter = activeFilter === '' || filterTags(card).some((tag) => normalizeSearch(tag) === normalizeSearch(activeFilter)); // Declara variável JavaScript matchesFilter para reutilizar valor ou resultado.
            const matchesGlobalCurriculum = globalCurriculumTerm === '' // Declara variável JavaScript matchesGlobalCurriculum para reutilizar valor ou resultado.
                || normalizeSearch(card.dataset.candidateCurriculum).includes(globalCurriculumTerm); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const matchesGlobalEducation = globalEducation === '' // Declara variável JavaScript matchesGlobalEducation para reutilizar valor ou resultado.
                || normalizeSearch(card.dataset.candidateEducation) === globalEducation; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const panel = card.closest('.candidate-vacancy-panel'); // Declara variável JavaScript panel para reutilizar valor ou resultado.
            const candidateTerm = normalizeSearch(panel?.querySelector('[data-candidate-search]')?.value); // Declara variável JavaScript candidateTerm para reutilizar valor ou resultado.
            const education = normalizeSearch(panel?.querySelector('[data-candidate-education]')?.value); // Declara variável JavaScript education para reutilizar valor ou resultado.
            const matchesCandidateSearch = candidateTerm === '' // Declara variável JavaScript matchesCandidateSearch para reutilizar valor ou resultado.
                || candidateNameEmail.includes(candidateTerm); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const matchesEducation = education === '' // Declara variável JavaScript matchesEducation para reutilizar valor ou resultado.
                || normalizeSearch(card.dataset.candidateEducation) === education; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const course = normalizeSearch(panel?.querySelector('[data-candidate-course]')?.value); // Declara variável JavaScript course para reutilizar valor ou resultado.
            const skill = normalizeSearch(panel?.querySelector('[data-candidate-skill]')?.value); // Declara variável JavaScript skill para reutilizar valor ou resultado.
            const experience = normalizeSearch(panel?.querySelector('[data-candidate-experience]')?.value); // Declara variável JavaScript experience para reutilizar valor ou resultado.
            const matchesCourse = course === '' // Declara variável JavaScript matchesCourse para reutilizar valor ou resultado.
                || splitCandidateFilterItems(card.dataset.candidateCourses).some((item) => normalizeSearch(item) === course); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const matchesSkill = skill === '' // Declara variável JavaScript matchesSkill para reutilizar valor ou resultado.
                || splitCandidateFilterItems(card.dataset.candidateSkills).some((item) => normalizeSearch(item) === skill); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const matchesExperience = experience === '' // Declara variável JavaScript matchesExperience para reutilizar valor ou resultado.
                || splitCandidateFilterItems(card.dataset.candidateExperiences).some((item) => normalizeSearch(item) === experience); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            card.hidden = !matchesSearch || !matchesFilter // Atribui propriedade, resultado ou associação de chave e valor.
                || !matchesGlobalCurriculum || !matchesGlobalEducation // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || !matchesCandidateSearch || !matchesEducation // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                || !matchesCourse || !matchesSkill || !matchesExperience; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        if (detailCards.some((card) => card.hidden && card.classList.contains('selecionado'))) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            clearDetail(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            detailPanel?.classList.remove('mobile-detail-open'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            detailPanel?.removeAttribute('role'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            detailPanel?.removeAttribute('aria-modal'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        const hasActiveSearch = hasGlobalCandidateFilters || (!candidateListSearch && (term !== '' || activeFilter !== '')); // Declara variável JavaScript hasActiveSearch para reutilizar valor ou resultado.
        const hasVisibleCards = detailCards.some((card) => !card.hidden); // Declara variável JavaScript hasVisibleCards para reutilizar valor ou resultado.
        const visibleCardCount = detailCards.filter((card) => !card.hidden).length; // Declara variável JavaScript visibleCardCount para reutilizar valor ou resultado.
        const localCandidateFilterActive = candidatePanels.some((panel) => [...panel.querySelectorAll('[data-candidate-search], [data-candidate-education], [data-candidate-course], [data-candidate-skill], [data-candidate-experience]')].some((field) => String(field.value || '').trim() !== '')); // Declara variável JavaScript localCandidateFilterActive para reutilizar valor ou resultado.
        const anyFilterActive = term !== '' || activeFilter !== '' || globalCurriculumTerm !== '' || globalEducation !== '' || localCandidateFilterActive; // Declara variável JavaScript anyFilterActive para reutilizar valor ou resultado.
        if (resetFiltersButton) resetFiltersButton.disabled = !anyFilterActive; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (resultLive) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            const lang = document.documentElement.lang; // Interage com a página, elementos visíveis ou eventos do navegador.
            const word = lang === 'en' ? (visibleCardCount === 1 ? 'result' : 'results') : (visibleCardCount === 1 ? 'resultado' : 'resultados'); // Declara variável JavaScript word para reutilizar valor ou resultado.
            resultLive.textContent = anyFilterActive ? visibleCardCount + ' ' + word : ''; // Atribui propriedade, resultado ou associação de chave e valor.
            if (totalCount) totalCount.style.display = anyFilterActive ? 'none' : ''; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (searchEmptyState) searchEmptyState.hidden = !hasActiveSearch || hasVisibleCards; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        candidatePanels.forEach((panel) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const candidateCards = [...panel.querySelectorAll('.item-card[data-candidate-name-email]')]; // Declara variável JavaScript candidateCards para reutilizar valor ou resultado.
            const localSearch = normalizeSearch(panel.querySelector('[data-candidate-search]')?.value); // Declara variável JavaScript localSearch para reutilizar valor ou resultado.
            const education = normalizeSearch(panel.querySelector('[data-candidate-education]')?.value); // Declara variável JavaScript education para reutilizar valor ou resultado.
            const course = normalizeSearch(panel.querySelector('[data-candidate-course]')?.value); // Declara variável JavaScript course para reutilizar valor ou resultado.
            const skill = normalizeSearch(panel.querySelector('[data-candidate-skill]')?.value); // Declara variável JavaScript skill para reutilizar valor ou resultado.
            const experience = normalizeSearch(panel.querySelector('[data-candidate-experience]')?.value); // Declara variável JavaScript experience para reutilizar valor ou resultado.
            const hasLocalFilter = localSearch !== '' || education !== '' // Declara variável JavaScript hasLocalFilter para reutilizar valor ou resultado.
                || course !== '' || skill !== '' || experience !== ''; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const hasVisibleCandidates = candidateCards.some((card) => !card.hidden); // Declara variável JavaScript hasVisibleCandidates para reutilizar valor ou resultado.
            const emptyState = panel.querySelector('[data-candidate-filter-empty]'); // Declara variável JavaScript emptyState para reutilizar valor ou resultado.
            if (emptyState) emptyState.hidden = !hasLocalFilter || hasVisibleCandidates; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            if (hasGlobalCandidateFilters) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                if (!Object.prototype.hasOwnProperty.call(panel.dataset, 'filterPreviousOpen')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                    panel.dataset.filterPreviousOpen = String(panel.open); // Atribui propriedade, resultado ou associação de chave e valor.
                } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
                panel.open = hasVisibleCandidates; // Atribui propriedade, resultado ou associação de chave e valor.
            } else if (Object.prototype.hasOwnProperty.call(panel.dataset, 'filterPreviousOpen')) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                panel.open = panel.dataset.filterPreviousOpen === 'true'; // Atribui propriedade, resultado ou associação de chave e valor.
                delete panel.dataset.filterPreviousOpen; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    candidatePanels.forEach((panel) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        panel.querySelectorAll('input[data-candidate-search]') // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            .forEach((input) => input.addEventListener('input', updateCardVisibility)); // Registra callback para responder a uma interação ou evento do navegador.
        const candidateCards = [...panel.querySelectorAll('.item-card[data-candidate-name-email]')]; // Declara variável JavaScript candidateCards para reutilizar valor ou resultado.
        const filterDefinitions = [ // Declara variável JavaScript filterDefinitions para reutilizar valor ou resultado.
            { selector: '[data-candidate-course]', attribute: 'candidateCourses', emptyLabel: 'Todos os cursos' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            { selector: '[data-candidate-skill]', attribute: 'candidateSkills', emptyLabel: 'Todas as habilidades' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            { selector: '[data-candidate-experience]', attribute: 'candidateExperiences', emptyLabel: 'Todas as experiências' }, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        ]; // Finaliza expressão, lista, função ou bloco sintático.

        filterDefinitions.forEach(({ selector, attribute, emptyLabel }) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            const select = panel.querySelector(selector); // Declara variável JavaScript select para reutilizar valor ou resultado.
            if (!select) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

            const items = uniqueNormalized(candidateCards.flatMap((card) => splitCandidateFilterItems(card.dataset[attribute]))) // Declara variável JavaScript items para reutilizar valor ou resultado.
                .sort((first, second) => first.localeCompare(second, interfaceLocale)); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            const defaultOption = document.createElement('option'); // Interage com a página, elementos visíveis ou eventos do navegador.
            defaultOption.value = ''; // Atribui propriedade, resultado ou associação de chave e valor.
            defaultOption.textContent = emptyLabel; // Atribui propriedade, resultado ou associação de chave e valor.
            select.replaceChildren(defaultOption, ...items.map((item) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                const option = document.createElement('option'); // Interage com a página, elementos visíveis ou eventos do navegador.
                option.value = item; // Atribui propriedade, resultado ou associação de chave e valor.
                option.textContent = item; // Atribui propriedade, resultado ou associação de chave e valor.
                return option; // Retorna ou produz resultado da função, conforme a expressão informada.
            })); // Finaliza expressão, lista, função ou bloco sintático.
            select.addEventListener('change', updateCardVisibility); // Registra callback para responder a uma interação ou evento do navegador.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        panel.querySelector('[data-candidate-education]')?.addEventListener('change', updateCardVisibility); // Registra callback para responder a uma interação ou evento do navegador.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (filterSelect) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        // Monta as opções de filtro com as tags existentes nos cartões renderizados.
        const tags = uniqueNormalized(detailCards.flatMap(filterTags)) // Declara variável JavaScript tags para reutilizar valor ou resultado.
            .filter((tag) => tag !== 'Candidatura') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            .sort((first, second) => first.localeCompare(second, 'pt-BR')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        const options = ['', ...tags].map((tag) => { // Declara variável JavaScript options para reutilizar valor ou resultado.
            const option = document.createElement('option'); // Interage com a página, elementos visíveis ou eventos do navegador.
            option.value = tag; // Atribui propriedade, resultado ou associação de chave e valor.
            option.textContent = translate(tag || 'Todos'); // Atribui propriedade, resultado ou associação de chave e valor.
            return option; // Retorna ou produz resultado da função, conforme a expressão informada.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        filterSelect.replaceChildren(...options); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        filterSelect.addEventListener('change', updateCardVisibility); // Registra callback para responder a uma interação ou evento do navegador.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (globalEducationFilter) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const educationLevels = [...new Set(detailCards // Declara variável JavaScript educationLevels para reutilizar valor ou resultado.
            .map((card) => card.dataset.candidateEducation?.trim()) // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            .filter(Boolean))] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            .sort((first, second) => first.localeCompare(second, 'pt-BR')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        const options = educationLevels.map((education) => { // Declara variável JavaScript options para reutilizar valor ou resultado.
            const option = document.createElement('option'); // Interage com a página, elementos visíveis ou eventos do navegador.
            option.value = education; // Atribui propriedade, resultado ou associação de chave e valor.
            option.textContent = education; // Atribui propriedade, resultado ou associação de chave e valor.
            return option; // Retorna ou produz resultado da função, conforme a expressão informada.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        globalEducationFilter.append(...options); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        globalEducationFilter.addEventListener('change', updateCardVisibility); // Registra callback para responder a uma interação ou evento do navegador.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    globalCurriculumFilter?.addEventListener('input', updateCardVisibility); // Registra callback para responder a uma interação ou evento do navegador.
    const setFilterMenuOpen = (open) => { // Declara variável JavaScript setFilterMenuOpen para reutilizar valor ou resultado.
        if (!filterMenu || !filterButton) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        filterMenu.hidden = !open; // Atribui propriedade, resultado ou associação de chave e valor.
        filterButton.setAttribute('aria-expanded', String(open)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    filterButton?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        setFilterMenuOpen(Boolean(filterMenu?.hidden)); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    document.addEventListener('keydown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (event.key !== 'Escape' || !filterMenu || filterMenu.hidden) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        setFilterMenuOpen(false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        filterButton?.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    document.addEventListener('pointerdown', (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        if (!filterMenu || filterMenu.hidden) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (event.target instanceof Node && !filterMenu.contains(event.target) && !filterButton?.contains(event.target)) setFilterMenuOpen(false); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    resetFiltersButton?.addEventListener('click', () => { // Registra callback para responder a uma interação ou evento do navegador.
        for (const field of [searchInput, filterSelect, globalEducationFilter, globalCurriculumFilter]) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            if (field) field.value = ''; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        for (const panel of candidatePanels) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
            panel.querySelectorAll('[data-candidate-search], [data-candidate-education], [data-candidate-course], [data-candidate-skill], [data-candidate-experience]').forEach((field) => { field.value = ''; }); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        updateCardVisibility(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        setFilterMenuOpen(false); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        searchInput?.focus(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    searchInput?.addEventListener('input', updateCardVisibility); // Registra callback para responder a uma interação ou evento do navegador.
    updateCardVisibility(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    document.querySelector('.busca')?.addEventListener('submit', (event) => event.preventDefault()); // Registra callback para responder a uma interação ou evento do navegador.

    // Palavra animada da página institucional.
    if (rotatingWord) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const words = document.documentElement.lang === 'en' // Interage com a página, elementos visíveis ou eventos do navegador.
            ? ['future', 'world', 'universe', 'progress', 'market', 'tomorrow'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : document.documentElement.lang === 'es' // Interage com a página, elementos visíveis ou eventos do navegador.
                ? ['futuro', 'mundo', 'universo', 'progreso', 'mercado', 'mañana'] // Continua a expressão lógica, encadeamento ou associação do comando anterior.
                : ['futuro', 'mundo', 'universo', 'avanço', 'mercado', 'amanhã']; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        let currentWord = 0; // Declara variável JavaScript currentWord para reutilizar valor ou resultado.
        let changing = false; // Declara variável JavaScript changing para reutilizar valor ou resultado.

        const showWord = (word, entering = false) => { // Declara variável JavaScript showWord para reutilizar valor ou resultado.
            rotatingWord.replaceChildren(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            [...word].forEach((character, index) => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                const letter = document.createElement('span'); // Interage com a página, elementos visíveis ou eventos do navegador.
                const distance = index - (word.length - 1) / 2; // Declara variável JavaScript distance para reutilizar valor ou resultado.
                letter.className = 'palavra-letra'; // Atribui propriedade, resultado ou associação de chave e valor.
                letter.textContent = character; // Atribui propriedade, resultado ou associação de chave e valor.
                letter.style.setProperty('--rotacao', `${distance * 12}deg`); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                letter.style.setProperty('--queda', `${28 + (index % 3) * 7}px`); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                letter.style.setProperty('--atraso', `${index * 38}ms`); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                if (entering) letter.classList.add('entrando'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                rotatingWord.appendChild(letter); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

            if (entering) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                requestAnimationFrame(() => requestAnimationFrame(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                    rotatingWord.querySelectorAll('.palavra-letra').forEach((letter) => letter.classList.remove('entrando')); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                })); // Finaliza expressão, lista, função ou bloco sintático.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

        showWord(words[currentWord]); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

        window.setInterval(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
            if (changing) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            changing = true; // Atribui propriedade, resultado ou associação de chave e valor.
            rotatingWord.querySelectorAll('.palavra-letra').forEach((letter) => letter.classList.add('saindo')); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            window.setTimeout(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
                currentWord = (currentWord + 1) % words.length; // Atribui propriedade, resultado ou associação de chave e valor.
                showWord(words[currentWord], true); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
                changing = false; // Atribui propriedade, resultado ou associação de chave e valor.
            }, 800); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }, 3000); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const url = new URL(window.location.href); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (url.searchParams.get('configuracoes') === '1' && settingsModal?.showModal) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        settingsModal.showModal(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        url.searchParams.delete('configuracoes'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        window.history.replaceState(null, '', `${url.pathname}${url.search}${url.hash}`); // Interage com a página, elementos visíveis ou eventos do navegador.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    if (new URLSearchParams(window.location.search).get('perfil') === 'meu' && profileModal?.showModal) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        profileModal.showModal(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
})(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
