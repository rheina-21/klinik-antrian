<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDokterRequest;
use App\Http\Requests\UpdateDokterRequest;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::with('poli')->get();
        return view('dokters.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::all();
        return view('dokters.create', compact('polis'));
    }

    public function store(StoreDokterRequest $request)
    {
        Dokter::create($request->validated());
        return redirect()->route('dokters.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function show(Dokter $dokter)
    {
        return view('dokters.show', compact('dokter'));
    }

    public function edit(Dokter $dokter)
    {
        $polis = Poli::all();
        return view('dokters.edit', compact('dokter', 'polis'));
    }

    public function update(UpdateDokterRequest $request, Dokter $dokter)
    {
        $dokter->update($request->validated());
        return redirect()->route('dokters.index')->with('success', 'Dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokters.index')->with('success', 'Dokter berhasil dihapus.');
    }
}
