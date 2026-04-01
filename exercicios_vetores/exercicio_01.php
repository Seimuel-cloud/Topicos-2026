<?php
    $vetor = ["Banana", "Uva", "Cereja", "Abacaxi", "Laranja"];
    foreach ($vetor as $frutas)  {
        echo $frutas . "<br>";
    }

    $vetor [] = "Manga";
    echo "<br>Com nova fruta:<br>";
    foreach ($vetor as $frutas) {
        echo $frutas . "<br>";
    }
?>