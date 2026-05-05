<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Add Question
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

                <form method="POST" action="{{ route('educator.questions.store', $quiz) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="prompt" class="block font-medium text-sm text-gray-700 mb-1">
                            Question
                        </label>

                        <textarea
                            id="prompt"
                            name="prompt"
                            rows="3"
                            required
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                        >{{ old('prompt') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="answer_a" class="block font-medium text-sm text-gray-700 mb-1">
                                Answer A
                            </label>

                            <input
                                id="answer_a"
                                name="answer_a"
                                type="text"
                                value="{{ old('answer_a') }}"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                required
                            >
                        </div>

                        <div>
                            <label for="answer_b" class="block font-medium text-sm text-gray-700 mb-1">
                                Answer B
                            </label>

                            <input
                                id="answer_b"
                                name="answer_b"
                                type="text"
                                value="{{ old('answer_b') }}"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                required
                            >
                        </div>

                        <div>
                            <label for="answer_c" class="block font-medium text-sm text-gray-700 mb-1">
                                Answer C
                            </label>

                            <input
                                id="answer_c"
                                name="answer_c"
                                type="text"
                                value="{{ old('answer_c') }}"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                required
                            >
                        </div>

                        <div>
                            <label for="answer_d" class="block font-medium text-sm text-gray-700 mb-1">
                                Answer D
                            </label>

                            <input
                                id="answer_d"
                                name="answer_d"
                                type="text"
                                value="{{ old('answer_d') }}"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                                required
                            >
                        </div>
                    </div>

                    <div>
                        <label for="correct" class="block font-medium text-sm text-gray-700 mb-1">
                            Correct Answer
                        </label>

                        <select
                            id="correct"
                            name="correct"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                            required
                        >
                            <option value="">Select correct answer</option>
                            <option value="A" {{ old('correct') === 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('correct') === 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ old('correct') === 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" {{ old('correct') === 'D' ? 'selected' : '' }}>D</option>
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                            Add Question
                        </button>

                        <a href="{{ route('educator.quizzes.show', $quiz) }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>
            </x-card>

        </div>
    </div>
</x-app-layout>