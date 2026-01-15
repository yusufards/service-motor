<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = \App\Models\Package::all();
        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_package' => 'required',
            'nama_package' => 'required',
            'deskripsi' => 'required',
            'harga_package' => 'required|numeric',
        ]);

        \App\Models\Package::create($request->all());

        return redirect()->route('packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $package = \App\Models\Package::find($id);
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_package' => 'required',
            'nama_package' => 'required',
            'deskripsi' => 'required',
            'harga_package' => 'required|numeric',
        ]);

        $package = \App\Models\Package::find($id);
        $package->update($request->all());

        return redirect()->route('packages.index')
            ->with('success', 'Package updated successfully');
    }

    public function destroy(string $id)
    {
        \App\Models\Package::find($id)->delete();
        return redirect()->route('packages.index')
            ->with('success', 'Package deleted successfully');
    }
}
