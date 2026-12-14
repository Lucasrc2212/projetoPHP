<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 2</title>
</head>
<body>

    <H1>Aula 2 de PHP</H1>
    
    <form action="" method="POST">
        <input name="Nome" type="text" placeholder="Digite seu nome:"> <br>
        <input name="Idade" type="number" placeholder="Digite sua idade:"> <br>
        <input name="Cidade" type="text" placeholder="Digite sua cidade:"> <br> <br>
        <button type="submit">Enviar</button>
    </form><br>

    <?php
        $nome = @$_POST['Nome'];
        $idade = @$_POST['Idade'];
        $cidade = @$_POST['Cidade'];
        echo("Você é o $nome, sua idade é de $idade anos e você mora em $cidade");

    ?>

    <hr>

    <h2>Tarefa</h2>

    <form action="" method="POST">
        <input name="número1" type="number" placeholder="Digite um número">
        <input name="número2" type="number" placeholder="Digite outro número">
        <button type="submit">Somar</button>
    </form>
    <br>
    <?php

    $n1 = @$_POST["número1"];
    $n2 = @$_POST["número2"];
    echo('(PHP) A soma dos dois número é '.$n1 + $n2);

    ?>
    <p>(HTML) A soma ficom <?=$n1+$n2?></p>

</body>
</html>