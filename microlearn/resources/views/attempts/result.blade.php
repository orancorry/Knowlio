<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $attempt->quiz->title ?? 'Quiz Results' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">
                            Quiz Results
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            Submitted:
                            {{ optional($attempt->submitted_at)->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <x-button-link href="{{ route('quizzes.show', $attempt->quiz) }}" variant="primary">
                            Retry Quiz
                        </x-button-link>

                        <x-button-link href="{{ route('student.dashboard') }}">
                            Back to Dashboard
                        </x-button-link>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-600">Score</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">
                            {{ $attempt->score }} / {{ $attempt->total }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-600">Percentage</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">
                            {{ $percentage }}%
                        </p>
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-600">Correct</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">
                            {{ $correctCount }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-600">Incorrect</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">
                            {{ $incorrectCount }}
                        </p>
                    </div>
                </div>
            </x-card>

                        <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                    Quiz Feedback
                </h3>

                <p class="text-sm text-gray-600 mb-4">
                    Now that you have completed the quiz, how did you find it?
                </p>

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('quizzes.feedback', $attempt->quiz) }}">
                    @csrf

                    <div class="flex flex-wrap gap-2 mb-5">
                        <button type="submit" name="feedback_type" value="helpful"
                                class="px-3 py-2 rounded text-sm {{ $userFeedback === 'helpful' ? 'bg-blue-100 text-blue-900 border border-blue-200' : 'bg-gray-100 text-gray-900 border border-gray-200 hover:bg-gray-200' }}">
                            Helpful
                        </button>

                        <button type="submit" name="feedback_type" value="challenging"
                                class="px-3 py-2 rounded text-sm {{ $userFeedback === 'challenging' ? 'bg-blue-100 text-blue-900 border border-blue-200' : 'bg-gray-100 text-gray-900 border border-gray-200 hover:bg-gray-200' }}">
                            Challenging
                        </button>

                        <button type="submit" name="feedback_type" value="easy"
                                class="px-3 py-2 rounded text-sm {{ $userFeedback === 'easy' ? 'bg-blue-100 text-blue-900 border border-blue-200' : 'bg-gray-100 text-gray-900 border border-gray-200 hover:bg-gray-200' }}">
                            Easy
                        </button>

                        <button type="submit" name="feedback_type" value="good_revision"
                                class="px-3 py-2 rounded text-sm {{ $userFeedback === 'good_revision' ? 'bg-blue-100 text-blue-900 border border-blue-200' : 'bg-gray-100 text-gray-900 border border-gray-200 hover:bg-gray-200' }}">
                            Good for Revision
                        </button>

                        <button type="submit" name="feedback_type" value="enjoyable"
                                class="px-3 py-2 rounded text-sm {{ $userFeedback === 'enjoyable' ? 'bg-blue-100 text-blue-900 border border-blue-200' : 'bg-gray-100 text-gray-900 border border-gray-200 hover:bg-gray-200' }}">
                            Enjoyable
                        </button>
                    </div>
                </form>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-500">Helpful</p>
                        <p class="text-xl font-semibold text-gray-900 mt-1">
                            {{ $feedbackSummary['helpful'] ?? 0 }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-500">Challenging</p>
                        <p class="text-xl font-semibold text-gray-900 mt-1">
                            {{ $feedbackSummary['challenging'] ?? 0 }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-500">Easy</p>
                        <p class="text-xl font-semibold text-gray-900 mt-1">
                            {{ $feedbackSummary['easy'] ?? 0 }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-500">Good for Revision</p>
                        <p class="text-xl font-semibold text-gray-900 mt-1">
                            {{ $feedbackSummary['good_revision'] ?? 0 }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4 bg-gray-50">
                        <p class="text-sm text-gray-500">Enjoyable</p>
                        <p class="text-xl font-semibold text-gray-900 mt-1">
                            {{ $feedbackSummary['enjoyable'] ?? 0 }}
                        </p>
                    </div>
                </div>
            </x-card>
            
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Answer Review
                </h3>

                <div class="space-y-4">
                    @foreach ($attempt->answers as $attemptAnswer)
                        @php
                            $question = $attemptAnswer->question;
                            $selected = $attemptAnswer->answer;
                            $correct = $question->answers->firstWhere('is_correct', true);
                        @endphp

                        <div class="border rounded-lg p-4 bg-gray-50">
                            <h4 class="font-semibold text-gray-900 mb-3">
                                {{ $question->order ? $question->order . '. ' : '' }}{{ $question->prompt }}
                            </h4>

                            <p class="text-sm text-gray-700">
                                Your answer:
                                <strong>
                                    {{ $selected ? $selected->text : 'No answer' }}
                                </strong>

                                @if ($attemptAnswer->is_correct)
                                    <span class="ml-2 text-green-700 font-semibold">
                                        Correct
                                    </span>
                                @else
                                    <span class="ml-2 text-red-700 font-semibold">
                                        Wrong
                                    </span>
                                @endif
                            </p>

                            <p class="text-sm text-gray-700 mt-2">
                                Correct answer:
                                <strong>
                                    {{ $correct ? $correct->text : 'Not set' }}
                                </strong>
                            </p>
                        </div>
                    @endforeach
                </div>
            </x-card>

        </div>
    </div>
</x-app-layout>