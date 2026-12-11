<?php // Abre código PHP interpretado no servidor.
/**
 * Atalhos acessíveis dentro do perfil de todos os três tipos de conta.
 * A navegação nunca altera permissões; as rotas revalidam a sessão e CSRF.
 */
$profileKind = (string)($tipo ?? ''); // Atribui um valor à variável PHP $profileKind.
if (!in_array($profileKind, ['pessoa','empresa','adm'], true)) return; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
$basePage = $profileKind . '.php'; // Atribui um valor à variável PHP $basePage.
$destinations = [ // Atribui um valor à variável PHP $destinations.
    ['Configurações da conta', $basePage . '?pagina=perfil&configuracoes=1'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['Privacidade e dados', 'politica_privacidade.php'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['Mensagens', $profileKind === 'adm' ? 'adm.php?pagina=suporte' : $basePage . '?pagina=mensagens'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
    ['Suporte DevIN', $profileKind === 'adm' ? 'adm.php?pagina=suporte' : 'suporte.php'], // Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.
]; // Finaliza expressão, lista, função ou bloco sintático.
if ($profileKind === 'pessoa') $destinations[] = ['Minhas candidaturas', 'pessoa.php?pagina=vagas']; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
if ($profileKind === 'empresa') $destinations[] = ['Gerenciar candidatos', 'empresa.php?pagina=candidatos']; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
if ($profileKind === 'adm') $destinations[] = ['JARVIS Admin', 'adm.php?pagina=inicio#jarvisAdmin']; // Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
if ($profileKind === 'adm') $destinations[] = ['Diagnóstico JARVIS', 'api/jarvis/readiness.php']; // API retorna somente status, sem chaves ou credenciais.
?>
<nav class="profile-tools" aria-label="Ações da conta"> <!-- Declara navegação. Inclui atributos de acessibilidade. -->
    <h2>Central da minha conta</h2> <!-- Declara subtítulo de segundo nível. -->
    <p>Gerencie seus dados, privacidade, atendimento e atividades sem sair do painel.</p> <!-- Declara parágrafo. -->
    <div class="profile-tools__links"> <!-- Declara agrupamento de elementos. -->
        <?php foreach ($destinations as [$label, $href]): ?>
            <a href="<?= h($href) ?>" class="profile-tools__link"><?= h($label) ?></a> <!-- Declara link de navegação. Contém dado dinâmico processado pelo PHP. -->
        <?php endforeach; ?>
    </div> <!-- Fecha elemento div do documento. -->
</nav> <!-- Fecha elemento nav do documento. -->
