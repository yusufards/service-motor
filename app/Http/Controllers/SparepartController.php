<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SparepartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spareparts = \App\Models\Sparepart::all();
        return view('spareparts.index', compact('spareparts'));
    }

    public function create()
    {
        return view('spareparts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_sparepart' => 'required',
            'nama_sparepart' => 'required',
            'kategori' => 'required',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        \App\Models\Sparepart::create($request->all());

        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $sparepart = \App\Models\Sparepart::find($id);
        return view('spareparts.edit', compact('sparepart'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_sparepart' => 'required',
            'nama_sparepart' => 'required',
            'kategori' => 'required',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        $sparepart = \App\Models\Sparepart::find($id);
        $sparepart->update($request->all());

        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart updated successfully');
    }

    public function destroy(string $id)
    {
        \App\Models\Sparepart::find($id)->delete();
        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart deleted successfully');
    }
}
