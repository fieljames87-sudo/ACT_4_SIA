<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function create()
    {
        return view('instrument_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'instrument' => 'required',
            'brand' => 'required|min:2',
            'issue' => 'required|min:10',
            'service' => 'required',
            'schedule' => 'required|date',
        ]);

        return back()->with('success', 'Request submitted successfully!');
    }
}
