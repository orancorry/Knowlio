<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Browse Topics
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Topics
                    </h3>

                    <p class="text-sm text-gray-600 mt-1">
                        Explore quizzes by category.
                    </p>
                </div>

                @forelse ($categories as $category)
                    @if($loop->first)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @endif

                    <div class="border rounded-lg p-6 bg-gray-50 flex flex-col justify-between">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">
                                {{ $category->name }}
                            </h4>

                            <p class="text-gray-600 mt-2">
                                {{ $category->description ?: 'Explore quizzes in this topic.' }}
                            </p>
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                {{ $category->quizzes_count }} quizzes
                            </p>

                            <x-button-link href="{{ route('topics.show', $category) }}">
                                View Topic
                            </x-button-link>
                        </div>
                    </div>

                    @if($loop->last)
                        </div>
                    @endif

                @empty
                    <div class="border rounded-lg p-6 bg-gray-50">
                        <p class="text-gray-600">
                            No topics available.
                        </p>
                    </div>
                @endforelse

            </x-card>

        </div>
    </div>
</x-app-layout>