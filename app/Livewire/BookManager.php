<?php

namespace App\Livewire;

use App\Services\BookService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class BookManager extends Component
{
    use WithPagination;

    public $showDeleteModal = false;
    public $deleteId = null;
    public $deleteName = '';

    public $showOffcanvas = false;
    public $isEdit = false;

    public $bookId;
    public $bookname = '';
    public $isbn = '';
    public $category_id = '';
    public $author_id = '';
    public $status = true;

    public $search = '';
    public $statusFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    protected $bookService;

    public function boot(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    public function rules()
    {
        return [
            'bookname' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn,' . $this->bookId,
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'status' => 'boolean',
        ];
    }

    public function messages()
    {
        return [
            'bookname.required' => 'Book name is required.',
            'bookname.max' => 'Book name cannot exceed 255 characters.',
            'isbn.required' => 'ISBN is required.',
            'isbn.unique' => 'ISBN already exists.',
            'isbn.max' => 'ISBN cannot exceed 255 characters.',
            'category_id.required' => 'Category is required.',
            'category_id.exists' => 'Selected category is invalid.',
            'author_id.required' => 'Author is required.',
            'author_id.exists' => 'Selected author is invalid.',
        ];
    }

    public function render()
    {
        $books = $this->bookService->searchPaginatedBooks(
            $this->search,
            10,
            $this->statusFilter ?: null
        );

        $categories = $this->bookService->getActiveCategories();
        $authors = $this->bookService->getActiveAuthors();

        return view('livewire.book-manager', compact('books', 'categories', 'authors'));
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->showOffcanvas = true;
        $this->dispatch('focus-first-input');
    }

    public function edit($id)
    {
        try {
            $book = $this->bookService->findBook($id);
            $this->bookId = $book->id;
            $this->bookname = $book->bookname;
            $this->isbn = $book->isbn;
            $this->category_id = $book->category_id;
            $this->author_id = $book->author_id;
            $this->status = $book->status;
            $this->isEdit = true;
            $this->showOffcanvas = true;
            $this->dispatch('focus-first-input');
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: 'Book not found.', type: 'error');
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'bookname' => trim($this->bookname),
            'isbn' => strtoupper(trim($this->isbn)),
            'category_id' => $this->category_id,
            'author_id' => $this->author_id,
            'status' => $this->status,
        ];

        try {
            if ($this->isEdit) {
                $book = $this->bookService->findBook($this->bookId);
                $this->bookService->updateBook($book, $data);
                $message = 'Book updated successfully!';
            } else {
                $this->bookService->createBook($data);
                $message = 'Book created successfully!';
            }

            $this->dispatch('show-toast', message: $message, type: 'success');
            $this->resetForm();
            $this->showOffcanvas = false;
            $this->refreshBooks();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
        }
    }

    public function confirmDelete($id)
    {
        $book = $this->bookService->findBook($id);
        $this->deleteId = $id;
        $this->deleteName = $book->bookname;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->deleteId = null;
        $this->deleteName = '';
    }

    public function delete($id = null)
    {
        try {
            $id = $id ?? $this->deleteId;
            $book = $this->bookService->findBook($id);
            $this->bookService->deleteBook($book);
            $this->dispatch('show-toast', message: 'Book deleted successfully!', type: 'success');
            $this->showDeleteModal = false;
            $this->deleteId = null;
            $this->deleteName = '';
            $this->refreshBooks();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
            $this->showDeleteModal = false;
        }
    }

    public function toggleStatus($id)
    {
        try {
            $book = $this->bookService->findBook($id);
            $this->bookService->toggleStatus($book);
            $statusText = $book->fresh()->status ? 'activated' : 'deactivated';
            $this->dispatch('show-toast', message: "Book {$statusText} successfully!", type: 'success');
            $this->refreshBooks();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
        }
    }

    #[On('refreshBooks')]
    public function refreshBooks() {}

    public function resetForm()
    {
        $this->reset(['bookId', 'bookname', 'isbn', 'category_id', 'author_id', 'status']);
        $this->status = true;
        $this->resetErrorBag();
    }

    public function closeOffcanvas()
    {
        $this->showOffcanvas = false;
        $this->resetForm();
    }
}
