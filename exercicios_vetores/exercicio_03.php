<?php
    $produto = [
        "Nome" => "Notebook",
        "Preco" => 3500,
        "Estoque" => 12
    ];

    foreach ($produto as $chave => $valor) {
        echo "$chave: $valor <br>";
    }
?>