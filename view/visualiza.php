<?php
    include "../processamento/funcoesBD.php";
    $todosJogos = buscarTodosJogos(); 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizualizar</title>
</head>
<body>
    <a href="../">Voltar</a>
    <?php
        while($row = $todosJogos->fetch_assoc()){
        echo " 
            <div>
                <h1>".$row["id"]."-".$row["Nome"]."</h1>
                <p>Preço Original: ".$row["PrecoOriginal"]."</p>
                <p>Preço Promocional: ".$row["PrecoPromocional"]."</p>
            </div>
        ";}
    ?>
</body>
</html>