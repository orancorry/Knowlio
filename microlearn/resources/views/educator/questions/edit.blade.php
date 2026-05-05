<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Question
            </h2>

            <a href="{{ route('educator.quizzes.show', $quiz) }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Back to Quiz
            </a>
        </div>
    </x-slot>

    @php
        $answers = $question->answers->sortBy('id')->values();
        $correctIndex = $answers->search(fn($answer) => $answer->is_correct);
        $correctLetter = ['A', 'B', 'C', 'D'][$correctIndex] ?? 'A';
    @endphp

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

                <form method="POST" action="{{ route('educator.questions.update', $question) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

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
                        >{{ old('prompt', $question->prompt) }}</textarea>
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
                                value="{{ old('answer_a', $answers[0]->text ?? '') }}"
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
                                value="{{ old('answer_b', $answers[1]->text ?? '') }}"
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
                                value="{{ old('answer_c', $answers[2]->text ?? '') }}"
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
                                value="{{ old('answer_d', $answers[3]->text ?? '') }}"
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
                            <option value="A" {{ old('correct', $correctLetter) === 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('correct', $correctLetter) === 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ old('correct', $correctLetter) === 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" {{ old('correct', $correctLetter) === 'D' ? 'selected' : '' }}>D</option>
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                            Save Question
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