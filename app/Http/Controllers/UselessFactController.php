<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UselessFact;
use App\Http\Resources\UselessFactResource;
use Illuminate\Http\Request;

class UselessFactController extends Controller
{
    /**
     * Display a listing of the useless facts.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $facts = UselessFact::all();
        return UselessFactResource::collection($facts);
    }

    /**
     * Store a newly created useless fact.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Http\Resources\UselessFactResource
     */
    public function store(Request $request)
    {
        // Validate input data as needed
        $fact = UselessFact::create($request->all());
        return new UselessFactResource($fact);
    }

    /**
     * Display the specified useless fact.
     *
     * @param  \App\Models\UselessFact  $uselessFact
     * @return \App\Http\Resources\UselessFactResource
     */
    public function show(UselessFact $uselessFact)
    {
        return new UselessFactResource($uselessFact);
    }

    /**
     * Update the specified useless fact.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\UselessFact  $uselessFact
     * @return \App\Http\Resources\UselessFactResource
     */
    public function update(Request $request, UselessFact $uselessFact)
    {
        $uselessFact->update($request->all());
        return new UselessFactResource($uselessFact);
    }

    /**
     * Remove the specified useless fact.
     *
     * @param  \App\Models\UselessFact  $uselessFact
     * @return \Illuminate\Http\Response
     */
    public function destroy(UselessFact $uselessFact)
    {
        $uselessFact->delete();
        return response()->json(null, 204);
    }
}