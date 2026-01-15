<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Motor;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * Show the form for creating a new Customer and Motor.
     */
    public function create()
    {
        return view('registrations.create');
    }

    /**
     * Store a newly created Customer and Motor in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // Customer Validation
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',

            // Motor Validation
            'no_polisi' => 'required|string|max:20|unique:motors,no_polisi',
            'no_rangka' => 'required|string|max:50',
            'no_mesin' => 'required|string|max:50',
            'tipe_motor' => 'required|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            // 1. Create Customer
            $customer = Customer::create([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_telepon' => $request->no_telepon,
            ]);

            // 2. Create Motor (Linked to Customer)
            Motor::create([
                'customer_id' => $customer->customer_id,
                'no_polisi' => $request->no_polisi,
                'no_rangka' => $request->no_rangka,
                'no_mesin' => $request->no_mesin,
                'tipe_motor' => $request->tipe_motor,
            ]);

            DB::commit();

            return redirect()->route('service-orders.create')
                ->with('success', 'Customer and Motor registered successfully! You can now create a Service Order.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()])->withInput();
        }
    }
}
