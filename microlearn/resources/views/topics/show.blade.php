<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $category->name }}
            </h2>

            <x-button-link href="{{ route('topics.index') }}">
                Back to Topics
            </x-button-link>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <h3 class="text-2xl font-semibold text-gray-900">
                    {{ $category->name }}
                </h3>

                <p class="text-gray-700 mt-2">
                    {{ $category->description ?: 'No description available for this topic.' }}
                </p>

                <p class="text-sm text-gray-500 mt-3">
                    {{ $category->quizzes->count() }} quizzes in this topic
                </p>
            </x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Quizzes
                </h3>

                @if ($category->quizzes->count() === 0)
                    <div class="border rounded-lg p-6 bg-gray-50">
                        <p class="text-gray-600">
                            No quizzes available in this topic yet.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($category->quizzes as $quiz)
                            <x-quiz-card 
                                :quiz="$quiz" 
                                buttonText="Take Quiz"
                            />
                        @endforeach
                    </div>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>