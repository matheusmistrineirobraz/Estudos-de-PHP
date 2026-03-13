<?php

$produtos = [
    'Mouse' => 10,
    'Monitor' => 0,
    'Teclado' => 12,
    'Gabinete' => 7
];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="">
    <script src="index.js" defer></script>
    <title>Atividades PHP</title>
    <?php require_once('estilos\css.php') ?>

</head>

<body clas="">

    <section class="Main">
        <?php
        foreach ($produtos as $nome_produto => $em_estoque) {
            if ($em_estoque == 0 or null) {
                echo $nome_produto . " - Sem Estoque: " . $em_estoque . '<br>';
            } else {
                echo $nome_produto . " - Em Estoque: " . $em_estoque . '<br>';
            }
        }
        ?>

    </section>

</body>

</html>