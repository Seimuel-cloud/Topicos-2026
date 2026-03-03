<?php
$usuarios = [
    "admin" => ["senha" => "1234", "cargo" => "Administrador"],
    "joao"  => ["senha" => "abcd", "cargo" => "Gerente"],
    "maria" => ["senha" => "4321", "cargo" => "Funcionária"]
];

if ($_SERVER["REQUEST_METHOD"] == "POST") 
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];

    if (isset($usuarios[$usuario])) {

        if ($usuarios[$usuario]["senha"] === $senha) {
            $cargo = $usuarios[$usuario]["cargo"];
            echo "<h2>Bem-vindo, $usuario!</h2>";
            echo "<p>Seu cargo é: <strong>$cargo</strong></p>";
        } else {
            echo "<h3>!Senha incorreta!</h3>";
        }

    } else {
        echo "<h3>!Usuário não encontrado!</h3>";
    }
?>