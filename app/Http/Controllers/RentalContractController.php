<?php

namespace App\Http\Controllers;

use App\Models\RentalContract;
use Illuminate\Http\Request;

use App\Models\Contact;
use App\Models\Car;

class RentalContractController extends Controller
{
    public function index()
    {
        $contracts = RentalContract::with(['contact', 'car'])->latest()->paginate(10);
        return view('contracts_rental.index', compact('contracts'));
    }

    public function create()
    {
        $contacts = Contact::orderBy('name')->get();
        $cars = Car::where('type', 'Rental')->where('status', 'Available')->orderBy('brand')->get();
        return view('contracts_rental.create', compact('contacts', 'cars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string',
            'terms' => 'nullable|string',
        ]);

        RentalContract::create($validated);

        return redirect()->route('rental-contracts.index')->with('success', 'Contrat de location créé.');
    }

    public function show(RentalContract $rentalContract)
    {
        return view('contracts_rental.show', compact('rentalContract'));
    }

    public function edit(RentalContract $rentalContract)
    {
        $contacts = Contact::orderBy('name')->get();
        $cars = Car::where('type', 'Rental')->orderBy('brand')->get();
        return view('contracts_rental.edit', compact('rentalContract', 'contacts', 'cars'));
    }

    public function update(Request $request, RentalContract $rentalContract)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string',
            'terms' => 'nullable|string',
        ]);

        $rentalContract->update($validated);

        return redirect()->route('rental-contracts.index')->with('success', 'Contrat mis à jour.');
    }

    public function destroy(RentalContract $rentalContract)
    {
        $rentalContract->delete();
        return redirect()->route('rental-contracts.index')->with('success', 'Contrat supprimé.');
    }
}
