<?php
    $numeros = ["20", "80", "140", "200", "260"];
    foreach ($numeros as $num)  {
        echo $num . ', ';
    }

    echo "<br>Sem o terceiro numero:<br>";
    unset($numeros[2]);
    foreach ($numeros as $num) {
    echo $num . ', ';
    }
?>