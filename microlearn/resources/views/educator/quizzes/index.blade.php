<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">My Quizzes</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4">
                <a class="underline" href="{{ route('educator.quizzes.create') }}">
                    + Create new quiz
                </a>
            </div>

            @forelse ($quizzes as $quiz)
                <div class="p-4 border rounded mb-3">
                    <div class="font-bold text-lg">
                        <a class="underline" href="{{ route('educator.quizzes.show', $quiz->id) }}">
                            {{ $quiz->title }}
                        </a>
                    </div>

                    @if ($quiz->description)
                        <div class="mt-2 text-gray-700">
                            {{ $quiz->description }}
                        </div>
                    @else
                        <div class="mt-2 text-gray-500">
                            No description
                        </div>
                    @endif
                </div>
            @empty
                <p>No quizzes yet. Create your first one!</p>
            @endforelse

        </div>
    </div>
</x-app-layout>
