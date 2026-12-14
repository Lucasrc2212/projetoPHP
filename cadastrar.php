<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
        include_once("navbar.php");
    ?>

    <h2>Cadastrar Produtos</h2>
    <form action="cadastrar_back.php" method="POST">
        Nome: <input name="nome" type="text" value= "<?= $_SESSION['old']['nome'] ?? '' ?>"><br>

        Categoria: <input name="categoria" type="text" value= "<?= $_SESSION['old']['categoria'] ?? '' ?>"><br>

        Preço: <input name="preco" type="number" value= "<?= $_SESSION['old']['preco'] ?? '' ?>"><br>

        Peso: <input name="peso" type="number" value= "<?= $_SESSION['old']['peso'] ?? '' ?>"><br>

        Validade: <input name="validade" type="date" value= "<?= $_SESSION['old']['validade'] ?? '' ?>"><br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <div class="erros">
      <?php
        
        if ( isset($_SESSION['erros'] )) {
             foreach($_SESSION['erros'] as $erro){
                echo("<p>$erro</p>");
            }
                unset($_SESSION['erros']);
        }
       
      ?>
    </div>

    <p><a href="produtos.php">Ver produtos!</a></p>
</body>
</html>