<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 3</title>
</head>
<body>
    <h1>Banco de Dados</h1>
    <p>Um banco de dados é um local onde armazenamos informações de forma organizada. Exemplos:</p>
    <ul>
        <li>Listas de alunos</li>
        <li>Produtos de uma loja</li>
        <li>Usuário de um sistema</li>
    </ul>

    <h1>MySQL</h1>
    <p>O MySQL é um sistema gerenciador de banco de dados. Ele permite:</p>
    <ul>
        <li>Criar tabelas</li>
        <li>Inserir, editar e apagar dados</li>
        <li>Fazer consultas</li>
    </ul>

    <hr>

    <h2>Exemplo de estrutura de tabela</h2>
    <b>Funcionários:</b>
    <table border>
        <tr>
            <th>id</th>
            <th>nome</th>
            <th>idade</th>
        </tr>
        <tr>
            <td>0</td>
            <td>João</td>
            <td>20</td>
        </tr>
        <tr>
            <td>1</td>
            <td>Maria</td>
            <td>22</td>
        </tr>
    </table>

    <hr>

    <h1>CRUD</h1>
    <ul>
        <li>Create - INSERT INTO pessoas (nome, idade) - VALUES ('Ana', 18);</li>
        <li>Read - SELECT * FROM pessoas;</li>
        <li>Update - UPDATE pessoas SET idade = 20 WHERE id = 1;</li>
        <li>Delete -    </li>
    </ul>
</body>
</html>