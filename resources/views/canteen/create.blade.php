<!-- resources/views/canteen/create.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Canteen Record</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Canteen Record Form</h1>

        <form action="{{ route('canteen.store') }}" method="POST">
            @csrf

            <!-- Date -->
            <div class="mb-4">
                <label for="date" class="block text-gray-700 font-semibold mb-2">Date:</label>
                <input type="date" id="date" name="date" required
                       class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Day -->
            <div class="mb-4">
                <label for="day" class="block text-gray-700 font-semibold mb-2">Day:</label>
                <select name="day" id="day" required
                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach(config('weeklymenu') as $day => $meals)
                        <option value="{{ $day }}">{{ $day }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Class -->
            <div class="mb-4">
                <label for="class" class="block text-gray-700 font-semibold mb-2">Class:</label>
                <select name="class" id="class"
                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>

            <!-- Class Time -->
            <div class="mb-4">
                <label for="class_time" class="block text-gray-700 font-semibold mb-2">Class Time:</label>
                <select name="class_time" id="class_time"
                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Morning">Morning</option>
                    <option value="Evening">Evening</option>
                </select>
            </div>

            <!-- Student Name -->
            <div class="mb-4">
                <label for="student_name" class="block text-gray-700 font-semibold mb-2">Student Name:</label>
                <input type="text" id="student_name" name="student_name" required
                       class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Gender -->
            <div class="mb-4">
                <label for="gender" class="block text-gray-700 font-semibold mb-2">Gender:</label>
                <select name="gender" id="gender"
                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <!-- Menu Offered -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Menu Offered:</label>
                <div id="menu-offered"
                     class="border border-gray-300 rounded-lg p-4 bg-gray-50 text-gray-600">
                    <span class="text-sm italic">Select a day to see the menu.</span>
                </div>
            </div>

            <!-- Meal Chosen -->
            <div class="mb-6">
                <label for="meal_chosen" class="block text-gray-700 font-semibold mb-2">Meal Chosen:</label>
                <input type="text" id="meal_chosen" name="meal_chosen"
                       placeholder="Click a menu item above..."
                       class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                Save
            </button>
        </form>
    </div>

    <script>
        document.getElementById('day').addEventListener('change', function(){
            let day = this.value;
            let menus = @json(config('weeklymenu'));
            let div = document.getElementById('menu-offered');
            div.innerHTML = ""; // Clear previous content

            if (menus[day]) {
                menus[day].forEach(meal => {
                    let span = document.createElement('span');
                    span.textContent = meal;
                    span.className = "cursor-pointer inline-block bg-blue-100 hover:bg-blue-200 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded-full m-1 transition";

                    // When clicked → add meal to input
                    span.addEventListener('click', function() {
                        let input = document.getElementById('meal_chosen');
                        if (input.value) {
                            input.value += ", " + meal;  // append if already has value
                        } else {
                            input.value = meal;
                        }
                    });

                    div.appendChild(span);
                });
            }
        });
    </script>
</body>
</html>
