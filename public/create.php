<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Application\ProductService;
use App\Domain\SimpleProductValidator;
use App\Infra\FileProductRepository;

$file = __DIR__ . '/../storage/products.txt';

$service = new ProductService(new FileProductRepository($file), new SimpleProductValidator());

$result = $service->create($_POST);

http_response_code($result['success'] ? 201 : 422);

if ($result['success']) {
    echo "Produto cadastrado com sucesso! <a href='products.php'>Ver lista</a>";
} else {
    echo "<h3>Erros:</h3><ul>";
    foreach ($result['errors'] as $e) {
        echo "<li>" . htmlspecialchars($e) . "</li>";
    }
    echo "</ul><a href='index.php'>Voltar</a>";
}
