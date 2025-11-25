<?php

function conexaoBD()
{
    $conn = new mysqli("localhost","root","","black_friday");
    return $conn;
}

function inserirJogo($nome,$precoOriginal,$precoPromocional)
{
    $conn = conexaoBD();
    $a = $conn->query("INSERT INTO jogos(Nome,PrecoOriginal,PrecoPromocional) VALUES ('$nome','$precoOriginal','$precoPromocional')");
}

function buscarTodosJogos()
{
    $conn = conexaoBD();
    $a = $conn->query("SELECT * FROM jogos");
    return $a;
}

?>