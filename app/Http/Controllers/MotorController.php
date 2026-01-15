<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MotorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $motors = \App\Models\Motor::with('customer')->get();
        return view('motors.index', compact('motors'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $motors = \App\Models\Motor::with('customer')
            ->where('no_polisi', 'like', "%{$query}%")
            ->limit(10)
            ->get();
        return response()->json($motors);
    }

    public function create()
    {
        $customers = \App\Models\Customer::all();
        return view('motors.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'no_polisi' => 'required',
            'no_rangka' => 'required',
            'no_mesin' => 'required',
            'tipe_motor' => 'required',
        ]);

        \App\Models\Motor::create($request->all());

        return redirect()->route('motors.index')
            ->with('success', 'Motor created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $motor = \App\Models\Motor::find($id);
        $customers = \App\Models\Customer::all();
        return view('motors.edit', compact('motor', 'customers'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'customer_id' => 'required',
            'no_polisi' => 'required',
            'no_rangka' => 'required',
            'no_mesin' => 'required',
            'tipe_motor' => 'required',
        ]);

        $motor = \App\Models\Motor::find($id);
        $motor->update($request->all());

        return redirect()->route('motors.index')
            ->with('success', 'Motor updated successfully');
    }

    public function destroy(string $id)
    {
        \App\Models\Motor::find($id)->delete();
        return redirect()->route('motors.index')
            ->with('success', 'Motor deleted successfully');
    }
}
