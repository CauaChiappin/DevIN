<?php

declare(strict_types=1);

require_once __DIR__ . '/../php/controllers/JobSchema.php';

$validCases = [
    '100' => '100.00',
    '100,5' => '100.50',
    '1234,56' => '1234.56',
    '1.234,56' => '1234.56',
    '1.234' => '1234.00',
    '100.50' => '100.50',
    '99.999.999,99' => '99999999.99',
];

foreach ($validCases as $input => $expected) {
    $actual = validarSalarioMensal((string) $input);
    if ($actual !== $expected) {
        throw new RuntimeException("Unexpected normalized salary for {$input}: {$actual}");
    }
}

foreach (['1,234', '1.234,567', '1..234,50', '100000000,00', '-1'] as $input) {
    try {
        validarSalarioMensal($input);
    } catch (InvalidArgumentException) {
        continue;
    }

    throw new RuntimeException("Invalid salary was accepted: {$input}");
}

echo "Salary validation: OK\n";
