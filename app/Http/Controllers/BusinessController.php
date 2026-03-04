<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Http\Requests\BusinessRequest;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $businesses = Business::paginate(25);
        $businesses = Business::withCount('people')->paginate(25);
        return view('business.index', compact('businesses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('business.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    public function store(BusinessRequest $request)
    {
        // adesso uso le rule di BusinessRequest, che è una Form Request dedicata per la validazione dei dati in ingresso per le operazioni di creazione e aggiornamento di un business
        // $validated = $request->validate([
        //     'business_name' => 'required|string|max:255',
        //     'contact_email' => 'required|email|unique:businesses,contact_email',
        // ]);

        // $validated = $request->validated();
        
        
        // $business = new Business();
        // $business->business_name = $validated['business_name'];
        // $business->contact_email = $validated['contact_email'];
        // $business->save();


        $business = Business::create($request->validated());
        return redirect()->route('business.index')->with('success', 'Business created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Business $business)
    {
        //
    }
    /**
     * Display the specified resource.
     */
    public function view(Business $business)
    {
        //
        return view('business.view', compact('business'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Business $business)
    {
        //
        return view('business.edit', compact('business'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BusinessRequest $request, Business $business)
    {
        //
        $validated = $request->validated();


        $business->business_name = $validated['business_name'];
        $business->contact_email = $validated['contact_email'];
        
        $business->save();

        return redirect()->route('business.index')->with('success', 'Business updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Business $business)
    {
        $business->delete();

        return redirect()->route('business.index')->with('success', 'Business deleted successfully.');
    }
}
