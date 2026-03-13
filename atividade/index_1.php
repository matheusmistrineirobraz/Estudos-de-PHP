<?php
$languages = ['Python', 'Php', 'Ruby', 'TypeScript'];

$alunos = [
    'Ana' => 8,
    'Matheus' => 10,
    'João' => 3,
    'Lucas' => 5,
    'Marcio' => 7
];


$usuario = [
    'Nome' => 'Matheus',
    'CPF' => '100.984.039-82',
    'Idade' => 18,
    'Cidade' => 'Curitiba'
];

$numeros = [2, 5, 8, 11, 14, 17];
$contador = 0;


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

        $show = implode(', ', $languages);
        echo $show."<br>";
        echo "<BR>" . '<hr>' . "<BR>";


        foreach ($alunos as $chave => $notas) {
            if ($notas >= 7) {
                echo $chave . ' - Aprovado' . "<br>";
            } else {
                echo $chave . ' - Reprovado' . "<br>";
            }
        }
        echo "<BR>" . '<hr>' . "<BR>";

        foreach ($usuario as $campos => $info) {
            echo $campos . ": " . $info . "<br>";
        }
        echo "<BR>" . '<hr>' . "<BR>";


        foreach ($numeros as $numero) {
            if ($numero % 2 == 0) {
                $contador++;
            };
        };
        echo "Total: " . $contador.'<br>';
        echo "<BR>".'<hr>'."<BR>";

         foreach ($numeros as $fatores => $valor) {
            if ($fatores % 2 == 0) {
                $soma = $valor + $valor;
            };
        };
        echo "Total: ".$soma;

        ?>

    </section>

</body>

</html>