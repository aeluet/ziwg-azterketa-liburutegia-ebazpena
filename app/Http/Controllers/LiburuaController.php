<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLiburuaRequest;
use App\Http\Requests\UpdateLiburuaRequest;
use App\Models\Egilea;
use App\Models\Generoa;
use App\Models\Liburua;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LiburuaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $liburuak = Liburua::all();

        return view('liburuak.index', compact('liburuak'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {

        $generoak = Generoa::all();
        $egileak = Egilea::all();

        return view('liburuak.create', compact('generoak', 'egileak'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLiburuaRequest $request): RedirectResponse
    {
        $datuak = $request->validated();

        if ($request->hasFile('azala')) {
            $datuak['azala'] = $request->file('azala')->store('liburuak', 'public');
        }

        Liburua::create($datuak);

        return redirect()->route('liburuak.index')->with('success', 'Liburua sortu da.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Liburua $liburua): View
    {
        return view('liburuak.show', compact('liburua'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Liburua $liburua): View
    {

        $generoak = Generoa::all();
        $egileak = Egilea::all();

        return view('liburuak.edit', compact('liburua', 'generoak', 'egileak'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLiburuaRequest $request, Liburua $liburua): RedirectResponse
    {
        $datuak = $request->validated();

        if ($request->hasFile('azala')) {
            if ($liburua->azala) {
                Storage::disk('public')->delete($liburua->azala);
            }

            $datuak['azala'] = $request->file('azala')->store('liburuak', 'public');
        } else {
            unset($datuak['azala']);
        }

        $liburua->update($datuak);

        return redirect()->route('liburuak.index')->with('success', 'Liburua eguneratu da.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Liburua $liburua): RedirectResponse
    {
        if ($liburua->azala) {
            Storage::disk('public')->delete($liburua->azala);
        }

        $liburua->delete();

        return redirect()->route('liburuak.index')->with('success', 'Liburua ezabatu da.');
    }
}
