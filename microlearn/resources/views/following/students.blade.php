<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Follow Students
            </h2>

            <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('following.educators') }}"
            class="inline-flex items-center justify-center px-4 py-2 bg-purple-100 text-purple-900 rounded hover:bg-purple-200">
            Follow Educators
             </a>

            <a href="{{ route('following.leaderboard') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                View Leaderboard
            </a>
                <a href="{{ route('following.student-activity') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Student Activity
            </a>
        </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-200 rounded text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <x-card>
                <div class="flex flex-col gap-1 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Students
                    </h3>

                    <p class="text-sm text-gray-600">
                        Follow other students and compare progress through the leaderboard.
                    </p>
                </div>

                @if ($students->count() === 0)
                    <div class="border border-gray-200 rounded-lg p-6 bg-gray-100">
                        <p class="text-gray-600">
                            There are no other students to follow yet.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($students as $student)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Student
                                        </p>

                                        <h4 class="font-semibold text-gray-900 mt-1">
                                            {{ $student->name }}
                                        </h4>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Favourite Topic:
                                            {{ $student->favouriteCategory->name ?? 'Not set' }}
                                        </p>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Average: {{ $student->average_percentage }}%
                                        </p>
                                    </div>

                                    <div>
                                        @if (in_array($student->id, $followingIds))
                                            <form method="POST" action="{{ route('following.unfollow', $student) }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-4 py-2 bg-red-100 text-red-800 rounded hover:bg-red-200">
                                                    Unfollow
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('following.follow', $student) }}">
                                                @csrf

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200">
                                                    Follow
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>

        </div>
    </div>
</x-app-layout>