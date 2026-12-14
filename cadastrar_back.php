<?php

session_start();

// CONECTAR COM OBANCO
include_once('conexao.php');

// COLETANDO DADOS
$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$preco = $_POST['preco'];
$peso = $_POST['peso'];
$validade = $_POST['validade']; 

$_SESSION['old'] = $_POST;

date_default_timezone_set('America/Sao_Paulo');
$datavalidade = new DateTime($validade);

$dataatual = new DateTime();

// VALIDAÇÃO
$erros = [];

if( empty($nome) || empty($categoria) || empty($preco) || empty($peso) || empty($validade)){
    $erros[] = 'Formulário incompleto!';
   
}
if( strlen($nome) < 3){
    $erros[] = 'Nome muito curto!';
}
if( strlen($categoria) < 5){
    $erros[] = 'Categoria muito curta!';
}
if( $preco <= 0){
    $erros[] = 'Preço inválido!';
}
if( $peso <= 0){
    $erros[] = 'Peso inválido!';
}
if( $dataatual > $datavalidade ){
    $erros[] = 'O produto está fora de validade!';
}

if( empty($erros)){
    //CADASTRAR NO BANCO
    $sql = "INSERT INTO produtos (nome, categoria, preco, peso, validade) VALUES ('$nome', '$categoria', '$preco', '$peso', '$validade')";
    unset($_SESSION['old']);
    $conexao->query($sql);
    header('Location: produtos.php');
}else{
    
    $_SESSION['erros'] = $erros;
    header('Location: cadastrar.php');
}






?>