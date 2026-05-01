<?php

namespace App\Http\Controllers;

use App\Models\Country;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::all();

        return view('countries.index', compact('countries'));
    }

    public function show(Country $country)
    {
        $products = $country->products;

        return view('countries.store', compact('country', 'products'));
    }
}
