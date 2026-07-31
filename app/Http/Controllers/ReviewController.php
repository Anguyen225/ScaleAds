<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller as AppController;

class ReviewController extends AppController
{
    public function index()
    {
        return view('reviews.index');
    }
    public function about()
    {
        return view('reviews.about');
    }
    public function catalog() {
    return view('reviews.catalog');
    }
    public function leaderboard() {
        return view('reviews.leaderboard');
    }
    public function contact() {
        return view('reviews.contact');
    }
}
