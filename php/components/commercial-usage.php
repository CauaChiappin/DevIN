<?php // Explicação DevIN: Abre código PHP interpretado no servidor.
if (!CommercialEntitlements::enabled()) return; // Explicação DevIN: Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.
?>
<p class="job-form-hint"> <!-- Explicação DevIN: Declara parágrafo. -->
    <?php if ($commercialQuota === null): ?>
        Não foi possível consultar seu limite agora. <!-- Explicação DevIN: Continua atributos ou conteúdo do elemento de marcação aberto anteriormente. -->
    <?php else: ?>
        <?= h($commercialQuota['plan_title']) ?>:
        <?= (int)$commercialQuota['used'] ?> <?= $tipo === 'empresa' ? 'vagas ativas' : 'candidaturas neste mês' ?> /
        <?= $commercialQuota['limit'] === null ? 'Sem limite' : (int)$commercialQuota['limit'] ?>.
    <?php endif; ?>
    <a href="commercial_plans.php">Consultar planos</a> <!-- Explicação DevIN: Declara link de navegação. -->
</p> <!-- Explicação DevIN: Fecha elemento p do documento. -->
