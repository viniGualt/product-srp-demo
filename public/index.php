<?php 

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php'; 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form action="create.php" method="post">
        <label>Nome: <input type="text" name="name" required></label><br><br>
        <label>Preço: <input type="number" step="0.01" name="price" required></label><br><br>
        <button type="submit">Cadastrar</button>
    </form>
    <p><a href="products.php">Ver produtos cadastrados</a></p>
</body>
</html>
