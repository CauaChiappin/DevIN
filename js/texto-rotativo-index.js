/*
 * REVISÃO DETALHADA DEVIN — js/texto-rotativo-index.js
 * Finalidade: texto rotativo index.
 * Domínio: interações do navegador.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */

const rotatingIndexWord = document.querySelector('[data-rotating-word-index]'); // Interage com a página, elementos visíveis ou eventos do navegador.
const rotatingIndexPoint = document.querySelector('[data-rotating-point-index]'); // Interage com a página, elementos visíveis ou eventos do navegador.

if (rotatingIndexWord) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
  // Alterna palavras e move o ponto decorativo para acompanhar a largura do texto.
  const words = ['universo', 'futuro', 'mundo', 'avanço', 'mercado', 'amanhã']; // Declara variável JavaScript words para reutilizar valor ou resultado.
  let currentWord = 0; // Declara variável JavaScript currentWord para reutilizar valor ou resultado.
  let changingWord = false; // Declara variável JavaScript changingWord para reutilizar valor ou resultado.

  rotatingIndexWord.style.width = ''; // Atribui propriedade, resultado ou associação de chave e valor.

  window.setInterval(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
    if (changingWord) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
    changingWord = true; // Atribui propriedade, resultado ou associação de chave e valor.
    rotatingIndexWord.classList.add('saindo'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

    window.setTimeout(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
      // Mede o ponto antes e depois da troca para animar sua mudança de posição.
      const pointBeforeChange = rotatingIndexPoint?.getBoundingClientRect(); // Declara variável JavaScript pointBeforeChange para reutilizar valor ou resultado.
      currentWord = (currentWord + 1) % words.length; // Atribui propriedade, resultado ou associação de chave e valor.
      rotatingIndexWord.textContent = words[currentWord]; // Atribui propriedade, resultado ou associação de chave e valor.
      rotatingIndexWord.classList.remove('saindo'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      void rotatingIndexWord.offsetWidth; // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      rotatingIndexWord.classList.add('entrando'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.

      if (rotatingIndexPoint && pointBeforeChange) { // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
        const pointAfterChange = rotatingIndexPoint.getBoundingClientRect(); // Declara variável JavaScript pointAfterChange para reutilizar valor ou resultado.
        rotatingIndexPoint.style.setProperty( // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
          '--ponto-deslocamento', // Declara ou continua um valor literal usado pela instrução em andamento.
          `${pointBeforeChange.left - pointAfterChange.left}px` // Declara ou continua um valor literal usado pela instrução em andamento.
        ); // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
        rotatingIndexPoint.classList.add('movendo'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
      } // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.

      window.setTimeout(() => { // Interage com a página, elementos visíveis ou eventos do navegador.
        rotatingIndexWord.classList.remove('entrando'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        rotatingIndexPoint?.classList.remove('movendo'); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        changingWord = false; // Atribui propriedade, resultado ou associação de chave e valor.
      }, 520); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    }, 480); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
  }, 3400); // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
} // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
