/*
 * REVISÃO DETALHADA DEVIN — js/lenis-smooth.js
 * Finalidade: lenis smooth.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

if (typeof Lenis !== 'undefined') { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    /* Esta página não precisa de GSAP: cria Lenis diretamente quando a biblioteca está disponível.
     * A checagem evita erro em telas onde o script comum é carregado sem a dependência externa. */
    const lenis = new Lenis({ // Declara variável JavaScript lenis para reutilizar valor ou resultado.
        // smoothWheel e smoothTouch ativam interpolação; lerp controla a rapidez com que ela acompanha o movimento.
        smoothWheel: true, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        smoothTouch: true, // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        lerp: 0.08 // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    // Detalhe DevIN: Método raf: encapsula uma responsabilidade reutilizável do módulo no contexto de lenis smooth. Consultar argumentos da assinatura; erros devem ser tratados pelo chamador.
    function raf(time) { // Declara função/método raf, com seus parâmetros e comportamento.
        // Lenis precisa receber cada frame; requestAnimationFrame repete a atualização enquanto a página está aberta.
        lenis.raf(time); // Continua expressão ou bloco pertencente a função raf.
        requestAnimationFrame(raf); // Continua expressão ou bloco pertencente a função raf.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    requestAnimationFrame(raf); // Continua expressão ou bloco pertencente a função raf.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
