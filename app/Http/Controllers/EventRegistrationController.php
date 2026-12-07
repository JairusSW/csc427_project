<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Event;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    public function showRegistrationForm(Contact $person)
    {
        return view('people.registration', [
            'person' => $person,
            'events' => Event::orderByDesc('event_start_date')->get(),
        ]);
    }

    public function registerForEvent(Request $request, Contact $person)
    {
        $validated = $request->validate(['event_id' => 'required|integer|exists:events,event_id']);
        $person->events()->syncWithoutDetaching([$validated['event_id']]);

        return to_route('people')->with('status', 'Event registration saved.');
    }
}
