<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage Quiz
            </h2>

            <div class="flex flex-col sm:flex-row gap-2">
                <x-button-link href="{{ route('educator.quizzes.edit', $quiz) }}">
                    Edit Quiz
                </x-button-link>

                <a href="{{ route('educator.quizzes.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                    Back to My Quizzes
                </a>

                <form method="POST"
                      action="{{ route('educator.quizzes.destroy', $quiz) }}"
                      onsubmit="return confirm('Are you sure you want to delete this quiz? This cannot be undone.');">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-100 text-red-800 rounded hover:bg-red-200">
                        Delete Quiz
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-200 rounded text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-red-100 border border-red-200 rounded">
                    <ul class="list-disc pl-5 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ is_array($error) ? implode(', ', $error) : $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <x-card>
                <h3 class="text-2xl font-semibold text-gray-900">
                    {{ $quiz->title }}
                </h3>

                <p class="text-gray-700 mt-2">
                    {{ $quiz->description ?: 'No description provided.' }}
                </p>

                <p class="text-sm text-gray-500 mt-3">
                    Topic: {{ $quiz->category->name ?? 'No topic selected' }}
                </p>
            </x-card>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <x-card>
                    <p class="text-sm text-gray-600">Questions</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $quiz->questions_count }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Attempts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $quiz->attempts_count }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Likes</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $quiz->likes_count }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Bookmarks</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $quiz->bookmarks_count }}</p>
                </x-card>
            </div>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Import Questions by CSV
                </h3>

                <form method="POST"
                      action="{{ route('educator.quizzes.import', $quiz) }}"
                      enctype="multipart/form-data"
                      class="space-y-4">
                    @csrf

                    <div>
                        <label for="csv" class="block font-medium text-sm text-gray-700 mb-1">
                            CSV File
                        </label>

                        <input
                            id="csv"
                            name="csv"
                            type="file"
                            accept=".csv,.txt"
                            required
                            class="block w-full border border-gray-300 rounded p-2"
                        >

                        <p class="text-sm text-gray-600 mt-2">
                            Required columns: question, answer_a, answer_b, answer_c, answer_d, correct
                        </p>
                    </div>

                    <div>
                        <label for="mode" class="block font-medium text-sm text-gray-700 mb-1">
                            Import Mode
                        </label>

                        <select
                            id="mode"
                            name="mode"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                        >
                            <option value="append">Append questions</option>
                            <option value="replace">Replace existing questions</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                        Import CSV
                    </button>
                </form>
            </x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Student Feedback Summary
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="border border-gray-200 rounded p-3 bg-gray-100">
                        <p class="text-sm text-gray-600">Helpful</p>
                        <p class="text-xl font-bold text-gray-900">{{ $feedbackSummary['helpful'] ?? 0 }}</p>
                    </div>

                    <div class="border border-gray-200 rounded p-3 bg-gray-100">
                        <p class="text-sm text-gray-600">Challenging</p>
                        <p class="text-xl font-bold text-gray-900">{{ $feedbackSummary['challenging'] ?? 0 }}</p>
                    </div>

                    <div class="border border-gray-200 rounded p-3 bg-gray-100">
                        <p class="text-sm text-gray-600">Easy</p>
                        <p class="text-xl font-bold text-gray-900">{{ $feedbackSummary['easy'] ?? 0 }}</p>
                    </div>

                    <div class="border border-gray-200 rounded p-3 bg-gray-100">
                        <p class="text-sm text-gray-600">Good Revision</p>
                        <p class="text-xl font-bold text-gray-900">{{ $feedbackSummary['good_revision'] ?? 0 }}</p>
                    </div>

                    <div class="border border-gray-200 rounded p-3 bg-gray-100">
                        <p class="text-sm text-gray-600">Enjoyable</p>
                        <p class="text-xl font-bold text-gray-900">{{ $feedbackSummary['enjoyable'] ?? 0 }}</p>
                    </div>
                </div>
            </x-card>

            <x-card>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Questions Preview
                    </h3>

                    <a href="{{ route('educator.questions.create', $quiz) }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                        Add Question
                    </a>
                </div>

                @if ($quiz->questions->count())
                    <div class="space-y-4">
                        @foreach ($quiz->questions as $question)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                    <h4 class="font-semibold text-gray-900">
                                        {{ $loop->iteration }}. {{ $question->prompt }}
                                    </h4>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('educator.questions.edit', $question) }}"
                                           class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-900 rounded hover:bg-blue-200 text-sm">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('educator.questions.destroy', $question) }}"
                                              onsubmit="return confirm('Delete this question?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded hover:bg-red-200 text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-2">
                                    @foreach ($question->answers as $answer)
                                        <div class="border rounded p-2 {{ $answer->is_correct ? 'bg-green-50 border-green-300' : 'bg-gray-100 border-gray-200' }}">
                                            <span class="text-sm text-gray-800">
                                                {{ $answer->text }}
                                            </span>

                                            @if ($answer->is_correct)
                                                <span class="text-xs text-green-700 font-semibold ml-2">
                                                    Correct
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600">
                        No questions have been imported yet.
                    </p>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>