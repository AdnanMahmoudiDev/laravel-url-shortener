<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("index");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'original_url' => 'required|url'
    ]);

    $shortCode = Str::random(6);

    $link = Link::create([
        'original_url' => $request->original_url,
        'short_code' => $shortCode
    ]);

    $shortUrl = url('/') . '/' . $shortCode;

    return redirect('/')->with('short_url', $shortUrl);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
    public function redirect($code)
{
    $link = Link::where('short_code', $code)->firstOrFail();

    $link->increment('visits');

    return redirect($link->original_url);
}

}
