<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Profile
            </h2>

            <x-button-link href="{{ route('profile.edit') }}">
                Edit Profile
            </x-button-link>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-200 rounded text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <x-card>
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900">
                            {{ $user->name }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            {{ $user->email }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1 capitalize">
                            Role: {{ $user->role }}
                        </p>

                        <div class="mt-4 flex gap-6">
    <div>
        <p class="text-sm text-gray-500">
            Followers
        </p>

        <p class="text-lg font-semibold text-gray-900">
            {{ $followerCount }}
        </p>
    </div>

    <div>
        <p class="text-sm text-gray-500">
            Following
        </p>

        <p class="text-lg font-semibold text-gray-900">
            {{ $followingCount }}
        </p>
    </div>
</div>

                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="font-semibold text-gray-800 mb-2">
                        Bio
                    </h4>

                    <p class="text-gray-700">
                        {{ $user->bio ?: 'No bio added yet.' }}
                    </p>
                </div>

                <div class="mt-6">
                    <h4 class="font-semibold text-gray-800 mb-2">
                        Favourite Topic
                    </h4>

                    <p class="text-gray-700">
                        {{ $user->favouriteCategory->name ?? 'Not set' }}
                    </p>
                </div>
            </x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Activity Summary
                </h3>
                @if ($user->role === 'educator')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                <p class="text-sm text-gray-600">Quizzes Created</p>
                <p class="text-2xl font-bold text-gray-900">{{ $quizzesCreated }}</p>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                <p class="text-sm text-gray-600">Questions Added</p>
                <p class="text-2xl font-bold text-gray-900">{{ $questionsAdded }}</p>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                <p class="text-sm text-gray-600">Student Attempts</p>
                <p class="text-2xl font-bold text-gray-900">{{ $studentAttempts }}</p>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                <p class="text-sm text-gray-600">Likes Received</p>
                <p class="text-2xl font-bold text-gray-900">{{ $likesReceived }}</p>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                <p class="text-sm text-gray-600">Bookmarks Received</p>
                <p class="text-2xl font-bold text-gray-900">{{ $bookmarksReceived }}</p>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                <p class="text-sm text-gray-600">Followers</p>
                <p class="text-2xl font-bold text-gray-900">{{ $followerCount }}</p>
            </div>
        </div>
    @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                        <p class="text-sm text-gray-600">Attempts</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalAttempts }}</p>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                        <p class="text-sm text-gray-600">Best Score</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $bestScore ?? 0 }}</p>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                        <p class="text-sm text-gray-600">Average Score</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($averageScore ?? 0, 1) }}</p>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                        <p class="text-sm text-gray-600">Quizzes Attempted</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $quizzesAttempted }}</p>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                        <p class="text-sm text-gray-600">Bookmarks</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $bookmarkCount }}</p>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                        <p class="text-sm text-gray-600">Likes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $likedCount }}</p>
                    </div>
                </div>
                @endif 
            </x-card>

            @if ($user->role === 'student')
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Recent Activity
                </h3>

                @if ($recentAttempts->count())
                    <div class="space-y-4">
                        @foreach ($recentAttempts as $attempt)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">
                                            {{ $attempt->quiz->title ?? 'Quiz' }}
                                        </h4>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Score: {{ $attempt->score }} / {{ $attempt->total }}
                                        </p>

                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ optional($attempt->submitted_at)->format('d M Y H:i') ?? $attempt->created_at->format('d M Y H:i') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('attempts.result', $attempt) }}"
                                       class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                                        View Result
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600">
                        No recent quiz activity yet.
                    </p>
                @endif
            </x-card>
            @endif 
        </div>
    </div>
</x-app-layout>