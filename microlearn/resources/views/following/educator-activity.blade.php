<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Educator Updates
            </h2>

            <a href="{{ route('following.educators') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Follow Educators
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col gap-1 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        New Quizzes
                    </h3>

                    <p class="text-sm text-gray-600">
                        New quizzes created by educators you follow.
                    </p>
                </div>

                @if ($quizzes->count() === 0)
                    <div class="border border-gray-200 rounded-lg p-6 bg-gray-100">
                        <p class="text-gray-600">
                            No updates yet. Follow educators to see new quizzes here.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($quizzes as $quiz)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600">
                                            New quiz created
                                        </p>

                                        <h4 class="font-semibold text-gray-900 mt-1">
                                            {{ $quiz->title }}
                                        </h4>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Topic: {{ $quiz->category->name ?? 'No topic selected' }}
                                        </p>

                                        <p class="text-sm text-gray-500 mt-1">
                                            Created: {{ $quiz->created_at->format('d M Y H:i') }}
                                        </p>
                                    </div>

                                    <x-button-link href="{{ route('quizzes.show', $quiz) }}">
                                        View Quiz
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