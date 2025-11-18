<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\House;

class WelcomeController extends Controller
{
    public function home(Request $request)
    {
        $query = House::query();

        // Search by keyword
        if ($request->q) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('area', 'like', "%{$keyword}%")
                  ->orWhere('city', 'like', "%{$keyword}%");
            });
        }

        $houses = $query->get();

        return view('welcome', compact('houses'));
    }
}
