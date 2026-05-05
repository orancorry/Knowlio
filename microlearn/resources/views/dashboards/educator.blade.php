<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Educator Dashboard
            </h2>

            <x-button-link href="{{ route('educator.quizzes.create') }}">
                Create Quiz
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
                    Manage your quizzes, track engagement, and create new learning content.
                </p>

                <div class="mt-4">
                    <x-button-link href="{{ route('educator.quizzes.index') }}">
                        Manage My Quizzes
                    </x-button-link>
                </div>
            </x-card>

        </div>
    </div>
</x-app-layout>
