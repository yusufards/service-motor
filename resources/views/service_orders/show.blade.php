@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Order #{{ $order->service_order_id }} Details</h1>
        <div>
            <a href="{{ route('service-orders.print', $order->service_order_id) }}" target="_blank"
                class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded mr-2">
                Print Invoice
            </a>
            <a href="{{ route('service-orders.index') }}" class="text-blue-500 hover:text-blue-700"> Back to List</a>
        </div>
    </div>

    <!-- Header Info -->
    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-6 flex flex-wrap">
        <div class="w-full md:w-1/3 mb-4">
            <h3 class="font-bold text-gray-700">Customer</h3>
            <p>{{ $order->customer->nama }}</p>
            <p class="text-sm text-gray-500">{{ $order->customer->no_telepon }}</p>
        </div>
        <div class="w-full md:w-1/3 mb-4">
            <h3 class="font-bold text-gray-700">Motor</h3>
            <p>{{ $order->motor->no_polisi }}</p>
            <p class="text-sm text-gray-500">{{ $order->motor->tipe_motor }}</p>
        </div>
        <div class="w-full md:w-1/3 mb-4">
            <h3 class="font-bold text-gray-700">Advisor</h3>
            <p>{{ $order->serviceAdvisor->nama_advisor }}</p>
            <p class="text-sm text-gray-500">{{ $order->tanggal }} {{ $order->waktu_order }}</p>
        </div>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-wrap -mx-2">
        <!-- Add Items Forms -->
        <div class="w-full md:w-1/2 px-2 mb-6">
            <div class="bg-blue-50 border border-blue-200 rounded p-4">
                <h3 class="font-bold text-blue-800 mb-3">+ Add Service Package</h3>
                <form action="{{ route('service-orders.addPackage', $order->service_order_id) }}" method="POST">
                    @csrf
                    <div class="flex gap-2">
                        <select name="package_id" class="flex-1 p-2 border rounded">
                            <option value="">Select Package...</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->package_id }}">{{ $pkg->nama_package }} - Rp
                                    {{ number_format($pkg->harga_package) }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="w-full md:w-1/2 px-2 mb-6">
            <div class="bg-green-50 border border-green-200 rounded p-4">
                <h3 class="font-bold text-green-800 mb-3">+ Add Sparepart</h3>
                <form action="{{ route('service-orders.addSparepart', $order->service_order_id) }}" method="POST">
                    @csrf
                    <div class="flex gap-2">
                        <select name="sparepart_id" class="flex-1 p-2 border rounded">
                            <option value="">Select Part...</option>
                            @foreach($spareparts as $part)
                                <option value="{{ $part->sparepart_id }}">{{ $part->nama_sparepart }} - Rp
                                    {{ number_format($part->harga_jual) }} (Stok: {{ $part->stok }})
                                </option>
                            @endforeach
                        </select>
                        <input type="number" name="qty" value="1" min="1" class="w-16 p-2 border rounded" placeholder="Qty">
                        <button type="submit"
                            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Transaction List -->
    <div class="bg-white shadow-md rounded overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4 border-b">Type</th>
                    <th class="p-4 border-b">Item Name</th>
                    <th class="p-4 border-b text-right">Qty</th>
                    <th class="p-4 border-b text-right">Price/Total</th>
                    <th class="p-4 border-b text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderLists as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4">
                            <span
                                class="px-2 py-1 text-xs rounded {{ $item->tipe_item == 'package' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($item->tipe_item) }}
                            </span>
                        </td>
                        <td class="p-4">{{ $item->nama_item }}</td>
                        <td class="p-4 text-right">{{ $item->qty }}</td>
                        <td class="p-4 text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td class="p-4 text-center">
                            <form action="{{ route('service-orders.deleteItem', $item->order_item_id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 font-bold"
                                    onclick="return confirm('Remove item?')">&times;</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if($order->orderLists->isEmpty())
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">No items added yet.</td>
                    </tr>
                @endif
            </tbody>
            <tfoot class="bg-gray-50 font-bold">
                <tr>
                    <td colspan="3" class="p-4 text-right">Total Service:</td>
                    <td class="p-4 text-right">Rp {{ number_format($order->total_service, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="3" class="p-4 text-right">Total Spareparts:</td>
                    <td class="p-4 text-right">Rp {{ number_format($order->total_sparepart, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
                <tr class="text-xl text-blue-800">
                    <td colspan="3" class="p-4 text-right">Grand Total:</td>
                    <td class="p-4 text-right">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection