<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Quizzes
            </h2>

            <x-button-link href="{{ route('educator.quizzes.create') }}">
                Create Quiz
            </x-button-link>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-200 rounded text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <x-card>
                <form method="GET" action="{{ route('educator.quizzes.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search quizzes..."
                            class="border-gray-300 rounded-md shadow-sm w-full"
                        >

                        <select name="category_id" class="border-gray-300 rounded-md shadow-sm w-full">
                            <option value="">All topics</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="sort" class="border-gray-300 rounded-md shadow-sm w-full">
                            <option value="">Newest</option>
                            <option value="liked" {{ request('sort') === 'liked' ? 'selected' : '' }}>
                                Most liked
                            </option>
                        </select>

                        <div class="flex flex-col sm:flex-row gap-2">
                            <button type="submit" class="px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                                Filter
                            </button>

                            <a href="{{ route('educator.quizzes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300 text-center">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </x-card>

            <x-card>
                @if ($quizzes->count())
                    <div class="space-y-4">
                        @foreach ($quizzes as $quiz)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ $quiz->title }}
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ $quiz->description ?: 'No description provided.' }}
                                        </p>

                                        <p class="text-sm text-gray-500 mt-2">
                                            Topic: {{ $quiz->category->name ?? 'No topic selected' }}
                                        </p>
                                    </div>

                                    <x-button-link href="{{ route('educator.quizzes.show', $quiz) }}">
                                        Manage
                                    </x-button-link>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                                    <div class="bg-gray-100 border border-gray-200 rounded p-3">
                                        <p class="text-sm text-gray-600">Questions</p>
                                        <p class="text-xl font-bold text-gray-900">{{ $quiz->questions_count }}</p>
                                    </div>

                                    <div class="bg-gray-100 border border-gray-200 rounded p-3">
                                        <p class="text-sm text-gray-600">Attempts</p>
                                        <p class="text-xl font-bold text-gray-900">{{ $quiz->attempts_count }}</p>
                                    </div>

                                    <div class="bg-gray-100 border border-gray-200 rounded p-3">
                                        <p class="text-sm text-gray-600">Likes</p>
                                        <p class="text-xl font-bold text-gray-900">{{ $quiz->likes_count }}</p>
                                    </div>

                                    <div class="bg-gray-100 border border-gray-200 rounded p-3">
                                        <p class="text-sm text-gray-600">Bookmarks</p>
                                        <p class="text-xl font-bold text-gray-900">{{ $quiz->bookmarks_count }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $quizzes->links() }}
                    </div>
                @else
                    <div>
                        <p class="text-gray-600">
                            You have not created any quizzes yet.
                        </p>

                        <div class="mt-4">
                            <x-button-link href="{{ route('educator.quizzes.create') }}">
                                Create your first quiz
                            </x-button-link>
                        </div>
                    </div>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>