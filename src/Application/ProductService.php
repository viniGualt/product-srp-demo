<?php

declare(strict_types=1);

namespace App\Application;

use App\Contracts\ProductRepository;
use App\Contracts\ProductValidator;

final class ProductService
{
    private ProductRepository $repository;
    private ProductValidator $validator;

    public function __construct(ProductRepository $repository, ProductValidator $validator)
    {
        $this->repository = $repository;
        $this->validator = $validator;
    }

    /**
     * @param array{name?:string,price?:float|string} $input
     */
    public function create(array $input): array
    {
        $validation = $this->validator->validate($input);
        if (!$validation['valid']) {
            return ['success' => false, 'errors' => $validation['errors']];
        }

        $products = $this->repository->findAll();
        $nextId = empty($products) ? 1 : ((int) end($products)['id'] + 1);

        $product = [
            'id' => $nextId,
            'name' => trim((string) $input['name']),
            'price' => (float) $input['price'],
        ];

        $this->repository->save($product);
        return ['success' => true, 'product' => $product];
    }

    public function list(): array
    {
        return $this->repository->findAll();
    }
}
