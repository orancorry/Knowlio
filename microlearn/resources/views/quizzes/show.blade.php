<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $quiz->title ?? 'Take Quiz' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                @if ($errors->any())
                    <div class="p-4 mb-6 bg-red-100 border border-red-200 rounded text-red-800">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">
                            {{ $quiz->title }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-2">
                            {{ $quiz->description ?: 'No description provided.' }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">
                            Topic: {{ $quiz->category ? $quiz->category->name : 'No topic' }}
                            | Likes: {{ $likeCount }}
                        </p>
                    </div>

                    <div class="shrink-0">
                        <x-button-link href="{{ route('quizzes.share.create', $quiz) }}" variant="accent">
                            Share Quiz
                        </x-button-link>
                    </div>
                </div>

                <div class="border rounded-lg p-4 bg-gray-50 mb-6">
                    <h3 class="font-semibold text-gray-900 mb-3">
                        Quiz Actions
                    </h3>

                    <div class="flex flex-wrap items-center gap-3">
                        @if ($isLiked)
                            <form method="POST" action="{{ route('quizzes.unlike', $quiz) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-red-100 text-red-800 rounded hover:bg-red-200">
                                    Unlike Quiz
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('quizzes.like', $quiz) }}">
                                @csrf

                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-green-100 text-green-900 rounded hover:bg-green-200">
                                    Like Quiz
                                </button>
                            </form>
                        @endif

                        @if ($isBookmarked)
                            <form method="POST" action="{{ route('quizzes.unbookmark', $quiz) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-900 rounded hover:bg-yellow-200">
                                    Remove Bookmark
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('quizzes.bookmark', $quiz) }}">
                                @csrf

                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                                    Bookmark Quiz
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('quizzes.submit', $quiz) }}">
                    @csrf

                    <div class="space-y-4">
                        @foreach ($quiz->questions as $q)
                            <div class="border rounded-lg p-4 bg-gray-50">
                                <h4 class="font-semibold text-gray-900 mb-3">
                                    {{ $q->order ? $q->order . '. ' : '' }}{{ $q->prompt }}
                                </h4>

                                <div class="space-y-2">
                                    @foreach ($q->answers as $ans)
                                        <label class="flex items-start gap-2 text-sm text-gray-700">
                                            <input
                                                type="radio"
                                                name="answers[{{ $q->id }}]"
                                                value="{{ $ans->id }}"
                                                class="mt-1"
                                                {{ old("answers.$q->id") == $ans->id ? 'checked' : '' }}
                                            >

                                            <span>{{ $ans->text }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                            Submit Quiz
                        </button>
                    </div>
                </form>
            </x-card>

        </div>
    </div>
</x-app-layout>