<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $utility_bill = Setting::get('default_utility_bill', 0);
        $internet_bill = Setting::get('default_internet_bill', 0);
        return view('settings.index', compact('utility_bill', 'internet_bill'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'default_utility_bill' => 'required|numeric',
            'default_internet_bill' => 'required|numeric',
        ]);

        Setting::set('default_utility_bill', $request->default_utility_bill);
        Setting::set('default_internet_bill', $request->default_internet_bill);

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully');
    }
}
