<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Admin\Series;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $allSeries = Series::all();

        //
        return view('admin.menu.series.index', compact('allSeries'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(series $series)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(series $series)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, series $series)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(series $series)
    {
        //
    }
}
