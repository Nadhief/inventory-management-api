<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoryController extends BaseApiController
{
    public function __construct(
        protected CategoryService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $categories = $this->service->getAll(
            $request->only([
                'search',
                'sort',
                'direction',
                'is_active',
                'per_page',
            ])
        );

        return $this->successResponse([
            'items' => CategoryResource::collection($categories->items()),
            'pagination' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ],
        ], 'Categories retrieved successfully.');
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->service->create(
            $request->validated()
        );

        return $this->successResponse(
            new CategoryResource($category),
            'Category created successfully.',
            201
        );
    }

    public function show(int $id): JsonResponse
    {
        $category = $this->service->getById($id);

        return $this->successResponse(
            new CategoryResource($category),
            'Category retrieved successfully.'
        );
    }

    public function update(
        UpdateCategoryRequest $request,
        int $id
    ): JsonResponse {
        $category = $this->service->update(
            $id,
            $request->validated()
        );

        return $this->successResponse(
            new CategoryResource($category),
            'Category updated successfully.'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return $this->successResponse(
            null,
            'Category deleted successfully.'
        );
    }
}
