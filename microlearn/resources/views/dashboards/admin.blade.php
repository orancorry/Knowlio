<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin Dashboard
            </h2>

            <x-button-link href="{{ route('admin.users.index') }}">
                Manage Users
            </x-button-link>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <h3 class="text-xl font-semibold text-gray-900">
                    Welcome back
                </h3>

                <p class="text-gray-600 mt-2">
                    View platform statistics, manage users, clear bios, and remove accounts when needed.
                </p>

                <div class="mt-4">
                    <x-button-link href="{{ route('admin.users.index') }}">
                        Manage Users
                    </x-button-link>
                </div>
            </x-card>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <x-card>
                    <p class="text-sm text-gray-600">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Students</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Educators</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalEducators }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Admins</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAdmins }}</p>
                </x-card>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-card>
                    <p class="text-sm text-gray-600">Total Quizzes</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalQuizzes }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Total Attempts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAttempts }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-gray-600">Topics</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalCategories }}</p>
                </x-card>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-card>
                    <h3 class="font-semibold text-gray-900 mb-2">
                        Most Liked Quiz
                    </h3>

                    @if ($mostLikedQuiz)
                        <p class="text-gray-800">{{ $mostLikedQuiz->title }}</p>
                        <p class="text-sm text-gray-600 mt-1">
                            Likes: {{ $mostLikedQuiz->likes_count }}
                        </p>
                    @else
                        <p class="text-gray-600">No quiz data yet.</p>
                    @endif
                </x-card>

                <x-card>
                    <h3 class="font-semibold text-gray-900 mb-2">
                        Most Attempted Quiz
                    </h3>

                    @if ($mostAttemptedQuiz)
                        <p class="text-gray-800">{{ $mostAttemptedQuiz->title }}</p>
                        <p class="text-sm text-gray-600 mt-1">
                            Attempts: {{ $mostAttemptedQuiz->attempts_count }}
                        </p>
                    @else
                        <p class="text-gray-600">No attempt data yet.</p>
                    @endif
                </x-card>

                <x-card>
                    <h3 class="font-semibold text-gray-900 mb-2">
                        Most Popular Topic
                    </h3>

                    @if ($mostPopularCategory)
                        <p class="text-gray-800">{{ $mostPopularCategory->name }}</p>
                        <p class="text-sm text-gray-600 mt-1">
                            Quizzes: {{ $mostPopularCategory->quizzes_count }}
                        </p>
                    @else
                        <p class="text-gray-600">No topic data yet.</p>
                    @endif
                </x-card>
            </div>

        </div>
    </div>
</x-app-layout>