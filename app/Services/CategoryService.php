<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $repository
    ) {}

    public function getAll(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function getById(int $id): Category
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Category
    {
        return DB::transaction(function () use ($data) {
            return $this->repository->create($data);
        });
    }

    public function update(int $id, array $data): Category
    {
        return DB::transaction(function () use ($id, $data) {

            $category = $this->repository->findById($id);

            $this->repository->update($category, $data);

            return $category->refresh();
        });
    }
    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {

            $category = $this->repository->findById($id);

            $this->repository->delete($category);
        });
    }
}
