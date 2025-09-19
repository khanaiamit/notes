{{-- resources/views/note/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow mb-8">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-600">Notes App</h1>
            <a href="{{ route('note-create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                ➕ Create Note
            </a>
        </div>
    </nav>

    <!-- Notes List -->
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-700">📒 All Notes</h2>

            <div class="flex gap-2">
                <!-- Back to Previous Page -->
                <a href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
                    ⬅ Back
                </a>

                <!-- Back to Home Page -->
                <a href="{{ route('index') }}"
                    class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                    🏠 Home
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (Session::has('flash_success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 border border-green-300 rounded">
                {{ Session::get('flash_success') }}
            </div>
        @endif
        @if (Session::has('flash_error'))
            <div class="mb-4 p-3 bg-red-100 text-red-700 border border-red-300 rounded">
                {{ Session::get('flash_error') }}
            </div>
        @endif

        @if ($notes->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($notes as $note)
                    <div
                        class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-2 truncate">{{ $note->title }}</h3>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                                {{ Str::limit($note->content, 120) }}
                            </p>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500">
                            <span>📅 {{ $note->created_at->format('d M Y') }}</span>
                            <span
                                class="px-2 py-1 text-xs rounded 
                                {{ $note->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ ucfirst($note->status) }}
                            </span>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('note-edit', $note->id) }}"
                                class="px-3 py-1 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600 transition">
                                Edit
                            </a>
                            <form action="{{ route('note-destroy', $note->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $notes->links('pagination::tailwind') }}
            </div>
        @else
            <p class="text-gray-600">No notes found. Start by
                <a href="{{ route('note-create') }}" class="text-blue-600 hover:underline">creating one</a>.
            </p>
        @endif
    </div>

</body>

</html>
