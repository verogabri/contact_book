<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonControler extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $people = Person::all();
        return view('person.index', compact('people'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // dd('create');

        return view('person.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request);

        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'nullable|email|unique:people,email',
            'phone' => 'nullable|string|max:20',
        ]);

        // Person::create($validated);
        $person = new Person();
        $person->firstname = $validated['firstname'];
        $person->lastname = $validated['lastname'];
        $person->email = $validated['email'] ?? null;
        $person->phone = $validated['phone'] ?? null;
        $person->save();

        return redirect()->route('person.index')->with('success', 'Person created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Person $person)
    {
        //
        

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Person $person)
    {
        //
        return view('person.edit')->with('person', $person);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Person $person)
    {
        //
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'nullable|email|unique:people,email,' . $person->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $person->firstname = $validated['firstname'];
        $person->lastname = $validated['lastname'];
        $person->email = $validated['email'] ?? null;
        $person->phone = $validated['phone'] ?? null;
        $person->save();    

        return redirect()->route('person.index')->with('success', 'Person updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Person $person)
    {
        //
        $person->delete();

        return redirect()->route('person.index')->with('success', 'Person deleted successfully.');
    }
}
