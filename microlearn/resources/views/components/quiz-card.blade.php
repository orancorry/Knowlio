@props([
    'quiz',
    'buttonText' => 'View Quiz',
    'buttonRoute' => null,
    'variant' => 'primary',
])

<div class="border rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gray-50">
    <div>
        <h4 class="font-semibold text-gray-900">
            {{ $quiz->title }}
        </h4>

        <p class="text-sm text-gray-600 mt-1">
            {{ $quiz->description ?: 'No description provided.' }}
        </p>

        <p class="text-sm text-gray-500 mt-2">
            Topic: {{ $quiz->category->name ?? 'No topic' }}
            | Questions: {{ $quiz->questions_count ?? 0 }}
            | Likes: {{ $quiz->likes_count ?? 0 }}
        </p>
    </div>

    <div class="shrink-0">
    <x-button-link href="{{ $buttonRoute ?? route('quizzes.show', $quiz) }}" :variant="$variant">
        {{ $buttonText }}
    </x-button-link>
</div>
</div>