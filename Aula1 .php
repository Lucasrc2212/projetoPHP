<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 1</title>
</head>
<body>
    
    <h1>Aula 1 PHP</h1>
    <hr>

    <?php
    //comentario de uma linha
    /* Comentario de
    duas linhas */

        echo('<p>Mensagem pelo PHP</p>');

        $a = 5;
        $b = 2;

        echo('A vale '.$a);
        echo(' e B vale '.$b.'<br>');

        $c = $a + $b;

        echo("O c vale $c");

        /*
            ======OPERADORES MATEMÁTICOS======

            -Adição                +
            -Subtração             -
            -Multiplicação         *
            -Divisão               /
            -Potenciação           **
            -Resto de divisão      %
            -Raís quadrada/cubica  x ** (1/2, 1/3...)
        */
            /*
                ESTRUTURAS CONDICIONAIS

                -If           Se
                -else if      Senão se
                -else         Senão
                
            */

        echo('<hr>');

        $sorteio = rand(1, 100);
        echo($sorteio);

        if($sorteio == 76){
            echo(' Ganhou!');
        }else if($sorteio == 54){
            echo(' Ganhou!');
        }else{
            echo(' Perdeu!');
        }

    ?>

</body>
</html>