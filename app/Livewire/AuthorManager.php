<?php

namespace App\Livewire;

use App\Services\AuthorService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class AuthorManager extends Component
{
    use WithPagination;

    public $showDeleteModal = false;
    public $deleteId = null;
    public $deleteName = '';

    public $showOffcanvas = false;
    public $isEdit = false;

    public $authorId;
    public $name = '';
    public $date_of_birth = '';
    public $address = '';

    public $search = '';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    protected $authorService;

    public function boot(AuthorService $authorService)
    {
        $this->authorService = $authorService;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:authors,name,' . $this->authorId,
            'date_of_birth' => 'nullable|date|before:today',
            'address' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Author name is required.',
            'name.unique' => 'Author name already exists.',
            'name.max' => 'Author name cannot exceed 255 characters.',
            'date_of_birth.date' => 'Please enter a valid date.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'address.max' => 'Address cannot exceed 500 characters.',
        ];
    }

    public function render()
    {
        $authors = $this->authorService->searchPaginatedAuthors(
            $this->search,
            10
        );

        return view('livewire.author-manager', compact('authors'));
    }

    public function updatedSearch()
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
            $author = $this->authorService->findAuthor($id);
            $this->authorId = $author->id;
            $this->name = $author->name;
            $this->date_of_birth = $author->date_of_birth ? $author->date_of_birth->format('Y-m-d') : '';
            $this->address = $author->address;
            $this->isEdit = true;
            $this->showOffcanvas = true;
            $this->dispatch('focus-first-input');
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: 'Author not found.', type: 'error');
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => trim($this->name),
            'date_of_birth' => !empty($this->date_of_birth) ? $this->date_of_birth : null,
            'address' => !empty($this->address) ? trim($this->address) : null,
        ];

        try {
            if ($this->isEdit) {
                $author = $this->authorService->findAuthor($this->authorId);
                $this->authorService->updateAuthor($author, $data);
                $message = 'Author updated successfully!';
            } else {
                $this->authorService->createAuthor($data);
                $message = 'Author created successfully!';
            }

            $this->dispatch('show-toast', message: $message, type: 'success');
            $this->resetForm();
            $this->showOffcanvas = false;
            $this->refreshAuthors();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
        }
    }

    public function confirmDelete($id)
    {
        $author = $this->authorService->findAuthor($id);
        $this->deleteId = $id;
        $this->deleteName = $author->name;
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
            $author = $this->authorService->findAuthor($id);
            $this->authorService->deleteAuthor($author);
            $this->dispatch('show-toast', message: 'Author deleted successfully!', type: 'success');
            $this->showDeleteModal = false;
            $this->deleteId = null;
            $this->deleteName = '';
            $this->refreshAuthors();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
            $this->showDeleteModal = false;
        }
    }

    #[On('refreshAuthors')]
    public function refreshAuthors() {}

    public function resetForm()
    {
        $this->reset(['authorId', 'name', 'date_of_birth', 'address']);
        $this->resetErrorBag();
    }

    public function closeOffcanvas()
    {
        $this->showOffcanvas = false;
        $this->resetForm();
    }
}
