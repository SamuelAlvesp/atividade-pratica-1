<?php

// Solicita o nome do aluno
echo "Digite o nome do aluno: ";
$nome = trim(fgets(STDIN));

// Array para armazenar as notas
$notas = [];

// Loop para pedir as 3 notas
for ($i = 1; $i <= 3; $i++) {
    echo "Digite a nota $i: ";
    $nota = floatval(trim(fgets(STDIN)));
    $notas[] = $nota;
}

// Calcula a média
$media = array_sum($notas) / count($notas);

// Verifica situação do aluno
if ($media >= 7) {
    $situacao = "Aprovado";
} elseif ($media >= 5) {
    $situacao = "Recuperação";
} else {
    $situacao = "Reprovado";
}

// Exibe resultado
echo "\nAluno: $nome\n";
echo "Média: " . number_format($media, 2) . "\n";
echo "Situação: $situacao\n";

?>