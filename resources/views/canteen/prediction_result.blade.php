<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediction Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Prediction Result</h1>

    <!-- Scenario Predictions -->
    <h2 class="text-xl font-semibold mb-2">📊 Scenario Predictions (% of students expected to eat)</h2>
    <table class="min-w-full border border-gray-200 rounded-lg mb-6">
        <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 border-b">Scenario</th>
            <th class="px-4 py-2 border-b">TotalPredictedSales</th>
            <th class="px-4 py-2 border-b">PercentOfStudents</th>
        </tr>
        </thead>
        <tbody>
        @foreach($result['scenario_predictions'] as $s)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border-b">{{ $s['Scenario'] }}</td>
                <td class="px-4 py-2 border-b">{{ $s['TotalPredictedSales'] }}</td>
                <td class="px-4 py-2 border-b">{{ $s['PercentOfStudents'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>



    @php
    use Carbon\Carbon;

    // Determine tomorrow's day name
    $tomorrow = Carbon::tomorrow()->format('l'); // e.g., Sunday

    // Get weekly menu for tomorrow
    $weeklyMenu = config('weeklymenu')[$tomorrow] ?? [];
@endphp

<!-- Tomorrow's Full Menu -->
<h2 class="text-lg font-semibold mb-2">📋 Tomorrow's Full Menu ({{ $tomorrow }})</h2>
<div class="mb-4">
    @foreach($weeklyMenu as $meal)
        <p class="inline-block mr-4 mb-2 px-2 py-1 bg-gray-200 rounded">
            {{ $meal }}
        </p>
    @endforeach
</div>

<!-- Tomorrow's Menu Predictions Table -->
<h2 class="text-xl font-semibold mb-2">🍽️ Tomorrow's Menu Predictions</h2>
<table class="min-w-full border border-gray-200 rounded-lg mb-6">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 border-b">Meal</th>
            <th class="px-4 py-2 border-b">Predicted Portions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($result['tomorrow_menu_predictions'] as $m)
            <tr
                class="hover:bg-gray-100 cursor-pointer"
                onclick="window.location='{{ route('canteen.predictionDetail', ['meal' => urlencode($m['Meal'])]) }}'"
            >
                <td class="px-4 py-2 border-b text-blue-600 hover:underline">
                    {{ $m['Meal'] }}
                </td>
                <td class="px-4 py-2 border-b">{{ $m['Predicted Portions'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>




    <!-- Boys Top Combos -->
    <h2 class="text-xl font-semibold mb-2">👦 Boys — Top Meal Combos</h2>
    <table class="min-w-full border border-gray-200 rounded-lg mb-6">
        <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 border-b">Pair</th>
            <th class="px-4 py-2 border-b">Support %</th>
        </tr>
        </thead>
        <tbody>
        @foreach($result['boys_top_combos'] as $b)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border-b">{{ $b['pair'] }}</td>
                <td class="px-4 py-2 border-b">{{ $b['support_pct'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- Girls Top Combos -->
    <h2 class="text-xl font-semibold mb-2">👧 Girls — Top Meal Combos</h2>
    <table class="min-w-full border border-gray-200 rounded-lg mb-6">
        <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 border-b">Pair</th>
            <th class="px-4 py-2 border-b">Support %</th>
        </tr>
        </thead>
        <tbody>
        @foreach($result['girls_top_combos'] as $g)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border-b">{{ $g['pair'] }}</td>
                <td class="px-4 py-2 border-b">{{ $g['support_pct'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
