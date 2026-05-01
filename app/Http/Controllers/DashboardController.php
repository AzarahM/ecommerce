<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $points = session()->get('points', 0);

        $badges = [];

        if ($points >= 10) {
            $badges[] = 'Cultural Explorer';
        }

        if ($points >= 30) {
            $badges[] = 'Global Shopper';
        }

        if ($points >= 50) {
            $badges[] = 'Culture Cart Champion';
        }

        return view('dashboard', compact('points', 'badges'));
    }
}
