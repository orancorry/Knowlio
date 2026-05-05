<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Attempts
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Attempt History
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            Review your previous quiz attempts and scores.
                        </p>
                    </div>
                </div>

                @if($attempts->count())
                    <div class="space-y-4">
                        @foreach($attempts as $attempt)
                            <div class="border rounded-lg p-4 bg-gray-50 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-900">
                                        {{ $attempt->quiz->title ?? 'Quiz' }}
                                    </h4>

                                    <p class="text-sm text-gray-600 mt-1">
                                        Score: {{ $attempt->score }} / {{ $attempt->total }}
                                    </p>

                                    <p class="text-sm text-gray-500 mt-2">
                                        Submitted:
                                        {{ optional($attempt->submitted_at)->format('d M Y H:i') ?? $attempt->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>

                                <div class="shrink-0">
                                    <x-button-link href="{{ route('attempts.result', $attempt) }}">
                                        View Result
                                    </x-button-link>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $attempts->links() }}
                    </div>
                @else
                    <div class="border rounded-lg p-6 bg-gray-50">
                        <p class="text-gray-600">
                            You have not attempted any quizzes yet.
                        </p>
                    </div>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>