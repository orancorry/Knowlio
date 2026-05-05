<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Share Quiz
            </h2>

            <a href="{{ route('quizzes.show', $quiz) }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Back to Quiz
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900">
                    {{ $quiz->title }}
                </h3>

                <p class="text-sm text-gray-600 mt-2 mb-6">
                    Send this quiz to another student.
                </p>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-200 rounded text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('quizzes.share.store', $quiz) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="receiver_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Send to
                        </label>

                        <select
                            id="receiver_id"
                            name="receiver_id"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required
                        >
                            <option value="">Select a student</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('receiver_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} — {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">
                            Message
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            placeholder="Optional message..."
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center px-4 py-2 bg-purple-100 text-purple-900 rounded hover:bg-purple-200">
                            Send Quiz
                        </button>

                        <a href="{{ route('quizzes.show', $quiz) }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>
            </x-card>

        </div>
    </div>
</x-app-layout>