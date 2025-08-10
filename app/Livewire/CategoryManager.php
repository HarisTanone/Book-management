<?php

namespace App\Livewire;

use App\Services\CategoryService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class CategoryManager extends Component
{
    use WithPagination;

    public $showDeleteModal = false;
    public $deleteId = null;
    public $deleteName = '';

    public $showOffcanvas = false;
    public $isEdit = false;

    public $categoryId;
    public $name = '';
    public $description = '';
    public $status = true;

    public $search = '';
    public $statusFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    protected $categoryService;

    public function boot(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:categories,name,' . $this->categoryId,
            'description' => 'nullable|string|max:1000',
            'status' => 'boolean',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Category name is required.',
            'name.unique' => 'Category name already exists.',
            'name.max' => 'Category name cannot exceed 255 characters.',
            'description.max' => 'Description cannot exceed 1000 characters.',
        ];
    }

    public function render()
    {
        $categories = $this->categoryService->searchPaginatedCategories(
            $this->search,
            10,
            $this->statusFilter ?: null
        );

        return view('livewire.category-manager', compact('categories'));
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
            $category = $this->categoryService->findCategory($id);
            $this->categoryId = $category->id;
            $this->name = $category->name;
            $this->description = $category->description;
            $this->status = $category->status;
            $this->isEdit = true;
            $this->showOffcanvas = true;
            $this->dispatch('focus-first-input');
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: 'Category not found.', type: 'error');
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => trim($this->name),
            'description' => !empty($this->description) ? trim($this->description) : null,
            'status' => $this->status,
        ];

        try {
            if ($this->isEdit) {
                $category = $this->categoryService->findCategory($this->categoryId);
                $this->categoryService->updateCategory($category, $data);
                $message = 'Category updated successfully!';
            } else {
                $this->categoryService->createCategory($data);
                $message = 'Category created successfully!';
            }

            $this->dispatch('show-toast', message: $message, type: 'success');
            $this->resetForm();
            $this->showOffcanvas = false;
            $this->refreshCategories();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
        }
    }

    public function confirmDelete($id)
    {
        $category = $this->categoryService->findCategory($id);
        $this->deleteId = $id;
        $this->deleteName = $category->name;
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
            $category = $this->categoryService->findCategory($id);
            $this->categoryService->deleteCategory($category);
            $this->dispatch('show-toast', message: 'Category deleted successfully!', type: 'success');
            $this->showDeleteModal = false;
            $this->deleteId = null;
            $this->deleteName = '';
            $this->refreshCategories();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
            $this->showDeleteModal = false;
        }
    }

    public function toggleStatus($id)
    {
        try {
            $category = $this->categoryService->findCategory($id);
            $this->categoryService->toggleStatus($category);
            $statusText = $category->fresh()->status ? 'activated' : 'deactivated';
            $this->dispatch('show-toast', message: "Category {$statusText} successfully!", type: 'success');
            $this->refreshCategories();
        } catch (\Exception $e) {
            $this->dispatch('show-toast', message: $e->getMessage(), type: 'error');
        }
    }

    #[On('refreshCategories')]
    public function refreshCategories() {}

    public function resetForm()
    {
        $this->reset(['categoryId', 'name', 'description', 'status']);
        $this->status = true;
        $this->resetErrorBag();
    }

    public function closeOffcanvas()
    {
        $this->showOffcanvas = false;
        $this->resetForm();
    }
}
