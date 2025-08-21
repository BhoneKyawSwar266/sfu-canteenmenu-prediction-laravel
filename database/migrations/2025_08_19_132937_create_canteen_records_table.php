<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('canteen_records', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('day');
            $table->string('class');        // Yes / No
            $table->string('class_time');   // Morning / Evening
            $table->string('student_name');
            $table->string('gender');
            $table->json('menu_offered');   // store array
            $table->json('meal_chosen')->nullable(); // chosen meals
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('canteen_records');
    }
};
