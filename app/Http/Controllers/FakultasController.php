<?php

namespace App\Http\Controllers;

use App\Models\fakultas;
use Illuminate\Http\Request;
use Pest\Support\View;
class FakultasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('fakultas.list-fakultas');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('fakultas.add-fakultas');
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
    public function show(fakultas $fakultas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(fakultas $fakultas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, fakultas $fakultas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(fakultas $fakultas)
    {
        //
    }
}
