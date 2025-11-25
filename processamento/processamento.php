<?php
include "funcoesBD.php";

if(isset($_POST['inputNome']) && isset($_POST['inputPOriginal']) && isset($_POST['inputPPromocional']))
{
    $nome = $_POST['inputNome'];
    $pOriginal = $_POST['inputPOriginal'];
    $pPromo = $_POST['inputPPromocional'];

    inserirJogo($nome,$pOriginal,$pPromo);
    header('Location: ./index.php');
    die();
}

?>