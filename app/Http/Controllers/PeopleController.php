<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class PeopleController extends Controller
{
    public function people()
    {
        // this all was mostly me. my intellisense is on the fritz so when I type like Contact::or "orderBy" doesn't show up and stuff.
        // i had to ask chatgpt about the methods and stuff. used it to search docs.
        return view('people.index', [
            'people' => Contact::orderBy('last_name')->orderBy('first_name')->get(),
        ]);
    }

    public function showPerson(Contact $person)
    {
        return view('people.show', [
            'person' => $person,
            'events' => $person->events()->orderByDesc('event_start_date')->get(),
            'donations' => $person->donations()->orderByDesc('donation_date')->get(),
        ]);
    }
}
