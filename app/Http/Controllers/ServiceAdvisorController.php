<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceAdvisorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $advisors = \App\Models\ServiceAdvisor::all();
        return view('service_advisors.index', compact('advisors'));
    }

    public function create()
    {
        return view('service_advisors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_advisor' => 'required',
            'nip' => 'required',
            'no_telepon' => 'required',
        ]);

        \App\Models\ServiceAdvisor::create($request->all());

        return redirect()->route('service-advisors.index')
            ->with('success', 'Advisor created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $advisor = \App\Models\ServiceAdvisor::find($id);
        return view('service_advisors.edit', compact('advisor'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_advisor' => 'required',
            'nip' => 'required',
            'no_telepon' => 'required',
        ]);

        $advisor = \App\Models\ServiceAdvisor::find($id);
        $advisor->update($request->all());

        return redirect()->route('service-advisors.index')
            ->with('success', 'Advisor updated successfully');
    }

    public function destroy(string $id)
    {
        \App\Models\ServiceAdvisor::find($id)->delete();
        return redirect()->route('service-advisors.index')
            ->with('success', 'Advisor deleted successfully');
    }
}
