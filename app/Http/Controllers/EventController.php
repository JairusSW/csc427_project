<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function events()
    {
        return view('events', [
            'events' => Event::orderByDesc('event_start_date')->get(),
        ]);
    }
}
