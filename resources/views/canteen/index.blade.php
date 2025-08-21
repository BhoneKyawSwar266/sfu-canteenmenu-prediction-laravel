<!-- resources/views/canteen/index.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Records</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">
    <div class="max-w-8xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Canteen Records</h1>

        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('canteen.create') }}"
                class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                Add New Record
            </a>

            <form id="predictForm" method="POST" action="{{ route('canteen.predict') }}">
                @csrf
                <button type="submit"
                    class="mb-4 bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">
                    Predict
                </button>
            </form>


            <!-- Date Filter Form -->
            <form method="GET" action="{{ route('canteen.index') }}" class="flex items-center space-x-2">
                <input type="date" name="date" value="{{ request('date') }}"
                    class="border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Filter</button>
                @if(request('date'))
                    <a href="{{ route('canteen.index') }}"
                       class="bg-gray-500 text-white px-3 py-2 rounded hover:bg-gray-600 transition">Clear</a>
                @endif
            </form>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 border-b">Date</th>
                        <th class="px-4 py-2 border-b">Day</th>
                        <th class="px-4 py-2 border-b">Class</th>
                        <th class="px-4 py-2 border-b">Class Time</th>
                        <th class="px-4 py-2 border-b">Student Name</th>
                        <th class="px-4 py-2 border-b">Gender</th>
                        <th class="px-4 py-2 border-b">Menu Offered</th>
                        <th class="px-4 py-2 border-b">Meal Chosen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border-b">{{ $record->date }}</td>
                            <td class="px-4 py-2 border-b">{{ $record->day }}</td>
                            <td class="px-4 py-2 border-b">{{ $record->class }}</td>
                            <td class="px-4 py-2 border-b">{{ $record->class_time }}</td>
                            <td class="px-4 py-2 border-b">{{ $record->student_name }}</td>
                            <td class="px-4 py-2 border-b">{{ $record->gender }}</td>
                            <td class="px-4 py-2 border-b">
                                @if (is_array($record->menu_offered))
                                    @foreach ($record->menu_offered as $meal)
                                        <span
                                            class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded m-1">{{ $meal }}</span>
                                    @endforeach
                                @else
                                    {{ $record->menu_offered }}
                                @endif
                            </td>

                            <td class="px-4 py-2 border-b">
                                @if (is_array($record->meal_chosen))
                                    {{ implode(', ', $record->meal_chosen) }}
                                @else
                                    {{ $record->meal_chosen }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center px-4 py-4 text-gray-500">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
