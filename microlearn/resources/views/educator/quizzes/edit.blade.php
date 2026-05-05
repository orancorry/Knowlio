<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Quiz
            </h2>

            <a href="{{ route('educator.quizzes.show', $quiz) }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Back to Quiz
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <x-card>
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-200 rounded">
                        <ul class="list-disc pl-5 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('educator.quizzes.update', $quiz) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="title" class="block font-medium text-sm text-gray-700 mb-1">
                            Title
                        </label>

                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title', $quiz->title) }}"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                            required
                        >
                    </div>

                    <div>
                        <label for="description" class="block font-medium text-sm text-gray-700 mb-1">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                        >{{ old('description', $quiz->description) }}</textarea>
                    </div>

                    <div>
                        <label for="category_id" class="block font-medium text-sm text-gray-700 mb-1">
                            Topic
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                        >
                            <option value="">Select a topic</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $quiz->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200"
                        >
                            Save Changes
                        </button>

                        <a
                            href="{{ route('educator.quizzes.show', $quiz) }}"
                            class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </x-card>

        </div>
    </div>
</x-app-layout>