<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use App\Models\HolidayCountry;
use Illuminate\Support\Facades\Log;

use Flux;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $holidayCountries = HolidayCountry::orderBy('name')->get();
        return view('team.create', compact('holidayCountries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeamRequest $request)
    {
        // The request is already validated at this point
        $team = Team::create($request->validated());

        // Add the current user as the owner of the team
        $team->members()->attach(auth()->user(), ['role' => 'owner']);

        // Attach the selected holiday countries to the team
        if ($request->has('holiday_countries')) {
            $team->holidayCountries()->attach($request->input('holiday_countries'));
        }

        // Set the new team as the current team
        auth()->user()->update(['current_team_id' => $team->id]);

        // Redirect to the team dashboard
        return redirect()->route('team.dashboard', $team);
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeamRequest $request, Team $team)
    {
        // The request is already validated at this point
        $team->update($request->validated());

        // Show toast notification
        Flux::toast(text: 'Team details updated successfully.', variant: 'success');

        // Redirect back to the team edit page
        return redirect()->route('teams.edit', $team);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        //
    }

    /**
     * Show the dashboard for the team.
     */
    public function dashboard(Team $team)
    {
        $user = auth()->user();

        // Check if the user is a member of the team
        if (!$team->members->contains($user->id)) {
            abort(403, 'You are not a member of this team.');
        }

        // Update the user's current team
        if ($user->current_team_id !== $team->id) {
            $user->update(['current_team_id' => $team->id]);
        }

        return view('team.dashboard', compact('team'));
    }
}
