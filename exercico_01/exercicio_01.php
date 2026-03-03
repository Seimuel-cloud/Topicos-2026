<?php
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $idade = $_POST['idade'];
    $sexo = $_POST['sexo'];

    if ($idade > 18) {
        echo "<h3>Resultado:</h3>
           Nome: $nome <br>
            Minha idade é: $idade <br>
            Sexo: $sexo <br>
            Endereço: $endereco <br>";
    } else {
        echo "<h3>Resultado:</h3>
            Nome: $nome <br>
            Menor de idade
       ";
    }
?>