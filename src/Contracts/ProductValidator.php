<?php

declare(strict_types=1);

namespace App\Contracts;

interface ProductValidator
{
    /**
     * @param array{name?:string,price?:float|string} $input
     */
    public function validate(array $input): array;
}
