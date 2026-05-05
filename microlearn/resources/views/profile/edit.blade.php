<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Profile
            </h2>

            <a href="{{ route('profile.show') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300">
                Back to Profile
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <x-card>
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-200 rounded">
                        <ul class="list-disc pl-5 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="name" class="block font-medium text-sm text-gray-700 mb-1">
                            Name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                            required
                        >
                    </div>

                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">
                            Email
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                            required
                        >
                    </div>

                    <div>
                        <label for="bio" class="block font-medium text-sm text-gray-700 mb-1">
                            Bio
                        </label>

                        <textarea
                            id="bio"
                            name="bio"
                            rows="4"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                        >{{ old('bio', $user->bio) }}</textarea>
                    </div>

                    <div>
                        <label for="favourite_category_id" class="block font-medium text-sm text-gray-700 mb-1">
                            Favourite Topic
                        </label>

                        <select
                            id="favourite_category_id"
                            name="favourite_category_id"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                        >
                            <option value="">Select a topic</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('favourite_category_id', $user->favourite_category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-900 rounded hover:bg-blue-200"
                        >
                            Save Profile
                        </button>

                        <a
                            href="{{ route('profile.show') }}"
                            class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-900 rounded hover:bg-gray-300"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </x-card>

        </div>
    </div>
</x-app-layout>