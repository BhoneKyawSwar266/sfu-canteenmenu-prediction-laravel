<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CanteenRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'date','day','class','class_time','student_name','gender','menu_offered','meal_chosen'
    ];

    protected $casts = [
        'menu_offered' => 'array',
        'meal_chosen' => 'array',
    ];
}
