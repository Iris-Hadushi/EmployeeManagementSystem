<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-100 dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Display success messages -->
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-500 text-gray-100 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <h3 class="text-lg font-semibold mb-4">Add User</h3>

                <form action="{{ route('users.store') }}" method="POST" class="mb-6 p-4 border rounded">
                    @csrf
                    <input name="name" placeholder="Name" required class="p-2 mr-2 mb-2 border rounded">
                    <input name="email" placeholder="Email" type="email" required class="p-2 mr-2 mb-2 border rounded">
                    <input name="role" placeholder="Role (admin, user, managment)" required class="p-2 mr-2 mb-2 border rounded">
                    <input name="password" placeholder="Password" type="password" required class="p-2 mr-2 mb-2 border rounded">
                    <br>
                    <button type="submit" class="p-2 bg-blue-500 text-gray-100 rounded">
                        Add User
                    </button>
                </form>

                <h3 class="text-lg font-semibold mb-4">Existing Users</h3>

                <table class="min-w-full table-auto">
                    <thead>
                    <tr>
                        <th class="p-2 border">ID</th>
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Email</th>
                        <th class="p-2 border">Role</th>
                        <th class="p-2 border">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="p-2 border">{{ $user->id }}</td>
                            <td class="p-2 border">{{ $user->name }}</td>
                            <td class="p-2 border">{{ $user->email }}</td>
                            <td class="p-2 border">{{ $user->role }}</td>
                            <td class="p-2 border">
                                <form action="{{ route('users.destroy',$user) }}" method="POST" onsubmit="return confirm('Remove this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-500 text-gray-100 rounded">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
