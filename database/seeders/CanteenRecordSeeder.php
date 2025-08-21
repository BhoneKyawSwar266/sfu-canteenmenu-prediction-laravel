<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CanteenRecord;
use Carbon\Carbon;

class CanteenRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Weekly menu
        $weeklyMenu = [
            "Monday" => ["ပသျှူးထင်းကြော်","ကြက်ကြော်","ကြက်ချိုချဉ်","ရခိုင်မုန့်တီ","ထမင်းကြော်","မုန့်ဟင်းခါး","ထမင်းဖြူ","Ready Made Noodle","အသုပ်","ကြက်ဉကြော်"],
            "Tuesday" => ["ပန်းပွင့်ကြော်","ကြက်ချိုအာလူး","တရုတ်ထမင်းကြော်","ခေါက်ဆွဲကြော်","စမူဆာသုပ်","ထမင်းကြော်","ထမင်းဖြူ","Ready Made Noodle","အသုပ်","ကြက်ဉကြော်"],
            "Wednesday" => ["ကြက်ကုန်းဘောင်","ကြက်ပင်စိမ်း","ခေါက်ဆွဲကြော်","ထမင်းကြော်","ထမင်းဖြူ","Ready Made Noodle","အသုပ်","ကြက်ဉကြော်"],
            "Thursday" => ["ကြက်ဆီပြန်","ကြက်ဉဟင်း","မလေးရှားညှပ်ခေါက်ဆွဲ","ထမင်းကြော်","ထမင်းဖြူ","Ready Made Noodle","အသုပ်","ကြက်ဉကြော်"],
            "Friday" => ["ကြက်ကြော်","ထမင်းကြော်","အုန်းနို့ခေါက်ဆွဲ","ထမင်းဖြူ","Ready Made Noodle","အသုပ်","ကြက်ဉကြော်"],
            "Saturday" => ["တုန်ယမ်းထမင်းကြော်","ကြာဆံကြော်","ထမင်းဖြူ","Ready Made Noodle","အသုပ်","ကြက်ဉကြော်"],
            "Sunday" => ["တရုတ်ထမင်းကြော်","ကြက်ကြော်","ရခိုင်မုန့်တီ","ထမင်းဖြူ","Ready Made Noodle","အသုပ်","ကြက်ဉကြော်"],
        ];

        // Students: 10 boys + 10 girls
        $students = [];
        for ($i = 1; $i <= 10; $i++) {
            $students[] = ['name' => 'Boy'.$i, 'gender' => 'Male'];
            $students[] = ['name' => 'Girl'.$i, 'gender' => 'Female'];
        }

        $startDate = Carbon::create(2025, 8, 13); // Monday

        for ($i = 0; $i < 7; $i++) { // 7 days
            $date = $startDate->copy()->addDays($i);
            $dayName = $date->format('l');
            $menuForDay = $weeklyMenu[$dayName] ?? [];

            foreach ($students as $student) {
                // Randomly choose 1 or 2 meals
                $mealCount = rand(1, 2);
                $chosenMeals = [];

                if ($mealCount === 1) {
                    $chosenMeals[] = $menuForDay[array_rand($menuForDay)];
                } else {
                    // Ensure 2 different meals
                    if (count($menuForDay) >= 2) {
                        $keys = array_rand($menuForDay, 2);
                        $chosenMeals[] = $menuForDay[$keys[0]];
                        $chosenMeals[] = $menuForDay[$keys[1]];
                    } else {
                        $chosenMeals[] = $menuForDay[0];
                    }
                }

                // Store like your controller
                CanteenRecord::create([
                    'date' => $date->toDateString(),
                    'day' => $dayName,
                    'class' => 'Yes',
                    'class_time' => 'Morning',
                    'student_name' => $student['name'],
                    'gender' => $student['gender'],
                    'menu_offered' => $menuForDay,       // array
                    'meal_chosen' => $chosenMeals,       // array
                ]);
            }
        }
    }
}
