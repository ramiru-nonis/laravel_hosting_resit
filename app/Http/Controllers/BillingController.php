<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $billing = $user->billing;

        return view('profile.billing', compact('billing'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'apartment' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'zipcode' => 'required|string|max:20',
        ]);

        $user = Auth::user();
        
        $billing = $user->billing ?? new Billing(['customerID' => $user->id]);
        
        $billing->address = $request->address;
        $billing->apartment = $request->apartment;
        $billing->city = $request->city;
        $billing->country = $request->country;
        $billing->zipcode = $request->zipcode;
        
        $billing->save();

        return redirect()->route('profile.billing')->with('success', 'Billing information updated successfully.');
    }
}
