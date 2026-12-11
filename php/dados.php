<?php // Abre código PHP interpretado no servidor.

declare(strict_types=1); // Habilita a verificação estrita de tipos no PHP.
/**
 * REVISÃO DETALHADA DEVIN — php/dados.php
 * Finalidade: dados.
 * Domínio: processamento no servidor.
 * Percurso: entrada -> validação -> regra de negócio -> resposta ou efeito.
 * Os comentários ao lado de cada instrução são mantidos; as notas adicionais
 * explicam as decisões e os efeitos do bloco sem modificar o comportamento.
 */


// ============================================
// DevIN - Dados e Configurações da Landing Page
// ============================================

// Dados compartilhados pela landing page para manter textos de contato em um único lugar.
$site = [ // Atribui um valor à variável PHP $site.
    'nome'     => 'DevIN', // Declara ou continua um valor literal usado pela instrução em andamento.
    'email'    => 'contato@devin.com.br', // Declara ou continua um valor literal usado pela instrução em andamento.
    'telefone' => '(11) 99999-9999', // Declara ou continua um valor literal usado pela instrução em andamento.
    'ano'      => (int) date('Y'), // Declara ou continua um valor literal usado pela instrução em andamento.
    'escola'   => 'Escola Profª Alcina Dantas Feijão', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.

$nav_links = [ // Atribui um valor à variável PHP $nav_links.
    ['href' => '#sobre',   'label' => 'Conheça o DevIN'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['href' => '#etapas',  'label' => 'Etapas'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['href' => '#contato', 'label' => 'Contato'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.

$features = [ // Atribui um valor à variável PHP $features.
    [ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'titulo'    => 'Currículo', // Declara ou continua um valor literal usado pela instrução em andamento.
        'descricao' => 'Crie o seu currículo na DevIN e use para candidatar-se às vagas das empresas parceiras.', // Declara ou continua um valor literal usado pela instrução em andamento.
        'lado'      => 'direita', // Declara ou continua um valor literal usado pela instrução em andamento.
    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    [ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'titulo'    => 'Feed de vagas', // Declara ou continua um valor literal usado pela instrução em andamento.
        'descricao' => 'Explore um feed com inúmeras oportunidades de trabalho, como jovem aprendiz, estágios e empregos.', // Declara ou continua um valor literal usado pela instrução em andamento.
        'lado'      => 'esquerda', // Declara ou continua um valor literal usado pela instrução em andamento.
    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
]; // Finaliza expressão, lista, função ou bloco sintático.

$etapas = [ // Atribui um valor à variável PHP $etapas.
    ['numero' => 1, 'label' => 'Crie sua conta', 'ativo' => false], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['numero' => 2, 'label' => 'Currículo',       'ativo' => false], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['numero' => 3, 'label' => 'Candidatar-se',   'ativo' => true], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.

$empresas = [ // Atribui um valor à variável PHP $empresas.
    ['tipo' => 'nu',      'nome' => 'Nubank'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['tipo' => 'itau',    'nome' => 'Itaú'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['tipo' => 'generic', 'nome' => 'EmpresaIA'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['tipo' => 'generic', 'nome' => 'Empresa'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['tipo' => 'generic', 'nome' => 'Empresa'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['tipo' => 'generic', 'nome' => 'Startup'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['tipo' => 'generic', 'nome' => 'TechCorp'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.

$logos_small = [ // Atribui um valor à variável PHP $logos_small.
    'Spark', 'Gale', 'Lumen', 'Trajector', 'Kindle', // Declara ou continua um valor literal usado pela instrução em andamento.
    'Apogee', 'Stellar', 'Zephyr', 'Tome', 'Summit', // Declara ou continua um valor literal usado pela instrução em andamento.
    'Evergreen', 'Bedrock', 'Heartwood', 'Alpine', 'Cairn', 'Reservoir', // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.

$faqs = [ // Atribui um valor à variável PHP $faqs.
    [ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'pergunta' => 'Como faço para me candidatar a uma vaga?', // Declara ou continua um valor literal usado pela instrução em andamento.
        'resposta' => 'Crie sua conta de candidato, preencha o formulário com seus dados e currículo e acesse a aba de vagas para se candidatar às oportunidades disponíveis.', // Declara ou continua um valor literal usado pela instrução em andamento.
    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    [ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'pergunta' => 'O DevIN é gratuito para os candidatos?', // Declara ou continua um valor literal usado pela instrução em andamento.
        'resposta' => 'Sim! O cadastro na plataforma e a candidatura às vagas publicadas pelas empresas parceiras são 100% gratuitos.', // Declara ou continua um valor literal usado pela instrução em andamento.
    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
    [ // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
        'pergunta' => 'Como as empresas entram em contato comigo?', // Declara ou continua um valor literal usado pela instrução em andamento.
        'resposta' => 'As empresas analisam os perfis direto no painel e podem atualizar o status da sua candidatura ou entrar em contato através do e-mail e telefone cadastrados.', // Declara ou continua um valor literal usado pela instrução em andamento.
    ], // Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.
]; // Finaliza expressão, lista, função ou bloco sintático.

$footer_links = [ // Atribui um valor à variável PHP $footer_links.
    'Conheça o DevIN' => ['#sobre', '#curriculo', '#feed'], // Declara ou continua um valor literal usado pela instrução em andamento.
    'Etapas'          => ['#conta', '#curriculo', '#candidatura'], // Declara ou continua um valor literal usado pela instrução em andamento.
    'Contato'         => [$site['email'], $site['telefone']], // Declara ou continua um valor literal usado pela instrução em andamento.
]; // Finaliza expressão, lista, função ou bloco sintático.
