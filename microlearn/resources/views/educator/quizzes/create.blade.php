<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Create Quiz</h2>
    </x-slot>

    <form method="POST" action="{{ route('educator.quizzes.store') }}">
        @csrf

        <div>
            <label>Title</label>
            <input name="title">
        </div>

        <div>
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>

        <button type="submit">Save Quiz</button>
    </form>
</x-app-layout>
