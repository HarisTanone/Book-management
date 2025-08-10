<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BookService
{
    public function getAllBooks(): Collection
    {
        return Book::with(['category', 'author'])->orderBy('bookname')->get();
    }

    public function getPaginatedBooks(int $perPage = 10): LengthAwarePaginator
    {
        return Book::with(['category', 'author'])->orderBy('bookname')->paginate($perPage);
    }

    public function searchPaginatedBooks(
        string $search = '',
        int $perPage = 10,
        ?string $statusFilter = null
    ): LengthAwarePaginator {
        $query = Book::with(['category', 'author']);

        if ($statusFilter === 'active') {
            $query->where('status', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('status', false);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('bookname', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('author', function ($authorQuery) use ($search) {
                        $authorQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        return $query->orderBy('bookname')->paginate($perPage);
    }

    public function createBook(array $data): Book
    {
        try {
            DB::beginTransaction();

            $book = Book::create([
                'bookname' => $data['bookname'],
                'isbn' => $data['isbn'],
                'category_id' => $data['category_id'],
                'author_id' => $data['author_id'],
                'status' => $data['status'] ?? true,
            ]);

            DB::commit();

            return $book;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function updateBook(Book $book, array $data): bool
    {
        try {
            DB::beginTransaction();

            $updated = $book->update([
                'bookname' => $data['bookname'],
                'isbn' => $data['isbn'],
                'category_id' => $data['category_id'],
                'author_id' => $data['author_id'],
                'status' => $data['status'] ?? $book->status,
            ]);

            DB::commit();

            return $updated;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function deleteBook(Book $book): bool
    {
        try {
            DB::beginTransaction();

            $deleted = $book->delete();

            DB::commit();

            return $deleted;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function toggleStatus(Book $book): bool
    {
        try {
            $newStatus = !$book->status;
            $updated = $book->update(['status' => $newStatus]);

            return $updated;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function findBook(int $id): Book
    {
        return Book::with(['category', 'author'])->findOrFail($id);
    }

    public function getActiveCategories(): Collection
    {
        return Category::where('status', true)->orderBy('name')->get(['id', 'name']);
    }

    public function getActiveAuthors(): Collection
    {
        return Author::orderBy('name')->get(['id', 'name']);
    }
}
