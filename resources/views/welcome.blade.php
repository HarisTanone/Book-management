<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Books Card -->
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                            <i class="fas fa-book text-blue-600 dark:text-blue-400 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Total Books</h3>
                        <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                            {{ \App\Models\Book::count() }}
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('books') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                        Manage Books →
                    </a>
                </div>
            </div>
        </div>

        <!-- Authors Card -->
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div
                            class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-edit text-green-600 dark:text-green-400 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Total Authors</h3>
                        <p class="text-3xl font-bold text-green-600 dark:text-green-400">
                            {{ \App\Models\Author::count() }}
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('authors') }}" class="text-sm text-green-600 dark:text-green-400 hover:underline">
                        Manage Authors →
                    </a>
                </div>
            </div>
        </div>

        <!-- Categories Card -->
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div
                            class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tags text-purple-600 dark:text-purple-400 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Total Categories</h3>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">
                            {{ \App\Models\Category::count() }}
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('categories') }}"
                        class="text-sm text-purple-600 dark:text-purple-400 hover:underline">
                        Manage Categories →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Active Books -->
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Active Books</dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">
                                {{ \App\Models\Book::where('status', true)->count() }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inactive Books -->
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-times-circle text-red-600 dark:text-red-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Inactive Books
                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">
                                {{ \App\Models\Book::where('status', false)->count() }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Categories -->
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-tag text-purple-600 dark:text-purple-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Active Categories
                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">
                                {{ \App\Models\Category::where('status', true)->count() }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Authors -->
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-indigo-600 dark:text-indigo-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">All Authors</dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">
                                {{ \App\Models\Author::count() }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Books -->
    <div
        class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Books</h3>
                <a href="{{ route('books') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                    View All →
                </a>
            </div>
        </div>
        <div class="p-6">
            @php
                $recentBooks = \App\Models\Book::with(['category', 'author'])
                    ->latest()
                    ->limit(5)
                    ->get();
            @endphp

            @if ($recentBooks->count() > 0)
                <div class="space-y-4">
                    @foreach ($recentBooks as $book)
                        <div
                            class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                            <div class="flex items-center space-x-4">
                                <div
                                    class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-book text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $book->bookname }}
                                    </h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        by {{ $book->author->name }} • {{ $book->category->name }}
                                    </p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 font-mono">
                                        ISBN: {{ $book->isbn }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                @if ($book->status)
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        <span class="w-2 h-2 bg-green-400 rounded-full mr-1"></span>
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                        <span class="w-2 h-2 bg-red-400 rounded-full mr-1"></span>
                                        Inactive
                                    </span>
                                @endif
                                <span class="text-xs text-gray-400 dark:text-gray-500">
                                    {{ $book->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-book text-gray-300 dark:text-gray-600 text-4xl mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400 text-lg mb-2">No books added yet</p>
                    <p class="text-gray-400 dark:text-gray-500 text-sm mb-4">Start by adding your first book to the
                        library</p>
                    <a href="{{ route('books') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        Add First Book
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                            <i class="fas fa-book text-blue-600 dark:text-blue-400"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">Add New Book</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Add a new book to your library</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('books') }}"
                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-blue-700 dark:text-blue-400 bg-blue-100 dark:bg-blue-900 hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors">
                        Go to Books
                    </a>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div
                            class="w-8 h-8 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-green-600 dark:text-green-400"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">Add New Author</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Register a new author</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('authors') }}"
                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-green-700 dark:text-green-400 bg-green-100 dark:bg-green-900 hover:bg-green-200 dark:hover:bg-green-800 transition-colors">
                        Go to Authors
                    </a>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div
                            class="w-8 h-8 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tag text-purple-600 dark:text-purple-400"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">Add New Category</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Create a new book category</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('categories') }}"
                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-purple-700 dark:text-purple-400 bg-purple-100 dark:bg-purple-900 hover:bg-purple-200 dark:hover:bg-purple-800 transition-colors">
                        Go to Categories
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
