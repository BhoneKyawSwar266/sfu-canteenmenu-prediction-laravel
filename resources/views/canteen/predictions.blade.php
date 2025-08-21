<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediction Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tooltip {
            display: none;
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 50;
            font-size: 14px;
        }
        .tooltip ul { list-style-type: disc; margin-left: 20px; }
    </style>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow-md relative">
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

    <!-- Tomorrow's Menu Predictions -->
    <h2 class="text-xl font-semibold mb-2">🍽️ Tomorrow's Menu Predictions</h2>
    <table class="min-w-full border border-gray-200 rounded-lg mb-6 relative">
        <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 border-b">Meal</th>
            <th class="px-4 py-2 border-b">Predicted Portions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($result['tomorrow_menu_predictions'] as $m)
            <tr class="hover:bg-gray-50 cursor-pointer meal-row"
                data-meal="{{ $m['Meal'] }}"
                data-ingredients='@json($result['ingredients_breakdown'][$m['Meal']] ?? [])'>
                <td class="px-4 py-2 border-b">{{ $m['Meal'] }}</td>
                <td class="px-4 py-2 border-b">{{ $m['Predicted Portions'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div id="tooltip" class="tooltip"></div>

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

<script>
    const tooltip = document.getElementById("tooltip");

    document.querySelectorAll(".meal-row").forEach(row => {
        row.addEventListener("mouseenter", (e) => {
            const meal = row.dataset.meal;
            const ingredients = JSON.parse(row.dataset.ingredients);

            let content = `<strong>${meal} — Ingredients Needed</strong><ul>`;
            Object.entries(ingredients).forEach(([ing, grams]) => {
                content += `<li>${ing}: ${grams >= 1000 ? (grams/1000).toFixed(2)+' kg' : grams+' g'}</li>`;
            });
            content += `</ul>`;

            tooltip.innerHTML = content;
            tooltip.style.display = "block";
            tooltip.style.left = e.pageX + "px";
            tooltip.style.top = e.pageY + "px";
        });

        row.addEventListener("mouseleave", () => {
            tooltip.style.display = "none";
        });
    });
</script>

</body>
</html>
