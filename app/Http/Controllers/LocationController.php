<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{

    public function index() {
        $locations = Location::all();
        return view('map', compact('locations'));
    }


    public function create() {
        return view('create');
    }


    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        Location::create($request->all());
        return redirect()->route('locations.map')->with('success', 'Location added!');
    }

     public function destroy(Location $location) {
        $location->delete();
        return redirect()->route('locations.map')->with('success', 'Location deleted!');
    }
}

