/* Mapeamento de sugestões de IA para consultas locais somente de leitura. */
(function(scope) { // Define função anônima usada como operação ou callback.
  'use strict'; // Declara ou continua um valor literal usado pela instrução em andamento.
  const intents = Object.freeze({ // Declara variável JavaScript intents para reutilizar valor ou resultado.
    support_mine: {target:'case', type:'list', filter:'mine'}, // Continua expressão ou bloco pertencente a função anônima.
    support_queue: {target:'case', type:'list', filter:'support'}, // Continua expressão ou bloco pertencente a função anônima.
    reports_queue: {target:'case', type:'list', filter:'report'}, // Continua expressão ou bloco pertencente a função anônima.
    overview: {target:'case', type:'overview'}, // Continua expressão ou bloco pertencente a função anônima.
    jobs: {target:'admin', type:'browse', kind:'vaga'}, // Continua expressão ou bloco pertencente a função anônima.
    people: {target:'admin', type:'browse', kind:'pessoa'}, // Continua expressão ou bloco pertencente a função anônima.
    companies: {target:'admin', type:'browse', kind:'empresa'}, // Continua expressão ou bloco pertencente a função anônima.
    tasks: {target:'admin', type:'task_list'}, // Continua expressão ou bloco pertencente a função anônima.
    drafts: {target:'admin', type:'drafts'}, // Continua expressão ou bloco pertencente a função anônima.
    audit: {target:'admin', type:'activity'}, // Continua expressão ou bloco pertencente a função anônima.
    conversations: {target:'admin', type:'conversation_history'}, // Continua expressão ou bloco pertencente a função anônima.
  }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function normalize(value) { // Declara função/método normalize, com seus parâmetros e comportamento.
    return String(value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Retorna ou produz resultado da função, conforme a expressão informada.
      .toLowerCase().replace(/\s+/g,' ').trim(); // Continua a expressão lógica, encadeamento ou associação do comando anterior.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function eligible(message) { // Declara função/método eligible, com seus parâmetros e comportamento.
    if (typeof message !== 'string' || message.length < 12 || message.length > 500) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const text = normalize(message); // Declara variável JavaScript text para reutilizar valor ou resultado.
    // Formatting and synthetic writing prompts must not be sent to the query classifier.
    if (/\b(?:sem (?:acessar|consultar|buscar|ler) (?:os? )?(?:dados|banco)|nao (?:acesse|consulte|busque|leia) (?:os? )?(?:dados|banco)|teste de formatacao|(?:escreva|escrever|redija|redigir|crie|gere|elabore|componha|formate)\s+(?:(?:um|uma|o|a)\s+)?(?:titulo|texto|lista|tabela|exemplo|frase|historia|redacao|poema|markdown))\b/.test(text)) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    // Não interpretar por modelo textos com dados sensíveis nem pedidos de escrita.
    if (/\b(?:senha|api.?key|token|cpf|cnpj|codigo de acesso|chave secreta|exclua|excluir|delete|deletar|apague|remova|remover|envie|enviar|mande|mandar|responda|responder|encerre|encerrar|feche|fechar|publique|aprovar|aprove|rejeitar|rejeite|crie|criar|adicione|adicionar|cancele|cancelar)\b/.test(text) // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
      || /[\w.+-]+@[\w.-]+\.[a-z]{2,}/.test(text)) return false; // Continua a expressão lógica, encadeamento ou associação do comando anterior.
    if (/\b(?:como funciona|como fazer|como melhorar|explique|o que significa|por que|porque|qual sua opiniao|me aconselhe)\b/.test(text)) return false; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    const domain = /\b(?:devin|portal|plataforma|sistema|banco de dados|empresa|empresas|vaga|vagas|candidato|candidatos|pessoa|pessoas|usuario|usuarios|recrutamento|suporte|chamados|atendimento|atendimentos|tickets|denuncias|reports|estatisticas|indicadores|painel|tarefas|atividades|rascunhos|mensagens|conversas|historico|auditoria|registro|registros)\b/.test(text); // Declara variável JavaScript domain para reutilizar valor ou resultado.
    const reading = /\b(?:qual|quais|quem|quantos|quantas|mostre|mostrar|mostra|consulte|consultar|listar|liste|lista|busque|buscar|veja|ver|encontre|encontrar|encontre|ache|achar|procure|procurar|pesquise|pesquisar|tenho|temos|estao|sao|estou|existem|existe|sera|pode|poderia|preciso|queria|quero|consegue|fazer um levantamento|panorama|situacao|resumo)\b/.test(text); // Declara variável JavaScript reading para reutilizar valor ou resultado.
    return domain && reading; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  function proposed(name) { // Declara função/método proposed, com seus parâmetros e comportamento.
    if (typeof name !== 'string' || !Object.hasOwn(intents, name)) return null; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    return {...intents[name]}; // Retorna ou produz resultado da função, conforme a expressão informada.
  } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
  const api=Object.freeze({eligible, proposed}); // Declara variável JavaScript api para reutilizar valor ou resultado.
  scope.DevInJarvisSemantic = api; // Atribui propriedade, resultado ou associação de chave e valor.
  if (typeof module!=='undefined' && module.exports) module.exports=api; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
})(typeof window!=='undefined' ? window : globalThis); // Continua expressão ou bloco pertencente a função proposed.
