<?php

function conexaoBD()
{
    $conn = mysql("localhost","root","","black_friday");
    return $conn;
}

function inserirJogo($nome,$precoOriginal,$precoPromocional)
{
    $conn = conexaoBD();
    // $a = "INSERT INTO jogos(Nome,PrecoOriginal,PrecoPromocional) VALUES $nome,$precoOriginal,$precoPromocional";
    
}

?>