<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Bookmarked Quizzes
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Bookmarks
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            Quizzes you have saved for later.
                        </p>
                    </div>
                </div>

                @if ($bookmarks->count() === 0)
                    <div class="border rounded-lg p-6 bg-gray-50">
                        <p class="text-gray-600">
                            You have not bookmarked any quizzes yet.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($bookmarks as $quiz)
                            <x-quiz-card 
                                :quiz="$quiz" 
                                buttonText="View Quiz"
                            />
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $bookmarks->links() }}
                    </div>
                @endif

            </x-card>

        </div>
    </div>
</x-app-layout>