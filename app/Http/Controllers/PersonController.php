<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Business;
use App\Models\Tag;

use Illuminate\Http\Request;

class PersonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $people = Person::paginate(25);
        // $people = Person::with('business')->get(); // Eager loading per ottimizzare le query
        return view('person.index', compact('people'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // dd('create');

        $businesses = Business::all();
        $tags = Tag::all();
        return view('person.create', compact('businesses', 'tags'));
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
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        // Person::create($validated);
        $person = new Person();
        $person->firstname = $validated['firstname'];
        $person->lastname = $validated['lastname'];
        $person->email = $validated['email'] ?? null;
        $person->phone = $validated['phone'] ?? null;
        $person->business_id = $validated['business_id'] ?? null;
        $person->save();

        $person->tags()->attach($request->input('tags', [])); // se non ci sono tags selezionati, passo un array vuoto per evitare errori

        return redirect()->route('person.index')->with('success', 'Person created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function view(Person $person)
    {
        //
        return view('person.view', compact('person'));
        

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Person $person)
    {
        //
        $businesses = Business::all();
        $tags = Tag::all();
        return view('person.edit', compact('person', 'businesses', 'tags'));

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
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        $person->firstname = $validated['firstname'];
        $person->lastname = $validated['lastname'];
        $person->email = $validated['email'] ?? null;
        $person->phone = $validated['phone'] ?? null;
        $person->business_id = $validated['business_id'] ?? null;
        $person->save();    

        $person->tags()->sync($request->input('tags', [])); // se non ci sono tags selezionati, passo un array vuoto per evitare errori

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
