<?php

namespace App\Services;

use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\SupplierRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SupplierService
{
    public function __construct(
        protected SupplierRepositoryInterface $repository
    ) {}

    public function getAll(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function getById(int $id): Supplier
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Supplier
    {
        return DB::transaction(function () use ($data) {
            return $this->repository->create($data);
        });
    }

    public function update(int $id, array $data): Supplier
    {
        return DB::transaction(function () use ($id, $data) {

            $supplier = $this->repository->findById($id);

            return $this->repository->update($supplier, $data);
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {

            $supplier = $this->repository->findById($id);

            $this->repository->delete($supplier);
        });
    }
}
