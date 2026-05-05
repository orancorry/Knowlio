<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Student Activity
            </h2>

            <a href="{{ route('following.students') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Follow Students
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col gap-1 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Recent Quiz Activity
                    </h3>

                    <p class="text-sm text-gray-600">
                        Completed quizzes from students you follow.
                    </p>
                </div>

                @if ($attempts->count() === 0)
                    <div class="border border-gray-200 rounded-lg p-6 bg-gray-100">
                        <p class="text-gray-600">
                            No activity yet. Follow more students to see completed quizzes here.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($attempts as $attempt)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <p class="text-gray-800">
                                            <strong>{{ $attempt->user->name }}</strong>
                                            completed
                                            <strong>{{ $attempt->quiz->title ?? 'a quiz' }}</strong>
                                        </p>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Score: {{ $attempt->score }} / {{ $attempt->total }}
                                        </p>

                                        @if ($attempt->total > 0)
                                            <p class="text-sm text-gray-600 mt-1">
                                                Percentage:
                                                {{ round(($attempt->score / $attempt->total) * 100, 1) }}%
                                            </p>
                                        @endif

                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ optional($attempt->submitted_at)->format('d M Y H:i') ?? $attempt->created_at->format('d M Y H:i') }}
                                        </p>
                                    </div>

                                    <x-button-link href="{{ route('quizzes.show', $attempt->quiz) }}">
                                      Take Quiz
                                    </x-button-link>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>