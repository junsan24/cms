<?php

namespace App\Http\Controllers;

use App\Models\Review;

class HomeController extends Controller
{
    public function index() {
        $reviews = Review::latest()->get();
        return view('frontend.index', compact('reviews'));
    }
}
