<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="formulario">
            <p>Tabuada Personalizada</p>
            <p>Defina o numero para gerar uma Tabuada</p>
    
            <form method="get">
                <label for="numero">Numero:</label>
                <input type="number" name="numero" id="numero" required>
                <label for="tamanho">tamanho da tabuada:</label>
                <input type="number" name="tamanho" id="tamanho" required>
                <input type="submit" value="Gerar Tabuada">
            </form>

        </div>

        <div class="resultado">
            <?php
            if (!empty($_GET['numero']) && !empty($_GET['tamanho'])) {
                $numero = intval($_GET['numero']);
                $tamanho = intval($_GET['tamanho']);

                $i = 1;
                while ($i <= $tamanho) {
                    $resultado = $numero * $i;


            ?>
                    <p><?= $numero ?> X <?= $i ?> = <?= $resultado ?></p>


                <?php $i++;
                } ?>
            <?php } ?>


        </div>
    </div>
</body>

</html>