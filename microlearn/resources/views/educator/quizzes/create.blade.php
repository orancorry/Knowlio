<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Quiz
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        New Quiz
                    </h3>

                    <p class="text-sm text-gray-600 mt-1">
                        Add the basic details for your quiz. Questions can be added after the quiz is created.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-100 border border-red-200 rounded text-red-800">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('educator.quizzes.store') }}">
                    @csrf

                    <div class="space-y-5">
                        <div>
                            <label for="title" class="block font-medium text-sm text-gray-700 mb-1">
                                Title
                            </label>

                            <input
                                id="title"
                                name="title"
                                type="text"
                                value="{{ old('title') }}"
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
                            >{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label for="category_id" class="block font-medium text-sm text-gray-700 mb-1">
                                Category
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                            >
                                <option value="">Select a category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200"
                        >
                            Save Quiz
                        </button>

                        <x-button-link href="{{ route('educator.quizzes.index') }}">
                            Cancel
                        </x-button-link>
                    </div>
                </form>
            </x-card>

        </div>
    </div>
</x-app-layout>