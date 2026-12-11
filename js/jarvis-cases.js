/* JARVIS: atendimento e denúncias exclusivamente pelo chat do administrador. */
(() => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
  function init({root, api, addMessage, chatActionCard, actionButton}) { // Declara função/método init, com seus parâmetros e comportamento.
    const endpoint = root.dataset.cases || 'api/jarvis/cases.php'; // Declara variável JavaScript endpoint para reutilizar valor ou resultado.
    let activeCase = null; // Declara variável JavaScript activeCase para reutilizar valor ou resultado.
    let currentConsent = null; // Declara variável JavaScript currentConsent para reutilizar valor ou resultado.
    let currentDraft = null; // Declara variável JavaScript currentDraft para reutilizar valor ou resultado.

    function node(tag, text, className = '') { // Declara função/método node, com seus parâmetros e comportamento.
      const el = document.createElement(tag); // Interage com a página, elementos visíveis ou eventos do navegador.
      if (text !== undefined) el.textContent = String(text); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (className) el.className = className; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return el; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // O interpretador local retorna uma intenção estruturada, sem SQL ou chamadas à IA.
    function route(value) { // Declara função/método route, com seus parâmetros e comportamento.
      return window.DevInJarvisIntents?.classify(value, {activeCase}) || null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    function matches(value) { // Declara função/método matches, com seus parâmetros e comportamento.
      return route(value) !== null; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // "Minha jurisdição" significa os chamados atribuídos ao ADM, não a permissão RBAC.
    function scopeFilter(value) { // Declara função/método scopeFilter, com seus parâmetros e comportamento.
      return route(value)?.filter || 'all'; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    async function listing(original, requestedFilter = null, intent = {}) { // Declara função/método listing, com seus parâmetros e comportamento.
      activeCase = null; // Atribui propriedade, resultado ou associação de chave e valor.
      currentConsent = null; // Atribui propriedade, resultado ou associação de chave e valor.
      currentDraft = null; // Atribui propriedade, resultado ou associação de chave e valor.
      root.classList.remove('is-case-focused'); // Continua expressão ou bloco pertencente a função listing.
      const filter = requestedFilter || scopeFilter(original); // Declara variável JavaScript filter para reutilizar valor ou resultado.
      const filtered = intent.status !== undefined && (filter === 'mine' || filter === 'support'); // Declara variável JavaScript filtered para reutilizar valor ou resultado.
      const statusLabels = {aberto:'abertos',fechado:'fechados',respondido:'respondidos'}; // Declara variável JavaScript statusLabels para reutilizar valor ou resultado.
      if (filtered && !Object.hasOwn(statusLabels, intent.status)) throw new Error('Status de suporte não reconhecido.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const response = await api(endpoint + '?action=list&scope=' + (filter === 'mine' ? 'mine' : 'all') // Declara variável JavaScript response para reutilizar valor ou resultado.
        + (filtered ? '&status=' + encodeURIComponent(intent.status) + '&count_only=' + (intent.countOnly ? '1' : '0') : '')); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      if (filtered && !Number.isInteger(response.total)) throw new Error('Contagem de chamados por status indisponível.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      const statusHeading = filtered ? 'Chamados ' + statusLabels[intent.status] + (filter === 'mine' ? ' sob sua responsabilidade' : ' de suporte') + ': ' + response.total + '.' : ''; // Declara variável JavaScript statusHeading para reutilizar valor ou resultado.
      if (filtered && intent.countOnly) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', statusHeading, {source:'local'}); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Declara variável JavaScript response para reutilizar valor ou resultado.
      const records = (response.cases || []).filter(item => // Declara variável JavaScript records para reutilizar valor ou resultado.
        filter === 'all' || filter === 'mine' || (filter === 'support' ? item.type === 'support' : item.type !== 'support')); // Atribui propriedade, resultado ou associação de chave e valor.
      const heading = filtered ? statusHeading + (response.total > records.length ? ' Exibindo até 75 chamados.' : '') : filter === 'mine' // Declara variável JavaScript heading para reutilizar valor ou resultado.
        ? (records.length ? 'Chamados sob sua responsabilidade: ' + records.length + '.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'Você ainda não representa nenhum chamado. Escolha um na fila compartilhada e assuma o atendimento.') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        : (records.length ? 'Casos disponíveis: ' + records.length + '. O suporte é compartilhado e possui representantes individuais.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            : 'Nenhum caso disponível nessa consulta.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      const card = chatActionCard(heading); // Declara variável JavaScript card para reutilizar valor ou resultado.
      const list = node('div', '', 'jarvis-admin__case-list'); // Declara variável JavaScript list para reutilizar valor ou resultado.
      card.append(list); // Continua expressão ou bloco pertencente a função listing.
      for (const item of records.slice(0, 75)) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        const container = node('article', '', 'jarvis-admin__case-item'); // Declara variável JavaScript container para reutilizar valor ou resultado.
        container.append(node('strong', item.title)); // Continua expressão ou bloco pertencente a função listing.
        container.append(node('small', item.status + ' · ' + (item.date || ''))); // Continua expressão ou bloco pertencente a função listing.
        if (item.type === 'support') container.append(node('small', // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          item.assigned_admin_id ? (item.assigned_to_me ? 'Representante: você' // Continua expressão ou bloco pertencente a função listing.
            : 'Representante: ADM #' + item.assigned_admin_id) : 'Aguardando representante')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        container.append(node('p', String(item.preview || '').slice(0, 180))); // Continua expressão ou bloco pertencente a função listing.
        const select = actionButton('Selecionar caso #' + item.id, async button => { // Declara variável JavaScript select para reutilizar valor ou resultado.
          button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
          try { await selectCase(item.type, Number(item.id)); } // Inicia bloco de operação com tratamento de possíveis falhas.
          catch (error) { addMessage('assistant', 'Não foi possível abrir o caso: ' + error.message); } // Captura exceção ou erro para tratar a falha de execução.
          finally { button.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        container.append(select); // Continua expressão ou bloco pertencente a função listing.
        list.append(container); // Continua expressão ou bloco pertencente a função listing.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (response.unavailable?.length) card.append(node('small', response.unavailable.join(' '))); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    async function analyze(type, id, consent, question, draft, button) { // Declara função/método analyze, com seus parâmetros e comportamento.
      if (!consent?.checked) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', 'Antes de pedir análise por IA, marque a autorização de compartilhamento no cartão do caso. O contexto pode conter dados pessoais que o filtro não identificou.'); // Continua expressão ou bloco pertencente a função analyze.
        consent?.focus(); // Continua expressão ou bloco pertencente a função analyze.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const result = await api(endpoint, { // Declara variável JavaScript result para reutilizar valor ou resultado.
          action: draft ? 'draft' : 'analyze', type, id, // Continua expressão ou bloco pertencente a função analyze.
          question: String(question || '').slice(0, 450), consent: true // Continua expressão ou bloco pertencente a função analyze.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        if (!activeCase || activeCase.type !== type || activeCase.id !== id) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const label = draft ? 'Parecer sugerido pelo JARVIS (ainda NÃO enviado):\n\n' // Declara variável JavaScript label para reutilizar valor ou resultado.
          : 'Análise do JARVIS, sujeita à verificação do ADM:\n\n'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        addMessage('assistant', label + result.reply, {model: result.model}); // Continua expressão ou bloco pertencente a função analyze.
        if (draft && currentDraft) currentDraft.value = String(result.reply).slice(0, 3000); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'JARVIS: ' + error.message); // Continua expressão ou bloco pertencente a função analyze.
      } finally { button.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    async function vision(selected, fileInput, consent, button) { // Declara função/método vision, com seus parâmetros e comportamento.
      if (!consent.checked) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', 'Autorize o envio da imagem ao provedor de IA. Prints podem conter dados pessoais.'); // Continua expressão ou bloco pertencente a função vision.
        consent.focus(); // Continua expressão ou bloco pertencente a função vision.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      const file = fileInput.files[0] || null; // Declara variável JavaScript file para reutilizar valor ou resultado.
      if (!file && !(selected.type === 'support' && selected.has_attachment)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', 'Anexe um print PNG/JPG/WebP de até 4 MB para analisar.'); // Continua expressão ou bloco pertencente a função vision.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (file && (file.size > 4 * 1024 * 1024 || !['image/png','image/jpeg','image/webp'].includes(file.type))) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', 'Envie uma imagem PNG/JPG/WebP de até 4 MB.'); // Continua expressão ou bloco pertencente a função vision.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      const form = new FormData(); // Declara variável JavaScript form para reutilizar valor ou resultado.
      form.set('action', 'vision'); // Continua expressão ou bloco pertencente a função vision.
      form.set('type', selected.type); // Continua expressão ou bloco pertencente a função vision.
      form.set('id', String(selected.id)); // Continua expressão ou bloco pertencente a função vision.
      form.set('consent', '1'); // Continua expressão ou bloco pertencente a função vision.
      if (file) form.set('image', file, file.name); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const resp = await fetch(new URL(endpoint, location.href), { // Inicia solicitação HTTP assíncrona a um endereço configurado.
          method:'POST', cache:'no-store', credentials:'same-origin', // Continua expressão ou bloco pertencente a função vision.
          headers:{'X-CSRF-Token': root.dataset.csrf}, body:form, // Continua expressão ou bloco pertencente a função vision.
          redirect:'error' // Continua expressão ou bloco pertencente a função vision.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const result = await resp.json().catch(() => null); // Captura exceção ou erro para tratar a falha de execução.
        if (!resp.ok || !result?.success) throw new Error(result?.message || 'Erro ao analisar a imagem.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (activeCase && activeCase.type === selected.type && activeCase.id === selected.id) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          addMessage('assistant', 'Leitura orientativa do print (revisar manualmente):\n\n' + result.reply, // Continua expressão ou bloco pertencente a função vision.
            {model: result.model}); // Continua expressão ou bloco pertencente a função vision.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Falha na leitura do print: ' + error.message); // Continua expressão ou bloco pertencente a função vision.
      } finally { button.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    async function prepare(selected, textInput, verdictInput, button) { // Declara função/método prepare, com seus parâmetros e comportamento.
      const body = textInput.value.trim(); // Declara variável JavaScript body para reutilizar valor ou resultado.
      if (body.length < 5 || body.length > 3000) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', 'Escreva um parecer ou resposta de 5 a 3.000 caracteres.'); // Continua expressão ou bloco pertencente a função prepare.
        textInput.focus(); // Continua expressão ou bloco pertencente a função prepare.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      const verdict = verdictInput?.value || 'reply'; // Declara variável JavaScript verdict para reutilizar valor ou resultado.
      button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
      try { // Inicia bloco de operação com tratamento de possíveis falhas.
        const proposal = await api(endpoint, { // Declara variável JavaScript proposal para reutilizar valor ou resultado.
          action:'prepare', type:selected.type, id:selected.id, body, verdict // Continua expressão ou bloco pertencente a função prepare.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const preview = proposal.preview; // Declara variável JavaScript preview para reutilizar valor ou resultado.
        const risk = verdict === 'excluir' // Declara variável JavaScript risk para reutilizar valor ou resultado.
          ? '\nATENÇÃO: confirmar removerá a vaga ou perfil da plataforma.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
          : (selected.type === 'support' ? '\nO usuário receberá uma resposta oficial.' : '\nA denúncia será concluída.'); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        const text = 'Prévia do caso #' + preview.id + '\nDecisão: ' + preview.verdict // Declara variável JavaScript text para reutilizar valor ou resultado.
          + '\n\n' + preview.body + risk; // Continua expressão ou bloco pertencente a função prepare.
        const card = chatActionCard(text); // Declara variável JavaScript card para reutilizar valor ou resultado.
        const controls = node('div', '', 'jarvis-admin__tool-actions'); // Declara variável JavaScript controls para reutilizar valor ou resultado.
        const cancel = actionButton('Cancelar', async () => { // Declara variável JavaScript cancel para reutilizar valor ou resultado.
          controls.remove(); // Continua expressão ou bloco pertencente a função prepare.
          addMessage('assistant', 'Prévia cancelada. Nada foi executado.'); // Continua expressão ou bloco pertencente a função prepare.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const approve = actionButton('Confirmar ação como ADM', async btn => { // Declara variável JavaScript approve para reutilizar valor ou resultado.
          if (!activeCase || activeCase.type !== selected.type || activeCase.id !== selected.id) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            addMessage('assistant', 'Caso selecionado mudou. Refaça a prévia.'); // Continua expressão ou bloco pertencente a função prepare.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
          } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          if (!window.confirm('Confirme o caso #' + selected.id + ', a decisão e o texto exibido. ' + risk)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          const approval = window.prompt('Para concluir, digite ' + proposal.approval + ':'); // Interage com a página, elementos visíveis ou eventos do navegador.
          if (approval !== proposal.approval) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            addMessage('assistant', 'Confirmação cancelada. Nenhuma alteração realizada.'); // Continua expressão ou bloco pertencente a função prepare.
            return; // Retorna ou produz resultado da função, conforme a expressão informada.
          } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          btn.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
          try { // Inicia bloco de operação com tratamento de possíveis falhas.
            const result = await api(endpoint, {action:'confirm', // Declara variável JavaScript result para reutilizar valor ou resultado.
              confirmation:proposal.confirmation, approval}); // Continua expressão ou bloco pertencente a função prepare.
            addMessage('assistant', result.message + ' Caso #' + selected.id); // Continua expressão ou bloco pertencente a função prepare.
            controls.remove(); // Continua expressão ou bloco pertencente a função prepare.
            await selectCase(selected.type, selected.id); // Continua expressão ou bloco pertencente a função prepare.
          } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            addMessage('assistant', 'Não foi possível concluir: ' + error.message); // Continua expressão ou bloco pertencente a função prepare.
          } finally { btn.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        controls.append(cancel, approve); // Continua expressão ou bloco pertencente a função prepare.
        card.append(controls); // Continua expressão ou bloco pertencente a função prepare.
      } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
        addMessage('assistant', 'Falha ao preparar a decisão: ' + error.message); // Continua expressão ou bloco pertencente a função prepare.
      } finally { button.disabled = false; } // Declara limpeza ou finalização executada ao encerrar a tentativa.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    async function selectCase(type, id) { // Declara função/método selectCase, com seus parâmetros e comportamento.
      const result = await api(endpoint + '?action=detail&type=' + encodeURIComponent(type) + '&id=' + id); // Declara variável JavaScript result para reutilizar valor ou resultado.
      const selected = result.case; // Declara variável JavaScript selected para reutilizar valor ou resultado.
      if (!selected) throw new Error('Caso não retornado pela API.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      activeCase = selected; // Atribui propriedade, resultado ou associação de chave e valor.
      root.classList.add('is-case-focused'); // Continua expressão ou bloco pertencente a função selectCase.
      const card = chatActionCard('Caso selecionado: ' + selected.title // Declara variável JavaScript card para reutilizar valor ou resultado.
        + '\nEstado: ' + selected.status + '\nCategoria: ' + selected.category // Continua expressão ou bloco pertencente a função selectCase.
        + '\n\nRelato:\n' + selected.description // Continua expressão ou bloco pertencente a função selectCase.
        + (selected.previous_replies?.length ? '\n\nRespostas anteriores:\n' // Continua expressão ou bloco pertencente a função selectCase.
          + selected.previous_replies.join('\n---\n') : '')); // Continua expressão ou bloco pertencente a função selectCase.
      if (selected.type === 'support') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const owner = selected.assigned_admin_id || null; // Declara variável JavaScript owner para reutilizar valor ou resultado.
        card.append(node('p', owner // Continua expressão ou bloco pertencente a função selectCase.
          ? (selected.assigned_to_me ? 'Você é o representante deste chamado.' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
              : 'Este chamado é representado pelo ADM #' + owner + '.') // Continua a expressão lógica, encadeamento ou associação do comando anterior.
          : 'Sem representante: você pode assumir o atendimento.', 'jarvis-admin__case-note')); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        if (selected.status !== 'fechado') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          const assignment = owner === null ? 'claim' : (selected.assigned_to_me ? 'release' : 'takeover'); // Declara variável JavaScript assignment para reutilizar valor ou resultado.
          const caption = assignment === 'claim' ? 'Assumir suporte' // Declara variável JavaScript caption para reutilizar valor ou resultado.
            : assignment === 'release' ? 'Liberar atendimento' : 'Assumir de outro ADM'; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
          const choose = actionButton(caption, async button => { // Declara variável JavaScript choose para reutilizar valor ou resultado.
            if (assignment === 'takeover' && !window.confirm('Assumir este chamado do ADM #' + owner + '? A transferência ficará registrada.')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            if (assignment === 'release' && !window.confirm('Liberar este chamado para outro ADM?')) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
            try { // Inicia bloco de operação com tratamento de possíveis falhas.
              const result = await api(endpoint, { // Declara variável JavaScript result para reutilizar valor ou resultado.
                action:'assign', type:'support', id:selected.id, assignment_action:assignment // Continua expressão ou bloco pertencente a função selectCase.
              }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
              addMessage('assistant', result.message); // Continua expressão ou bloco pertencente a função selectCase.
              await selectCase('support', selected.id); // Continua expressão ou bloco pertencente a função selectCase.
            } catch(error) { // Captura exceção ou erro para tratar a falha de execução.
              addMessage('assistant', 'Não foi possível trocar o representante: ' + error.message); // Continua expressão ou bloco pertencente a função selectCase.
              button.disabled = false; // Atribui propriedade, resultado ou associação de chave e valor.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
          choose.classList.add('jarvis-admin__case-assignment'); // Continua expressão ou bloco pertencente a função selectCase.
          card.append(choose); // Continua expressão ou bloco pertencente a função selectCase.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (selected.has_attachment) card.append(node('p', // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        'Há anexo protegido neste chamado: ' + selected.attachment_name // Declara ou continua um valor literal usado pela instrução em andamento.
        + '. Prints podem ser analisados com autorização explícita.', 'jarvis-admin__case-note')); // Continua expressão ou bloco pertencente a função selectCase.
      if (!((selected.type === 'support' && selected.status !== 'fechado') // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        || (selected.type !== 'support' && selected.status === 'pendente'))) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        card.append(node('p', 'Caso concluído: consulta apenas de leitura.')); // Continua expressão ou bloco pertencente a função selectCase.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

      const box = node('section', '', 'jarvis-admin__case-editor'); // Declara variável JavaScript box para reutilizar valor ou resultado.
      const question = node('textarea', '', 'jarvis-admin__case-question'); // Declara variável JavaScript question para reutilizar valor ou resultado.
      question.placeholder = 'Pergunte ao JARVIS sobre esse caso (opcional)...'; // Atribui propriedade, resultado ou associação de chave e valor.
      question.maxLength = 450; // Atribui propriedade, resultado ou associação de chave e valor.
      question.rows = 2; // Atribui propriedade, resultado ou associação de chave e valor.
      question.setAttribute('aria-label', 'Pergunta de análise ao JARVIS'); // Continua expressão ou bloco pertencente a função selectCase.
      const consent = node('label', '', 'jarvis-admin__case-consent'); // Declara variável JavaScript consent para reutilizar valor ou resultado.
      const check = document.createElement('input'); // Interage com a página, elementos visíveis ou eventos do navegador.
      check.type = 'checkbox'; // Atribui propriedade, resultado ou associação de chave e valor.
      consent.append(check, node('span', // Continua expressão ou bloco pertencente a função selectCase.
        'Autorizo enviar o contexto reduzido para IA. A anonimização pode não remover todos os dados pessoais.')); // Declara ou continua um valor literal usado pela instrução em andamento.
      currentConsent = check; // Atribui propriedade, resultado ou associação de chave e valor.
      const options = node('div', '', 'jarvis-admin__case-buttons'); // Declara variável JavaScript options para reutilizar valor ou resultado.
      const analyzeButton = actionButton('Analisar com JARVIS', async button => // Declara variável JavaScript analyzeButton para reutilizar valor ou resultado.
        analyze(selected.type, selected.id, check, question.value, false, button)); // Continua expressão ou bloco pertencente a função selectCase.
      const draftButton = actionButton('Pedir parecer ao JARVIS', async button => // Declara variável JavaScript draftButton para reutilizar valor ou resultado.
        analyze(selected.type, selected.id, check, question.value, true, button)); // Continua expressão ou bloco pertencente a função selectCase.
      options.append(analyzeButton, draftButton); // Continua expressão ou bloco pertencente a função selectCase.
      const screenshot = document.createElement('input'); // Interage com a página, elementos visíveis ou eventos do navegador.
      screenshot.type = 'file'; // Atribui propriedade, resultado ou associação de chave e valor.
      screenshot.accept = 'image/png,image/jpeg,image/webp'; // Atribui propriedade, resultado ou associação de chave e valor.
      screenshot.className = 'jarvis-admin__case-file'; // Atribui propriedade, resultado ou associação de chave e valor.
      screenshot.setAttribute('aria-label', 'Selecionar print para análise pelo JARVIS'); // Continua expressão ou bloco pertencente a função selectCase.
      const visionButton = actionButton(selected.has_attachment // Declara variável JavaScript visionButton para reutilizar valor ou resultado.
        ? 'Analisar print do chamado ou arquivo selecionado' // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        : 'Analisar print selecionado', async button => vision(selected, screenshot, check, button)); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      options.append(screenshot, visionButton); // Continua expressão ou bloco pertencente a função selectCase.

      const heading = node('strong', 'Meu parecer / resposta (editável)'); // Declara variável JavaScript heading para reutilizar valor ou resultado.
      const draft = node('textarea', '', 'jarvis-admin__case-draft'); // Declara variável JavaScript draft para reutilizar valor ou resultado.
      draft.rows = 5; // Atribui propriedade, resultado ou associação de chave e valor.
      draft.maxLength = 3000; // Atribui propriedade, resultado ou associação de chave e valor.
      draft.placeholder = 'Escreva você mesmo ou use e revise a sugestão do JARVIS.'; // Atribui propriedade, resultado ou associação de chave e valor.
      draft.setAttribute('aria-label', 'Texto final a ser confirmado pelo ADM'); // Continua expressão ou bloco pertencente a função selectCase.
      currentDraft = draft; // Atribui propriedade, resultado ou associação de chave e valor.
      let verdict = null; // Declara variável JavaScript verdict para reutilizar valor ou resultado.
      if (selected.type !== 'support') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        verdict = document.createElement('select'); // Interage com a página, elementos visíveis ou eventos do navegador.
        verdict.setAttribute('aria-label', 'Veredito sobre a denúncia'); // Continua expressão ou bloco pertencente a função selectCase.
        for (const [value,label] of [['manter','Manter vaga/perfil'],['excluir','Excluir vaga/perfil (irreversível)']]) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
          const opt = document.createElement('option'); // Interage com a página, elementos visíveis ou eventos do navegador.
          opt.value=value;opt.textContent=label;verdict.append(opt); // Atribui propriedade, resultado ou associação de chave e valor.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      const controls = node('div', '', 'jarvis-admin__case-buttons'); // Declara variável JavaScript controls para reutilizar valor ou resultado.
      const prepareButton = actionButton(selected.type === 'support' // Declara variável JavaScript prepareButton para reutilizar valor ou resultado.
        ? 'Revisar e preparar resposta' : 'Revisar e preparar veredito', // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        async button => prepare(selected, draft, verdict, button)); // Prepara, parametriza ou executa operação SQL por interface do banco.
      controls.append(prepareButton); // Continua expressão ou bloco pertencente a função selectCase.
      box.append(question, consent, options, heading); // Continua expressão ou bloco pertencente a função selectCase.
      if (verdict) box.append(verdict); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      box.append(draft, controls); // Continua expressão ou bloco pertencente a função selectCase.
      card.append(box); // Continua expressão ou bloco pertencente a função selectCase.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    async function handle(value, authorizedReadIntent = null) { // Declara função/método handle, com seus parâmetros e comportamento.
      addMessage('user', value); // Continua expressão ou bloco pertencente a função handle.
      // O classificador semântico só fornece rótulos de consulta, nunca decisões.
      const intent = authorizedReadIntent || route(value); // Declara variável JavaScript intent para reutilizar valor ou resultado.
      if (!intent) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', 'Não identifiquei uma consulta de dados. Experimente perguntar por seus atendimentos, a fila de suporte, as denúncias ou os indicadores do DevIN.'); // Continua expressão ou bloco pertencente a função handle.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (intent.type === 'clarify') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        addMessage('assistant', intent.message); // Continua expressão ou bloco pertencente a função handle.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (intent.type === 'detail') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        await selectCase(intent.caseType, intent.id); // Continua expressão ou bloco pertencente a função handle.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (intent.type === 'list') return listing(value, intent.filter, intent); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (intent.type === 'overview') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!root.dataset.tools || root.dataset.toolsEnabled !== '1') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          addMessage('assistant', 'A consulta de indicadores está indisponível nesta sessão ADM.'); // Continua expressão ou bloco pertencente a função handle.
          return true; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
          const response = await api(root.dataset.tools + '?action=overview'); // Declara variável JavaScript response para reutilizar valor ou resultado.
          const totals = response.overview || {}; // Declara variável JavaScript totals para reutilizar valor ou resultado.
          const labels = [ // Declara variável JavaScript labels para reutilizar valor ou resultado.
            ['empresas', 'Empresas'], ['pessoas', 'Pessoas'], // Continua expressão ou bloco pertencente a função handle.
            ['vagas', 'Vagas'], ['candidaturas', 'Candidaturas'], // Continua expressão ou bloco pertencente a função handle.
            ['contratacoes', 'Contratações confirmadas'], // Continua expressão ou bloco pertencente a função handle.
            ['denuncias_pendentes', 'Denúncias pendentes'], // Continua expressão ou bloco pertencente a função handle.
            ['suporte_aberto', 'Chamados de suporte abertos'], // Continua expressão ou bloco pertencente a função handle.
          ]; // Finaliza expressão, lista, função ou bloco sintático.
          addMessage('assistant', 'Dados do DevIN (consulta direta ao MySQL):\n' // Continua expressão ou bloco pertencente a função handle.
            + labels.map(([key, label]) => label + ': ' // Continua expressão ou bloco pertencente a função handle.
              + (typeof totals[key] === 'number' ? new Intl.NumberFormat('pt-BR').format(totals[key]) : 'indisponível')).join('\n')); // Continua expressão ou bloco pertencente a função handle.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
          addMessage('assistant', 'Não foi possível consultar os indicadores: ' + error.message); // Continua expressão ou bloco pertencente a função handle.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (intent.type === 'analyze' && activeCase) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        if (!currentConsent?.checked) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          addMessage('assistant', 'Para pedir uma análise deste caso à IA, primeiro marque a autorização no cartão selecionado. Consultar os dados no banco não exige esse envio externo.'); // Continua expressão ou bloco pertencente a função handle.
          return true; // Retorna ou produz resultado da função, conforme a expressão informada.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        const disabledButton = actionButton('Consultando...', async () => {}); // Declara variável JavaScript disabledButton para reutilizar valor ou resultado.
        await analyze(activeCase.type, activeCase.id, currentConsent, value, intent.draft, disabledButton); // Continua expressão ou bloco pertencente a função handle.
        return true; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      addMessage('assistant', 'Escolha um caso da fila antes de solicitar uma análise.'); // Continua expressão ou bloco pertencente a função handle.
      return true; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    const reset = () => { activeCase = null; currentConsent = null; currentDraft = null; root.classList.remove('is-case-focused'); }; // Declara variável JavaScript reset para reutilizar valor ou resultado.
    return {matches,handle,reset}; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  window.DevInJarvisCases = {init}; // Interage com a página, elementos visíveis ou eventos do navegador.
})(); // Continua expressão ou bloco pertencente a função handle.
