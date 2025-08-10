<?php

namespace App\Services;

use App\Models\Author;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AuthorService
{
    public function getAllAuthors(): Collection
    {
        return Author::orderBy('name')->get();
    }

    public function getPaginatedAuthors(int $perPage = 10): LengthAwarePaginator
    {
        return Author::orderBy('name')->paginate($perPage);
    }

    public function searchPaginatedAuthors(
        string $search = '',
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = Author::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    public function createAuthor(array $data): Author
    {
        try {
            DB::beginTransaction();

            $author = Author::create([
                'name' => $data['name'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            DB::commit();

            return $author;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function updateAuthor(Author $author, array $data): bool
    {
        try {
            DB::beginTransaction();

            $updated = $author->update([
                'name' => $data['name'],
                'date_of_birth' => $data['date_of_birth'] ?? $author->date_of_birth,
                'address' => $data['address'] ?? $author->address,
            ]);

            DB::commit();

            return $updated;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function deleteAuthor(Author $author): bool
    {
        try {
            DB::beginTransaction();

            $deleted = $author->delete();

            DB::commit();

            return $deleted;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findAuthor(int $id): Author
    {
        return Author::findOrFail($id);
    }
}
