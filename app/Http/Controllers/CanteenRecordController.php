<?php

namespace App\Http\Controllers;

use App\Models\CanteenRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CanteenRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CanteenRecord::query();

        if ($request->has('date') && $request->date) {
            $query->whereDate('date', $request->date);
        }

        return view('canteen.index', [
            'records' => $query->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('canteen.create', [
            'weeklyMenu' => config('weeklymenu')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $menu = config('weeklymenu')[$request->day] ?? [];

        CanteenRecord::create([
            'date' => $request->date,
            'day' => $request->day,
            'class' => $request->class,
            'class_time' => $request->class_time,
            'student_name' => $request->student_name,
            'gender' => $request->gender,
            'menu_offered' => $menu,
            'meal_chosen' => array_map('trim', explode(',', $request->meal_chosen))
        ]);

        return redirect()->route('canteen.index')->with('success', 'Record Added!');
    }

    // ==============================
    // Prediction Logic
    // ==============================
    public function predict()
    {
        // Get all records
        $records = CanteenRecord::all();

        // Prepare menu list (unique meals offered in DB)
        $menu = $records->pluck('menu_offered')
                        ->flatten()
                        ->unique()
                        ->values()
                        ->all();

        // Total students
        $total_students = $records->count();

        // Prepare gender data with baskets (direct JSON-safe format)
        $gender_data = $records->groupBy('gender')->map(function ($group, $gender) {
            $baskets = $group->pluck('meal_chosen')->map(function ($meals) {
                if (is_array($meals)) {
                    return $meals;
                }
                return json_decode($meals, true) ?? [];
            })->toArray();

            return [
                'Gender' => $gender,
                'Basket' => $baskets
            ];
        })->values()->all();

        // Prepare final payload for Flask
        $payload = [
            'menu' => $menu,
            'total_students' => $total_students,
            'gender_data' => $gender_data
        ];

        // Send POST request to Flask API
        $response = Http::post('http://127.0.0.1:5000/predict', $payload);

        if ($response->failed()) {
            return redirect()->back()->with('error', 'Prediction API failed.');
        }

        $result = $response->json();

        // Pass result to Blade
        return view('canteen.prediction_result', compact('result'));
    }

    // ==============================
    // Ingredient Breakdown (from prediction)
    // ==============================
    public function showPredictions()
    {
        // Example predictions (replace with Flask response in production)
        $predictions = [
            ["Meal" => "ကြက်ကြော်", "Predicted Portions" => 80],
            ["Meal" => "ထမင်းကြော်", "Predicted Portions" => 120],
        ];

        $recipes = config('recipes'); // recipes.php

        foreach ($predictions as &$pred) {
            $meal = $pred["Meal"];
            $portions = $pred["Predicted Portions"];
            $ingredients = [];

            if (isset($recipes[$meal])) {
                foreach ($recipes[$meal] as $ingredient => $grams) {
                    // Multiply ingredient amount × portions
                    $ingredients[$ingredient] = $grams * $portions;
                }
            }

            $pred["Ingredients"] = $ingredients;
        }

        return view('canteen.predictions', compact('predictions'));
    }



    public function predictionDetail($meal)
    {
        $recipes = config('recipes');

        return view('canteen.predictionDetail', [
            'meal' => urldecode($meal),
            'ingredients' => $recipes[urldecode($meal)] ?? []
        ]);
    }

}
