<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;
use App\Http\Requests\StorePoliRequest;
use App\Http\Requests\UpdatePoliRequest;

class PoliController extends Controller
{
    public function index()
    {
        $polis = Poli::all();
        return view('polis.index', compact('polis'));
    }

    public function create()
    {
        return view('polis.create');
    }

    public function store(StorePoliRequest $request)
    {
        Poli::create($request->validated());
        return redirect()->route('polis.index')->with('success', 'Poli berhasil ditambahkan.');
    }

    public function show(Poli $poli)
    {
        return view('polis.show', compact('poli'));
    }

    public function edit(Poli $poli)
    {
        return view('polis.edit', compact('poli'));
    }

    public function update(UpdatePoliRequest $request, Poli $poli)
    {
        $poli->update($request->validated());
        return redirect()->route('polis.index')->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli)
    {
        $poli->delete();
        return redirect()->route('polis.index')->with('success', 'Poli berhasil dihapus.');
    }
}
