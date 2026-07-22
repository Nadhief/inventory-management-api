<?php

namespace App\Services;

use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BrandService
{
    public function __construct(
        protected BrandRepositoryInterface $repository
    ) {}

    public function getAll(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function getById(int $id): Brand
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Brand
    {
        return DB::transaction(function () use ($data) {
            return $this->repository->create($data);
        });
    }

    public function update(int $id, array $data): Brand
    {
        return DB::transaction(function () use ($id, $data) {

            $brand = $this->repository->findById($id);

            return $this->repository->update($brand, $data);
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {

            $brand = $this->repository->findById($id);

            $this->repository->delete($brand);
        });
    }
}
