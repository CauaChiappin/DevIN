/* Interpretação local de intenções administrativas, sem dependência de IA remota. */
(function (scope) { // Define função anônima usada como operação ou callback.
  'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.

  // A interpretação é deliberadamente restrita: nunca gera SQL, IDs ou ordens de mutação.
  function normalize(value) { // Declara função/método normalize, com seus parâmetros e comportamento.
    return String(value ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Retorna ou produz resultado da função, conforme a expressão informada.
      .toLowerCase().replace(/[^\p{L}\p{N}#]+/gu, ' ').replace(/\s+/g, ' ').trim(); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  function distance(a, b, maximum = 1) { // Declara função/método distance, com seus parâmetros e comportamento.
    if (Math.abs(a.length - b.length) > maximum) return maximum + 1; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    let previous = Array.from({length: b.length + 1}, (_, i) => i); // Declara variável JavaScript previous para reutilizar valor ou resultado.
    for (let i = 1; i <= a.length; i++) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
      const current = [i]; // Declara variável JavaScript current para reutilizar valor ou resultado.
      for (let j = 1; j <= b.length; j++) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
        current[j] = Math.min(current[j - 1] + 1, previous[j] + 1, // Atribui propriedade, resultado ou associação de chave e valor.
          previous[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1)); // Continua expressão ou bloco pertencente a função distance.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      if (Math.min(...current) > maximum) return maximum + 1; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      previous = current; // Atribui propriedade, resultado ou associação de chave e valor.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return previous[b.length]; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  // Corrige só termos de domínio conhecidos; nomes de pessoas e empresas são intocados.
  const corrections = { // Declara variável JavaScript corrections para reutilizar valor ou resultado.
    suporte: ['suporte', 'suportes', 'suport', 'supote', 'suports'], // Continua expressão ou bloco pertencente a função distance.
    chamado: ['chamado', 'chamados', 'chamdo', 'chamdos', 'chamda'], // Continua expressão ou bloco pertencente a função distance.
    atendimento: ['atendimento', 'atendimentos', 'atendimeto', 'atendimetos', 'atend'], // Continua expressão ou bloco pertencente a função distance.
    ticket: ['ticket', 'tickets', 'tiket', 'tikets'], // Continua expressão ou bloco pertencente a função distance.
    denuncia: ['denuncia', 'denuncias', 'denuncas', 'denunciaa'], // Continua expressão ou bloco pertencente a função distance.
    report: ['report', 'reports', 'reporte', 'reportes'], // Continua expressão ou bloco pertencente a função distance.
    jurisdicao: ['jurisdicao', 'jurisdicoes', 'jurisdiscao'], // Continua expressão ou bloco pertencente a função distance.
    representante: ['representante', 'representantes', 'represntante', 'representates', 'represento', 'representando'], // Continua expressão ou bloco pertencente a função distance.
    responsabilidade: ['responsabilidade', 'responsabilidades'], // Continua expressão ou bloco pertencente a função distance.
    atribuido: ['atribuido', 'atribuidos', 'atribuida', 'atribuidas', 'atribuid', 'designado', 'designados', 'designada', 'designadas'], // Continua expressão ou bloco pertencente a função distance.
  }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  const safeFuzzy = ['suporte', 'chamado', 'atendimento', 'ticket', 'denuncia', 'report']; // Declara variável JavaScript safeFuzzy para reutilizar valor ou resultado.
  function canonical(word) { // Declara função/método canonical, com seus parâmetros e comportamento.
    for (const [key, aliases] of Object.entries(corrections)) { // Inicia repetição ou seleção de casos a partir de expressão de controle.
      if (aliases.includes(word)) return key; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (word.length < 5) return word; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const candidates = safeFuzzy.filter(key => distance(word, key, 1) <= 1); // Declara variável JavaScript candidates para reutilizar valor ou resultado.
    return candidates.length === 1 ? candidates[0] : word; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function tokens(value) { // Declara função/método tokens, com seus parâmetros e comportamento.
    return normalize(value).split(' ').filter(Boolean).map(canonical); // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function classify(value, options = {}) { // Declara função/método classify, com seus parâmetros e comportamento.
    const original = normalize(value); // Declara variável JavaScript original para reutilizar valor ou resultado.
    if (!original || original.length > 500) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // A formatting/writing exercise is not a request to retrieve records, even with an active case.
    if (/\b(?:sem (?:acessar|consultar|buscar|ler) (?:os? )?(?:dados|banco)|nao (?:acesse|consulte|busque|leia) (?:os? )?(?:dados|banco)|teste de formatacao|formate (?:o|a|um|uma) (?:texto|titulo|lista|tabela))\b/.test(original)) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const words = tokens(value); // Declara variável JavaScript words para reutilizar valor ou resultado.
    const word = (...choices) => words.some(term => choices.includes(term)); // Declara variável JavaScript word para reutilizar valor ou resultado.
    const text = words.join(' '); // Declara variável JavaScript text para reutilizar valor ou resultado.
    // A case noun must be the object of a request, not a label such as "titulo chamado X".
    const supportNouns = new Set(['suporte','chamado','atendimento','ticket','helpdesk','ocorrencia','ocorrencias','solicitacao','solicitacoes','reclamacao','reclamacoes']); // Declara variável JavaScript supportNouns para reutilizar valor ou resultado.
    const reportNouns = new Set(['denuncia','report','sinalizacao','infracao','moderacao']); // Declara variável JavaScript reportNouns para reutilizar valor ou resultado.
    const targetPrefix = new Set(['jarvis','jarvisdevin','o','a','os','as','um','uma','meu','meus','minha','minhas','este','esta','esse','essa','deste','desse','outro','outros','outras','todos','todas','algum','alguma','quais','qual','quantos','quantas','mostre','mostra','mostrar','liste','lista','listar','veja','ver','consulte','consultar','busque','buscar','procure','encontre','abra','abrir','detalhe','exiba','exibir','puxe','puxa','puxar','traga','traz','analise','avalie','encerre','encerrar','feche','fechar','responda','exclua','com','de','do','da','no','na']); // Declara variável JavaScript targetPrefix para reutilizar valor ou resultado.
    const targeted = nouns => words.some((term,i) => nouns.has(term) && (i === 0 || targetPrefix.has(words[i-1]))); // Declara variável JavaScript targeted para reutilizar valor ou resultado.
    const hasSupport = targeted(supportNouns); // Declara variável JavaScript hasSupport para reutilizar valor ou resultado.
    const hasReport = targeted(reportNouns); // Declara variável JavaScript hasReport para reutilizar valor ou resultado.
    // Do not turn an incidental mention into an unrelated case or overview route.
    if (words.some(term => supportNouns.has(term) || reportNouns.has(term)) && !hasSupport && !hasReport) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const my = word('meu','meus','minha','minhas','mim','eu','sou','estou','to','tenho','cuido','cuidando','responsavel', // Declara variável JavaScript my para reutilizar valor ou resultado.
      'representante','responsabilidade','jurisdicao','atribuido','carteira','assumi','assumidos','atendo','atendendo','cuidados','designado') // Declara ou continua um valor literal usado pela instrução em andamento.
      || /\b(pra mim|para mim|sob meus cuidados|a meu cargo|sob minha conta|comigo)\b/.test(text); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const assigned = /\b(tenho para resolver|tenho que atender|tenho pra resolver|me compete)\b/.test(text) || word('jurisdicao','representante','responsavel','responsabilidade','atribuido','carteira','assumi', // Declara variável JavaScript assigned para reutilizar valor ou resultado.
      'assumidos','atendo','atendendo','designado','cuidando','cuido','acompanho','acompanhando','peguei','tomei') || /\b(estou atendendo|to atendendo|to cuidando|eu atendo|eu cuido|meu atendimento|meus atendimentos|pra mim|para mim|comigo|sob meus cuidados)\b/.test(text); // Declara ou continua um valor literal usado pela instrução em andamento.
    const read = word('qual','quais','quantos','quantas','mostra','mostre','mostrar','liste','lista','listar', // Declara variável JavaScript read para reutilizar valor ou resultado.
      'veja','ver','consulte','consultar','quero','preciso','quem','procure','buscar','busque','encontre','tenho','tem', // Declara ou continua um valor literal usado pela instrução em andamento.
      'estao','estou','fiquei','sao','abertos','pendentes','acompanho','cuidando','abrir','abra', // Declara ou continua um valor literal usado pela instrução em andamento.
      'abre','detalhe','detalhes','visualizar','exiba','exibir','puxa','puxar','traga','traz','fila','ajuda','ajude','ajudar') // Declara ou continua um valor literal usado pela instrução em andamento.
      || /\b(da uma olhada|me passa|me diz|pra mim|para mim)\b/.test(text); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const destructive = word('exclua','excluir','delete','deletar','remova','remover','apague','apagar', // Declara variável JavaScript destructive para reutilizar valor ou resultado.
      'encerre','encerrar','feche','fechar','publique','aprovar','rejeitar','reprove','responda','enviar'); // Declara ou continua um valor literal usado pela instrução em andamento.
    const explanation = /\b(como funciona|como fazer|o que e|o que significa|explique|exemplos de|melhorar o|conceito de|tirar duvidas|tenho duvida sobre|dicas para)\b/.test(text); // Declara variável JavaScript explanation para reutilizar valor ou resultado.
    const activeCase = options.activeCase || null; // Declara variável JavaScript activeCase para reutilizar valor ou resultado.
    const isAnalysis = word('analise','analisar','analisa','analisei','avalie','avaliar','investigue','investigar', // Declara variável JavaScript isAnalysis para reutilizar valor ou resultado.
      'parecer','veredito','evidencia','evidencias','redija','redigir','escreva','escrever', // Declara ou continua um valor literal usado pela instrução em andamento.
      'resposta','responder','sugestao','sugira','ajude','ajuda','print','imagem','interprete','interpretar','investigacao'); // Declara ou continua um valor literal usado pela instrução em andamento.
    const wantsDraft = word('redija','redigir','escreva','escrever','parecer','veredito','resposta','responder','sugestao','sugira'); // Declara variável JavaScript wantsDraft para reutilizar valor ou resultado.
    // Writing examples about support are not database reads. Preserve actual case replies.
    if (/\b(?:escreva|escrever|redija|redigir|crie|gere|elabore|componha)\s+(?:(?:um|uma|o|a)\s+)?(?:titulo|texto|lista|tabela|exemplo|frase|historia|redacao|poema|markdown)\b/.test(original)) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const readLead = /^(?:(?:jarvis(?:devin)?|por favor)\s+)*(?:(?:voce\s+)?(?:pode|poderia|consegue)\s+|me\s+)?(?:qual|quais|quantos|quantas|quem|o que|mostra|mostre|mostrar|liste|lista|listar|veja|ver|consulte|consultar|quero|preciso|procure|buscar|busque|encontre|tenho|tem|estou|abra|abrir|abre|detalhe|detalhes|visualizar|exiba|exibir|puxa|puxe|puxar|traga|traz|fila|ajuda|ajude|ajudar|diz|passa|da uma olhada)\b/.test(text); // Declara variável JavaScript readLead para reutilizar valor ou resultado.
    const topicLead = /^(?:(?:jarvis(?:devin)?|por favor)\s+)*(?:(?:os|as|meus|minhas|meu|minha|todos|todas)\s+)*(?:suporte|chamado|atendimento|ticket|helpdesk|ocorrencia|ocorrencias|solicitacao|solicitacoes|reclamacao|reclamacoes|denuncia|report|sinalizacao|infracao|moderacao)\b/.test(text); // Declara variável JavaScript topicLead para reutilizar valor ou resultado.
    const caseRead = (read && readLead) || topicLead; // Declara variável JavaScript caseRead para reutilizar valor ou resultado.
    // Explicit support status is a closed vocabulary matching the database.
    const statuses = [ // Declara variável JavaScript statuses para reutilizar valor ou resultado.
      ['aberto', ['aberto','abertos','aberta','abertas']], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      ['fechado', ['fechado','fechados','fechada','fechadas','encerrado','encerrados','encerrada','encerradas']], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      ['respondido', ['respondido','respondidos','respondida','respondidas']], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ].filter(([,terms]) => word(...terms)).map(([status]) => status); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    const statusSpecified = /\bstatus\b|\b(?:pendentes?|resolvid[oa]s?|cancelad[oa]s?|arquivad[oa]s?|reabert[oa]s?|em andamento|em analise|aguardando resposta|em atendimento|nao (?:abert[oa]s?|fechad[oa]s?|encerrad[oa]s?|respondid[oa]s?))\b/.test(text); // Declara variável JavaScript statusSpecified para reutilizar valor ou resultado.
    const supportList = filter => { // Declara variável JavaScript supportList para reutilizar valor ou resultado.
      if (statuses.length > 1 || (statusSpecified && statuses.length !== 1) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
          || /\b(?:nao|exceto|menos|sem)\s+(?:abert[oa]s?|fechad[oa]s?|encerrad[oa]s?|respondid[oa]s?)\b/.test(text)) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        return {type:'clarify',message:'Qual status deseja consultar? Escolha apenas aberto, fechado ou respondido.'}; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      // An explicit status qualifier with a foreign value must not broaden the query.
      if (/\bstatus\b/.test(text) && !/\bstatus\s+(?:abert[oa]s?|fechad[oa]s?|encerrad[oa]s?|respondid[oa]s?)\b/.test(text)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        return {type:'clarify',message:'Status não reconhecido. Use aberto, fechado ou respondido.'}; // Retorna ou produz resultado da função, conforme a expressão informada.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
      return statuses.length === 1 // Retorna ou produz resultado da função, conforme a expressão informada.
        ? {type:'list',filter,status:statuses[0],countOnly:word('quantos','quantas','total','contagem')} // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        : {type:'list',filter}; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    }; // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Operações de vagas/contas usam o parser de segurança existente, nunca este roteador.
    if (destructive && !hasSupport && !hasReport) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Consultas abstratas são conversas; não abrir uma fila por mencionar "suporte".
    if (explanation && !assigned && !/\b(id|numero|#)\b/.test(text)) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.

    const kindByContext = word('perfil','perfis') ? 'profile_report' // Declara variável JavaScript kindByContext para reutilizar valor ou resultado.
      : word('vaga','vagas') && hasReport ? 'job_report' : null; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    const idMatch = /(?:^| )(?:#|id |numero |n |nro )(\d{1,9})(?: |$)/.exec(text) // Declara variável JavaScript idMatch para reutilizar valor ou resultado.
      || /(?:^| )(?:chamado|suporte|atendimento|ticket|denuncia|report) (\d{1,9})(?: |$)/.exec(text); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    if (idMatch && (hasSupport || hasReport)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (hasSupport && !hasReport) return {type: 'detail', caseType: 'support', id: Number(idMatch[1])}; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      if (hasReport && kindByContext) return {type: 'detail', caseType: kindByContext, id: Number(idMatch[1])}; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'clarify', message:'Esse número pode identificar diferentes tipos de casos. É suporte, denúncia de vaga ou denúncia de perfil?'}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Pedido de análise sobre o caso já selecionado continua protegido por consentimento.
    if (activeCase && isAnalysis && !(assigned && my) && (!hasReport || /\b(este|esta|essa|esse|atual|caso)\b/.test(text)) && !/\b(todos|todas|liste|listar|outros|outras|quais)\b/.test(text) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      && (!hasSupport || !my || /\b(este|esse|deste|desse|atual|caso)\b/.test(text))) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      return {type: 'analyze', draft: Boolean(wantsDraft)}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Denúncias explícitas não possuem titular individual no banco atual.
    if (hasReport && word('denuncia') && !hasSupport && assigned && my) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'clarify', message:'Atribuição individual existe para chamados de suporte; denúncias são revisadas pela equipe conforme permissão. Quer ver os chamados que representa ou as denúncias pendentes?'}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    // "Meus reports na minha jurisdição" historicamente significam suporte representado.
    if (assigned && my && (hasSupport || hasReport || word('caso','casos','pendencia','pendencias','demanda','demandas') || word('jurisdicao'))) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return supportList('mine'); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (hasSupport && (caseRead // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      || /^(?:os |as )?(?:chamado|suporte|atendimento|ticket)(?: de (?:suporte|atendimento))?$/.test(text))) { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
      return supportList(my && (assigned || word('meu','meus','minha','minhas')) ? 'mine' : 'support'); // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (hasReport && caseRead) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'list', filter:'report'}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if (assigned && my && read) return supportList('mine'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if (my && (word('pendencia','pendencias','demanda','demandas')) && (read || words.length <= 3)) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'clarify', message:'Você quer ver os chamados que representa, a fila geral ou as denúncias pendentes?'}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    const stats = word('estatistica','estatisticas','indicador','indicadores','numeros','resumo','painel') // Declara variável JavaScript stats para reutilizar valor ou resultado.
      || (word('quantos','quantas','total','contagem') && word('empresa','empresas','pessoa','pessoas', // Continua a expressão lógica, encadeamento ou associação do comando anterior.
        'vaga','vagas','candidatura','candidaturas','contratacao','contratacoes','usuarios','candidatos')); // Declara ou continua um valor literal usado pela instrução em andamento.
    if (stats && !destructive && !explanation) return {type:'overview'}; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    if ((hasSupport || hasReport) && destructive) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'clarify', message:'Para responder, encerrar ou decidir sobre um caso, primeiro selecione-o na lista. A ação exigirá sua confirmação.'}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    if ((hasSupport || hasReport) && !explanation && caseRead) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      return {type:'clarify', message:'Você quer consultar seus atendimentos, a fila geral de suporte ou as denúncias?'}; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    return null; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

  const api = Object.freeze({normalize, classify}); // Declara variável JavaScript api para reutilizar valor ou resultado.
  scope.DevInJarvisIntents = api; // Atribui propriedade, resultado ou associação de chave e valor.
  if (typeof module !== 'undefined' && module.exports) module.exports = api; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
})(typeof window !== 'undefined' ? window : globalThis); // Continua expressão ou bloco pertencente a função classify.
