<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index()
    {
        // Fetch all holidays
        $holidays = Holiday::all();

        return view('holidays.index', compact('holidays'));
    }

    public function show(Holiday $holiday)
    {
        // Show a specific holiday
        return view('holidays.show', compact('holiday'));
    }
}
