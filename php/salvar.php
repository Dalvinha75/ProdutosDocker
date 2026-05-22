<?php

$con = new mysqli(
    "banco",
    "root",
    "root",
    "produtos"
);

$nome = $_POST['nome'];
$preco = str_replace(",", ".", $_POST['preco']);

$sql = "INSERT INTO produtos(nome, preco)
VALUES('$nome','$preco')";

$con->query($sql);

echo "Produto salvo!";
?>