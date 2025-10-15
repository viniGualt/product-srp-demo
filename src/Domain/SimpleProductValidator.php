<?php

declare(strict_types=1);

namespace App\Domain;

use App\Contracts\ProductValidator;

class SimpleProductValidator implements ProductValidator
{
    public function validate(array $input): array
    {
        $errors = [];

        $name = trim($input['name'] ?? '');
        $price = $input['price'] ?? null;

        if ($name === '' || strlen($name) < 2 || strlen($name) > 100) {
            $errors[] = 'O nome deve ter entre 2 e 100 caracteres.';
        }

        if (!is_numeric($price) || $price < 0) {
            $errors[] = 'O preço deve ser um número não negativo.';
        }

        return ['valid' => empty($errors), 'errors' => $errors];
    }
}
