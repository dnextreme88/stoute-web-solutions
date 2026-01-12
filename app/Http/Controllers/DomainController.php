<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Team;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $domains = Domain::where('team_id', auth()->user()->current_team_id)
            ->orderBy('domain_expires_at', 'asc')
            ->get();

        return view('team.domains.index', compact('domains'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('team.domains.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Team $team)
    {
        // Validate the inputs
        $validated = $request->validate([
            'domain' => 'required|string|max:255',
            'tld' => 'required|string|max:10',
            'registrar' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (!in_array($value, ['client', 'stoute'])) {
                    $fail('The ' . $attribute . ' must be a valid value.');
                    }
                },
            ],
        ]);

        // Build the full domain
        $fullDomain = strtolower($validated['domain'] . '.' . $validated['tld']);

        // Grab the domain data from the registrar
        

        // Create the domain record
        $team->domains()->create([
            'domain' => $validated['domain'],
            'tld' => $validated['tld'],
            'full_domain' => $fullDomain,
            'registrar' => $validated['registrar'],
            'domain_created_at' => '01-01-2000',
            'domain_expires_at' => '01-01-2000',
            'whois_privacy' => 0,
            'whois_privacy_expires_at' => '01-01-2000',
            'auto_renew' => 0,
        ]);

        // Redirect back to the domains index with a success message
        return redirect()->route('team.domains.index', $team)->with('success', 'Domain added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Domain $domain)
    {
        if ($domain->team_id !== auth()->user()->current_team_id) {
            abort(403, 'You are not authorized to edit this domain.');
        }

        return view('team.domains.edit', compact('domain'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Domain $domain)
    {
        if ($domain->team_id !== auth()->user()->current_team_id) {
            abort(403, 'You are not authorized to update this domain.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $domain->update($validated);

        return redirect()->route('team.domains.index')->with('success', 'Domain updated successfully.');
    }
}
