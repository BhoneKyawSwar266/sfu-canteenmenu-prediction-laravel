<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $meal }} - Ingredient Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4">🍽️ {{ $meal }} - Ingredient Breakdown</h1>

    <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 border-b">Ingredient</th>
                <th class="px-4 py-2 border-b">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ingredients as $ingredient => $amount)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border-b">{{ $ingredient }}</td>
                    <td class="px-4 py-2 border-b">
                        @if(is_numeric($amount))
                            {{ $amount }} g
                        @else
                            {{ $amount }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('canteen.index') }}"
       class="mt-4 inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
       ⬅ Back
    </a>
</div>
</body>
</html>
