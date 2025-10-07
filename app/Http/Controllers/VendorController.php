<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    // Lijst van vendors
    public function index()
    {
        $vendors = Vendor::all();
        return view('vendors.index', compact('vendors'));
    }

    // Formulier om nieuwe vendor toe te voegen
    public function create()
    {
        return view('vendors.create');
    }

    // Opslaan van nieuwe vendor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bedrijfsnaam' => 'required|string|max:255',
            'contactpersoon' => 'nullable|string|max:255',
            'adres' => 'nullable|string|max:255',
            'postcode' => 'nullable|string|max:20',
            'plaats' => 'nullable|string|max:100',
            'telefoonnummer' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        Vendor::create($validated);

        return redirect('/vendors')->with('success', 'Vendor toegevoegd!');
    }
}
