<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function donations()
    {
        return view('donations', [
            'donations' => Donation::orderByDesc('donation_date')->get(),
        ]);
    }

    public function showDonationForm(Contact $person)
    {
        return view('people.donation', ['person' => $person]);
    }

    public function saveDonation(Request $request, Contact $person)
    {
        $validated = $request->validate([
            'donation_amount' => 'required|numeric',
            'donation_date' => 'required|date_format:Y-m-d',
        ]);

        if ($person->donor_id === null) {
            $person->donor_id = Contact::max('donor_id') + 1;
            $person->save();
        }

        $person->donations()->create($validated);

        return to_route('people')->with('status', 'Donation saved.');
    }
}
