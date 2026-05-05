<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Follow Educators
            </h2>

            <a href="{{ route('following.educator-activity') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Educator Updates
            </a>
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
                        Educators
                    </h3>

                    <p class="text-sm text-gray-600">
                        Follow educators to see when they create new quizzes.
                    </p>
                </div>

                @if ($educators->count() === 0)
                    <div class="border border-gray-200 rounded-lg p-6 bg-gray-100">
                        <p class="text-gray-600">
                            There are no educators to follow yet.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($educators as $educator)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Educator
                                        </p>

                                        <h4 class="font-semibold text-gray-900 mt-1">
                                            {{ $educator->name }}
                                        </h4>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Followers: {{ $educator->followers_count }}
                                        </p>
                                    </div>

                                    <div>
                                        @if (in_array($educator->id, $followingIds))
                                            <form method="POST" action="{{ route('following.unfollow', $educator) }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-4 py-2 bg-red-100 text-red-800 rounded hover:bg-red-200">
                                                    Unfollow
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('following.follow', $educator) }}">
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