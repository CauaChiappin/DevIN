/*
 * REVISÃO DETALHADA DEVIN — js/login.js
 * Finalidade: login.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

document.addEventListener('DOMContentLoaded', () => { // Registra callback para responder a uma interação ou evento do navegador.

    // Aguarda o HTML ser montado antes de procurar elementos; o mesmo script pode ser incluído em outras páginas.

    const campoSenha = // Declara variável JavaScript campoSenha para reutilizar valor ou resultado.
        document.getElementById('senha'); // Interage com a página, elementos visíveis ou eventos do navegador.

    const btnMostrar = // Declara variável JavaScript btnMostrar para reutilizar valor ou resultado.
        document.getElementById('btn-mostrar'); // Interage com a página, elementos visíveis ou eventos do navegador.

    const imgOlho = // Declara variável JavaScript imgOlho para reutilizar valor ou resultado.
        document.getElementById('img-olho'); // Interage com a página, elementos visíveis ou eventos do navegador.

    /*
    |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    | VERIFICA SE OS ELEMENTOS EXISTEM // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    */

    if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        !campoSenha || // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        !btnMostrar || // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        !imgOlho // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ) { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        // Sem os três elementos do formulário de login, não há controle de senha para inicializar.
        return; // Retorna ou produz resultado da função, conforme a expressão informada.
    } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    /*
    |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    | MOSTRAR / OCULTAR SENHA // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    |-------------------------------------------------------------------------- // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    */

    btnMostrar.addEventListener( // Registra callback para responder a uma interação ou evento do navegador.
        'click', // Declara ou continua um valor literal usado pela instrução em andamento.
        () => { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

            // Alterna tipo, imagem e texto alternativo para que o estado visível também seja anunciado por leitores de tela.

            if ( // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
                campoSenha.type === 'password' // Atribui propriedade, resultado ou associação de chave e valor.
            ) { // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

                campoSenha.type = 'text'; // Atribui propriedade, resultado ou associação de chave e valor.

                imgOlho.src = // Atribui propriedade, resultado ou associação de chave e valor.
                    '../img/olho_aberto.png'; // Declara ou continua um valor literal usado pela instrução em andamento.

                imgOlho.alt = // Atribui propriedade, resultado ou associação de chave e valor.
                    'Ocultar senha'; // Declara ou continua um valor literal usado pela instrução em andamento.

            } else { // Define ramo alternativo para condição anterior.

                campoSenha.type = // Atribui propriedade, resultado ou associação de chave e valor.
                    'password'; // Declara ou continua um valor literal usado pela instrução em andamento.

                imgOlho.src = // Atribui propriedade, resultado ou associação de chave e valor.
                    '../img/olho_fechado.png'; // Declara ou continua um valor literal usado pela instrução em andamento.

                imgOlho.alt = // Atribui propriedade, resultado ou associação de chave e valor.
                    'Mostrar senha'; // Declara ou continua um valor literal usado pela instrução em andamento.
            } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

const loginEmailInput = document.getElementById('email'); // Interage com a página, elementos visíveis ou eventos do navegador.
loginEmailInput?.addEventListener('input', () => { // Registra callback para responder a uma interação ou evento do navegador.
    loginEmailInput.value = loginEmailInput.value.toLowerCase(); // Atribui propriedade, resultado ou associação de chave e valor.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

document.querySelector('form[action="login.php"], form[action$="/login.php"]')?.addEventListener('submit', () => { // Registra callback para responder a uma interação ou evento do navegador.
    // Dá retorno imediato e bloqueia cliques duplicados enquanto a requisição de autenticação está em andamento.
    const button = document.querySelector('.botao-entrar'); // Interage com a página, elementos visíveis ou eventos do navegador.
    if (!button || button.disabled) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    button.disabled = true; // Atribui propriedade, resultado ou associação de chave e valor.
    button.textContent = 'Entrando...'; // Atribui propriedade, resultado ou associação de chave e valor.
}); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

const loginForm = document.querySelector('form[action="login.php"], form[action$="/login.php"]'); // Interage com a página, elementos visíveis ou eventos do navegador.
let loginCsrfInput = loginForm?.querySelector('input[name="csrf_token"]'); // Declara variável JavaScript loginCsrfInput para reutilizar valor ou resultado.
let loginCsrfRequest = null; // Declara variável JavaScript loginCsrfRequest para reutilizar valor ou resultado.

if (loginForm && !loginCsrfInput) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    /* Algumas versões da tela são HTML estático e não conseguem imprimir o token PHP.
     * Busca o token da sessão e só então permite que o POST siga para a validação do servidor. */
    loginCsrfRequest = fetch('../php/csrf.php', { credentials: 'same-origin' }) // Inicia solicitação HTTP assíncrona a um endereço configurado.
        .then((response) => { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            if (!response.ok) throw new Error('Falha ao iniciar a sessao.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            return response.json(); // Retorna ou produz resultado da função, conforme a expressão informada.
        }) // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        .then((data) => { // Continua a expressão lógica, encadeamento ou associação do comando anterior.
            if (!data.token) throw new Error('Token CSRF ausente.'); // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
            loginCsrfInput = document.createElement('input'); // Interage com a página, elementos visíveis ou eventos do navegador.
            loginCsrfInput.type = 'hidden'; // Atribui propriedade, resultado ou associação de chave e valor.
            loginCsrfInput.name = 'csrf_token'; // Atribui propriedade, resultado ou associação de chave e valor.
            loginCsrfInput.value = data.token; // Atribui propriedade, resultado ou associação de chave e valor.
            loginForm.appendChild(loginCsrfInput); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

    loginForm.addEventListener('submit', async (event) => { // Registra callback para responder a uma interação ou evento do navegador.
        // Se o fetch ainda não terminou, pausa o envio; requestSubmit retoma a validação HTML e o botão original.
        if (loginCsrfInput) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        event.preventDefault(); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        try { // Inicia bloco de operação com tratamento de possíveis falhas.
            await loginCsrfRequest; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
            loginForm.requestSubmit(event.submitter); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        } catch (error) { // Captura exceção ou erro para tratar a falha de execução.
            window.alert((window.DevINTranslate || ((text) => text))('Nao foi possivel preparar o login. Atualize a pagina e tente novamente.')); // Interage com a página, elementos visíveis ou eventos do navegador.
        } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    }); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
