<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Township;
use App\Http\Resources\TownshipsResource;
use App\Http\Resources\TownshipsCollection;

class TownshipsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $townships = Township::all();
        // return TownshipsResource::collection($townships);
        return new TownshipsCollection($townships);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
