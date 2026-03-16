<?php

$alunos = [];

// Cadastro dos alunos e notas
for ($i = 1; $i <= 3; $i++) {

    echo "Digite o nome do aluno $i: ";
    $nome = trim(fgets(STDIN));

    $notas = [];

    for ($j = 1; $j <= 3; $j++) {
        echo "Digite a nota $j de $nome: ";
        $nota = floatval(trim(fgets(STDIN)));
        $notas[] = $nota;
    }

    $media = array_sum($notas) / count($notas);

    // matriz associativa
    $alunos[$nome] = $media;
}

// Descobrir maior e menor média
$maiorMedia = max($alunos);
$menorMedia = min($alunos);

$alunoMaior = array_search($maiorMedia, $alunos);
$alunoMenor = array_search($menorMedia, $alunos);

// Resultado
echo "\nAluno com MAIOR média: $alunoMaior (Média: $maiorMedia)\n";
echo "Aluno com MENOR média: $alunoMenor (Média: $menorMedia)\n";

?>