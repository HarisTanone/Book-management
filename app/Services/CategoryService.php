<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    public function getAllCategories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function getPaginatedCategories(int $perPage = 10): LengthAwarePaginator
    {
        return Category::orderBy('name')->paginate($perPage);
    }

    public function searchPaginatedCategories(
        string $search = '',
        int $perPage = 10,
        ?string $statusFilter = null
    ): LengthAwarePaginator {
        $query = Category::query();

        if ($statusFilter === 'active') {
            $query->where('status', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('status', false);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    public function createCategory(array $data): Category
    {
        try {
            DB::beginTransaction();

            $category = Category::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? true,
            ]);

            DB::commit();

            return $category;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function updateCategory(Category $category, array $data): bool
    {
        try {
            DB::beginTransaction();

            $updated = $category->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? $category->description,
                'status' => $data['status'] ?? $category->status,
            ]);

            DB::commit();

            return $updated;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function deleteCategory(Category $category): bool
    {
        try {
            DB::beginTransaction();

            $deleted = $category->delete();

            DB::commit();

            return $deleted;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function toggleStatus(Category $category): bool
    {
        try {
            $newStatus = !$category->status;
            $updated = $category->update(['status' => $newStatus]);

            return $updated;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function findCategory(int $id): Category
    {
        return Category::findOrFail($id);
    }
}
