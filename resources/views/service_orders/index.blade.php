@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Service Orders</h1>
        <a href="{{ route('service-orders.create') }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            New Service Order
        </a>
    </div>

    <div class="bg-white shadow-md rounded my-6">
        <table class="text-left w-full border-collapse">
            <thead>
                <tr>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Date</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Customer</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Motor</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Advisor</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Total</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr class="hover:bg-grey-lighter">
                        <td class="py-4 px-6 border-b border-grey-light">{{ $order->tanggal }}
                            <small>{{ $order->waktu_order }}</small></td>
                        <td class="py-4 px-6 border-b border-grey-light">{{ $order->customer->nama ?? '-' }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">{{ $order->motor->no_polisi ?? '-' }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">{{ $order->serviceAdvisor->nama_advisor ?? '-' }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">Rp
                            {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">
                            <a href="{{ route('service-orders.show', $order->service_order_id) }}" class="text-xs bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded mr-1">Manage Items</a>
                            <form action="{{ route('service-orders.destroy', $order->service_order_id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-grey-lighter font-bold py-1 px-3 rounded text-xs bg-red-500 hover:bg-red-dark text-white"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection