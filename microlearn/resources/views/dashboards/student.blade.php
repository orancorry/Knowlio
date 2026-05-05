<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Student Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">
                            Welcome back, {{ $user->name }}
                        </h3>

                        <p class="text-gray-600 mt-2">
                            Favourite Topic:
                            <strong>
                                {{ $user->favouriteCategory ? $user->favouriteCategory->name : 'Not set yet' }}
                            </strong>
                        </p>
                    </div>

                    <div>
                        @if(!$user->favouriteCategory)
                            <x-button-link href="{{ route('profile.edit') }}" variant="primary">
                                Set Favourite Topic
                            </x-button-link>
                        @else
                            <x-button-link href="{{ route('profile.show') }}">
                                View Profile
                            </x-button-link>
                        @endif
                    </div>
                </div>
            </x-card>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="border rounded-lg p-4 bg-gray-50">
                    <p class="text-sm text-gray-500">Total Attempts</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $totalAttempts }}
                    </p>
                </div>

                <div class="border rounded-lg p-4 bg-gray-50">
                   <p class="text-sm text-gray-500">Best Performance</p>

                <p class="text-2xl font-bold text-gray-900 mt-1">
                 {{ $bestScore !== null ? number_format($bestScore, 1) . '%' : '—' }}
                </p>

                <p class="text-xs text-gray-500 mt-1">
                 Highest percentage achieved
                </p>
                </div>

                <div class="border rounded-lg p-4 bg-gray-50">
                    <p class="text-sm text-gray-500">Average Performance</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $averagePercentage !== null ? number_format($averagePercentage, 1) . '%' : '—' }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                    Based on all completed quizzes
                    </p>
                </div>

                <div class="border rounded-lg p-4 bg-gray-50">
                    <p class="text-sm text-gray-500">Quizzes Attempted</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $quizzesAttempted }}
                    </p>
                </div>
            </div>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Performance by Topic
                </h3>

                @if($categoryPerformance->count())
                    <div class="space-y-3">
                        @foreach($categoryPerformance as $item)
                            <div class="border rounded-lg p-4 bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold text-gray-900">
                                        {{ $item->category_name }}
                                    </p>

                                    <p class="text-sm font-semibold text-gray-700">
                                        {{ number_format($item->average_percentage, 1) }}%
                                    </p>
                                </div>

                                <div class="w-full bg-gray-200 rounded-full h-2 mt-3">
                                    <div class="bg-blue-300 h-2 rounded-full"
                                         style="width: {{ min(100, $item->average_percentage) }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600">
                        Complete quizzes from different topics to see your performance breakdown.
                    </p>
                @endif
            </x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Recommended Practice
                </h3>

                @if($weakestTopic && $practiceQuizzes->count())
                    <p class="text-sm text-gray-600 mb-4">
                        Based on your lowest average performance, you may want to practise:
                        <strong>{{ $weakestTopic->category_name }}</strong>
                        ({{ number_format($weakestTopic->average_percentage, 1) }}%)
                    </p>

                    <div class="space-y-4">
                        @foreach($practiceQuizzes as $quiz)
                            <x-quiz-card :quiz="$quiz" buttonText="Practise" />
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600">
                        Complete quizzes across topics to receive practice recommendations.
                    </p>
                @endif
            </x-card>

            @if($recommendedQuizzes->count())
                <x-card>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        Recommended from Your Favourite Topic
                    </h3>

                    <div class="space-y-4">
                        @foreach($recommendedQuizzes as $quiz)
                            <x-quiz-card :quiz="$quiz" buttonText="Take Quiz" />
                        @endforeach
                    </div>
                </x-card>
            @endif

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Quick Actions
                </h3>

                <div class="flex flex-wrap gap-3">
                    
                    <x-button-link href="{{ route('topics.index') }}">
                        Browse Topics
                    </x-button-link>

                    <x-button-link href="{{ route('attempts.index') }}">
                        My Attempts
                    </x-button-link>

                    <x-button-link href="{{ route('bookmarks.index') }}">
                        My Bookmarks
                    </x-button-link>

                    <x-button-link href="{{ route('shares.index') }}" variant="accent">
                        Shared With Me
                         @if($unreadSharesCount > 0)
                         ({{ $unreadSharesCount }} new)
                         @endif
                    </x-button-link>
                </div>
            </x-card>

            <x-card>
    <h3 class="text-lg font-semibold text-gray-900 mb-4">
        Social Learning
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('following.leaderboard') }}"
           class="block p-4 border border-gray-200 rounded-lg bg-gray-100 hover:bg-gray-200">
            <p class="font-semibold text-gray-900">
                Leaderboard
            </p>

            <p class="text-sm text-gray-600 mt-1">
                Compare average scores with students you follow.
            </p>
        </a>

        <a href="{{ route('following.student-activity') }}"
           class="block p-4 border border-gray-200 rounded-lg bg-gray-100 hover:bg-gray-200">
            <p class="font-semibold text-gray-900">
                Student Activity
            </p>

            <p class="text-sm text-gray-600 mt-1">
                See recent quiz completions from followed students.
            </p>
        </a>

        <a href="{{ route('following.educator-activity') }}"
           class="block p-4 border border-gray-200 rounded-lg bg-gray-100 hover:bg-gray-200">
            <p class="font-semibold text-gray-900">
                Educator Updates
            </p>

            <p class="text-sm text-gray-600 mt-1">
                View new quizzes from educators you follow.
            </p>
        </a>
    </div>
</x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Most Liked Quizzes
                </h3>

                @if($mostLikedQuizzes->count() === 0)
                    <p class="text-gray-600">
                        No liked quizzes yet.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach($mostLikedQuizzes as $quiz)
                            <x-quiz-card :quiz="$quiz" buttonText="View Quiz" />
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Recent Attempts
                </h3>

                @if($recentAttempts->count() === 0)
                    <p class="text-gray-600">
                        You haven't attempted any quizzes yet.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach($recentAttempts as $attempt)
                            <div class="border rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gray-50">
                                <div>
                                    <p class="font-semibold text-gray-900">
                                        {{ $attempt->quiz ? $attempt->quiz->title : 'Quiz' }}
                                    </p>

                                    <p class="text-sm text-gray-600 mt-1">
                                        Score: {{ $attempt->score }} / {{ $attempt->total }}
                                    </p>

                                    <p class="text-sm text-gray-500 mt-2">
                                        {{ optional($attempt->submitted_at ?? $attempt->created_at)->format('d M Y H:i') }}
                                    </p>
                                </div>

                                <x-button-link href="{{ route('attempts.result', $attempt) }}">
                                    View Result
                                </x-button-link>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Browse by Topic
                </h3>

                @if($categories->count() === 0)
                    <p class="text-gray-600">
                        No topics available yet.
                    </p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($categories as $category)
                            <div class="border rounded-lg p-4 bg-gray-50">
                                <h4 class="font-semibold text-gray-900 mb-2">
                                    {{ $category->name }}
                                </h4>

                                <p class="text-sm text-gray-600 mb-3">
                                    {{ $category->description ?: 'No description available.' }}
                                </p>

                                <p class="text-sm text-gray-700 mb-4">
                                    Quizzes: {{ $category->quizzes_count }}
                                </p>

                                <x-button-link href="{{ route('topics.show', $category) }}">
                                    View Topic
                                </x-button-link>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>