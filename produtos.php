<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
        include_once("navbar.php");
    ?>

    <h1>Produtos</h1>

    <table border>
        <tr>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Peso</th>
            <th>Validade</th>
        </tr>
        <?php  

            // CONECTAR COM O BANCO
            include_once('conexao.php');

            //PESQUISAR PRODUTOS
            $sql = "SELECT * FROM produtos";
            $resultados = $conexao->query($sql);
            
            //MONTAR TABELA
            while($produto = mysqli_fetch_assoc($resultados) ){
                echo('<tr>
                <td>'.$produto['nome'].'</td>
                <td>'.$produto['categoria'].'</td>
                <td>'.$produto['preco'].'</td>
                <td>'.$produto['peso'].'</td>
                <td>'.$produto['validade'].'</td>
                </tr>');

            }

        ?>
    </table>
    <p><a href="cadastrar.php">Adicionar Produtos!</a></p>

</body>
</html>