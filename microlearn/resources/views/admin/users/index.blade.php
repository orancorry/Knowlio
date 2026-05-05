<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage Users
            </h2>

            <x-button-link href="{{ route('admin.dashboard') }}">
                Back to Dashboard
            </x-button-link>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <x-card>
                    <p class="text-green-700">
                        {{ session('success') }}
                    </p>
                </x-card>
            @endif

            <x-card>
                <h3 class="text-xl font-semibold text-gray-900">
                    User Management
                </h3>

                <p class="text-gray-600 mt-2">
                    View students and educators, clear bios, or remove accounts.
                </p>
            </x-card>

            <x-card>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm table-fixed">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="py-3 px-4 w-1/5">Name</th>
                                <th class="py-3 px-4 w-1/4">Email</th>
                                <th class="py-3 px-4 w-1/6">Role</th>
                                <th class="py-3 px-4 w-1/5">Bio</th>
                                <th class="py-3 px-4 w-1/5 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b align-middle">
                                    <td class="py-3 px-4">{{ $user->name }}</td>
                                    <td class="py-3 px-4">{{ $user->email }}</td>
                                    <td class="py-3 px-4 capitalize">{{ $user->role }}</td>
                                    <td class="py-3 px-4">{{ $user->bio ?: 'No bio' }}</td>

                                    <td class="py-3 px-4">
                                        <div class="flex justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.users.clearBio', $user) }}">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                                    Clear Bio
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        onclick="return confirm('Are you sure you want to delete this user?')"
                                                        class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 px-4 text-gray-600">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </x-card>

        </div>
    </div>
</x-app-layout>