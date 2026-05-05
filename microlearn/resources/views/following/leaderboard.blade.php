<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Following Leaderboard
            </h2>

            <a href="{{ route('following.students') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Follow Students
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="flex flex-col gap-1 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Followed Students
                    </h3>

                    <p class="text-sm text-gray-600">
                        Students you follow ranked by average quiz percentage.
                    </p>
                </div>

                @if ($students->count() === 0)
                    <div class="border rounded-lg p-4 
                 {{ $student->id === auth()->id() 
                 ? 'bg-blue-50 border-blue-200' 
                 : 'bg-gray-100 border-gray-200' }}">
                        <p class="text-gray-600">
                            No leaderboard data yet. Follow students to compare progress.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($students as $student)
                            <div class="border border-gray-200 rounded-lg p-4 bg-gray-100">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500">
                                            Rank #{{ $loop->iteration }}
                                        </p>

                                        <h4 class="font-semibold text-gray-900 mt-1">
                                            {{ $student->name }}

                                            @if($student->id === auth()->id())
                                            <span class="text-sm text-blue-700 font-semibold ml-2">(You)</span>
                                             @endif
                                        </h4>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Favourite Topic:
                                            {{ $student->favouriteCategory->name ?? 'Not set' }}
                                        </p>

                                        <p class="text-sm text-gray-600 mt-1">
                                            Attempts: {{ $student->attempt_count }}
                                        </p>
                                    </div>

                                    <div class="text-left md:text-right">
                                        <p class="text-sm text-gray-600">
                                            Average Percentage
                                        </p>

                                        <p class="text-2xl font-bold text-gray-900">
                                            {{ $student->average_percentage }}%
                                        </p>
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