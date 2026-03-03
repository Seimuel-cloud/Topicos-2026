<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Calculadora</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <div id="calculadora">
            <h2>Calculadora</h2>
                <form method="POST">
                    Aluno:<br>
                    <input type="text" name="aluno" required><br><br>
                    Média Final:<br>
                    <input type="text" name="nota" required><br><br><br>
                    <input type="submit" value="Calcular" id="botao">
                </form><br>
        </div>
        <div id="resultado">
            <?php 
                $aluno = $_POST['aluno'];
                $nota = $_POST['nota'];

                if ($nota < 1.7) {
                    echo "<h3>Resultado:</h3>
                    <b>Aluno:</b> $aluno <br>
                    <b>Situação:</b> <b style='color: red;'>Reprovado</b>, não poderá realizar o exame<br>";
                } 
                if ($nota >= 7) {
                    echo "<h3>Resultado:</h3>
                        <b>Aluno:</b> $aluno <br>
                        <b>Situação:</b> <b style='color: green;'>Aprovado</b> <br>";
                } 
                if ($nota < 7 and $nota >= 1.7) {
                    echo "<h3>Resultado:</h3>
                        <b>Aluno:</b> $aluno <br>
                    <b>Situação:</b> <b style='color: orange;'>Exame</b> <br>
                        <b>Nota necessária para aprovação:</b> ".((50-(6*$nota))/4)."<br>";
                }
            ?>
        <div>
    </body>

</html>
