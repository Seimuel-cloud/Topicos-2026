<?php
    $alunos = [
        ["nome" => "Lucas", "nota" => 8],
        ["nome" => "Maria", "nota" => 9],
        ["nome" => "João", "nota" => 7]
    ];

    $soma = 0;
    $maiorNota = 0;
    $melhorAluno = "";

    foreach ($alunos as $aluno) {
        echo "Nome: " . $aluno["nome"] . " - Nota: " . $aluno["nota"] . "<br>";
        
        $soma += $aluno["nota"];

        if ($aluno["nota"] > $maiorNota) {
            $maiorNota = $aluno["nota"];
            $melhorAluno = $aluno["nome"];
        }a
    }

    $media = $soma / count($alunos);

    echo "<br>Média das notas: " . $media . "<br>";
    echo "Maior nota: $maiorNota (Aluno: $melhorAluno)";
?>