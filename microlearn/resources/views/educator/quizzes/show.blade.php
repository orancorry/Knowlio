<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 border rounded">

                <p class="text-sm text-gray-600 mb-2">
                    Created on: {{ $quiz->created_at->format('d M Y') }}
                </p>

                <h3 class="font-semibold mb-1">Description</h3>

                <p>
                    {{ $quiz->description ?? 'No description provided.' }}
                </p>

                <div class="mt-4">
                    <a class="underline" href="{{ route('educator.quizzes.index') }}">
                        ← Back to My Quizzes
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
