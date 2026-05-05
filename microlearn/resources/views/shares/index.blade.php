<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Shared With Me
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Shared Quizzes
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            Quizzes that other users have shared with you.
                        </p>
                    </div>

                    <x-button-link href="{{ route('student.dashboard') }}">
                        Back to Dashboard
                    </x-button-link>
                </div>

                @if ($shares->count())
                    <div class="space-y-4">
                        @foreach ($shares as $share)
                           <div class="border rounded-lg p-4 {{ $share->read_at ? 'bg-gray-50' : 'bg-blue-50 border-blue-200' }}">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                    <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-semibold text-gray-900">
                                            {{ $share->quiz->title }}
                                        </h4>

                                        @if(!$share->read_at)
                                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded">
                                         New
                                        </span>
                                        @endif
                                        </div>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Shared by: {{ $share->sender->name }}
                                        </p>

                                        <p class="text-sm text-gray-500 mt-2">
                                            Topic: {{ $share->quiz->category ? $share->quiz->category->name : 'No topic' }}
                                        </p>

                                        @if ($share->message)
                                            <p class="text-sm text-gray-700 mt-3">
                                                “{{ $share->message }}”
                                            </p>
                                        @endif
                                    </div>

                                    <x-button-link href="{{ route('quizzes.show', $share->quiz) }}" variant="primary">
                                        Take Quiz
                                    </x-button-link>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $shares->links() }}
                    </div>
                @else
                    <div class="border rounded-lg p-6 bg-gray-50">
                        <p class="text-gray-600">
                            No quizzes have been shared with you yet.
                        </p>
                    </div>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>