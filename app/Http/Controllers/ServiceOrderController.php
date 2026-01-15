<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = \App\Models\ServiceOrder::with(['customer', 'motor', 'serviceAdvisor'])->get();
        return view('service_orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = \App\Models\Customer::all();
        $motors = \App\Models\Motor::all();
        $advisors = \App\Models\ServiceAdvisor::all();
        return view('service_orders.create', compact('customers', 'motors', 'advisors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'motor_id' => 'required',
            'service_advisor_id' => 'required',
        ]);

        $data = $request->all();
        $data['tanggal'] = date('Y-m-d');
        $data['waktu_order'] = date('H:i:s');
        $data['nama_perusahaan'] = 'Bengkel Jaya';
        $data['create_at'] = now();

        \App\Models\ServiceOrder::create($data);

        return redirect()->route('service-orders.index')
            ->with('success', 'Service Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = \App\Models\ServiceOrder::with(['customer', 'motor', 'serviceAdvisor', 'orderLists.package', 'orderLists.sparepart'])->findOrFail($id);
        $packages = \App\Models\Package::all();
        $spareparts = \App\Models\Sparepart::where('stok', '>', 0)->get();

        return view('service_orders.show', compact('order', 'packages', 'spareparts'));
    }

    public function addPackage(Request $request, string $id)
    {
        $request->validate(['package_id' => 'required']);
        $package = \App\Models\Package::find($request->package_id);

        \App\Models\OrderList::create([
            'service_order_id' => $id,
            'package_id' => $package->package_id,
            'tipe_item' => 'package',
            'order_no' => 'ORD-' . time(), // Generated Order No
            'nama_item' => $package->nama_package,
            'qty' => 1,
            'total' => $package->harga_package
        ]);

        $this->calculateTotal($id);
        return back()->with('success', 'Package added successfully');
    }

    public function addSparepart(Request $request, string $id)
    {
        $request->validate([
            'sparepart_id' => 'required',
            'qty' => 'required|integer|min:1'
        ]);

        $part = \App\Models\Sparepart::find($request->sparepart_id);

        if ($part->stok < $request->qty) {
            return back()->with('error', 'Insufficient Stock!');
        }

        \App\Models\OrderList::create([
            'service_order_id' => $id,
            'sparepart_id' => $part->sparepart_id,
            'tipe_item' => 'sparepart',
            'order_no' => 'ORD-' . time(), // Generated Order No
            'nama_item' => $part->nama_sparepart,
            'qty' => $request->qty,
            'total' => $part->harga_jual * $request->qty
        ]);

        // Decrease stock
        $part->decrement('stok', $request->qty);

        $this->calculateTotal($id);
        return back()->with('success', 'Sparepart added successfully');
    }

    public function deleteItem(string $id)
    {
        $item = \App\Models\OrderList::findOrFail($id);
        $orderId = $item->service_order_id;

        // Restore stock if it's a sparepart
        if ($item->tipe_item == 'sparepart' && $item->sparepart_id) {
            \App\Models\Sparepart::find($item->sparepart_id)->increment('stok', $item->qty);
        }

        $item->delete();
        $this->calculateTotal($orderId);

        return back()->with('success', 'Item removed successfully');
    }

    private function calculateTotal($orderId)
    {
        $order = \App\Models\ServiceOrder::find($orderId);

        $totalService = \App\Models\OrderList::where('service_order_id', $orderId)
            ->where('tipe_item', 'package')
            ->sum('total');

        $totalParts = \App\Models\OrderList::where('service_order_id', $orderId)
            ->where('tipe_item', 'sparepart')
            ->sum('total');

        $order->update([
            'total_service' => $totalService,
            'total_sparepart' => $totalParts,
            'total_bayar' => $totalService + $totalParts
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\ServiceOrder::find($id)->delete();
        return redirect()->route('service-orders.index')
            ->with('success', 'Service Order deleted successfully');
    }

    public function print(string $id)
    {
        $order = \App\Models\ServiceOrder::with(['customer', 'motor', 'serviceAdvisor', 'orderLists'])->findOrFail($id);

        $packages = $order->orderLists->where('tipe_item', 'package');
        $spareparts = $order->orderLists->where('tipe_item', 'sparepart');

        return view('service_orders.invoice', compact('order', 'packages', 'spareparts'));
    }
}
