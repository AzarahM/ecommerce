<?php

namespace App\Http\Controllers;

use App\Models\Country;

class HomeController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function index()
    {
        $countries = Country::all();

        return view('pages.default.homepage', compact('countries'));
    }
}
