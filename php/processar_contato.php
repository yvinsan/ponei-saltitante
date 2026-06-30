<?php

require_once __DIR__ . '/config.php';

$conexao = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

$nome    = $_POST["nome"];
$email   = $_POST["email"];
$assunto = $_POST["assunto"];
$mensagem = $_POST["mensagem"];

$sql = "INSERT INTO tb_contato (nome, email, assunto, mensagem)
        VALUES ('$nome', '$email', '$assunto', '$mensagem')";

if (mysqli_query($conexao, $sql)) {
    header("Location: ../contato.html?enviado=1");
} else {
    header("Location: ../contato.html?enviado=0");
}

mysqli_close($conexao);

?>