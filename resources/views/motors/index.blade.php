@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Master Data (Owners & Vehicles)</h1>
    </div>

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="text-left w-full border-collapse">
            <thead>
                <tr>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Customer Name</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Phone</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Address</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        License Plate</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Brand/Type</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Frame/Engine No</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($motors as $motor)
                    <tr class="hover:bg-grey-lighter">
                        <td class="py-4 px-6 border-b border-grey-light font-bold">{{ $motor->customer->nama ?? 'Unknown' }}
                        </td>
                        <td class="py-4 px-6 border-b border-grey-light">{{ $motor->customer->no_telepon ?? '-' }}</td>
                        <td class="py-4 px-6 border-b border-grey-light text-sm">{{ $motor->customer->alamat ?? '-' }}</td>
                        <td class="py-4 px-6 border-b border-grey-light bg-blue-50 font-mono">{{ $motor->no_polisi }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">{{ $motor->tipe_motor }}</td>
                        <td class="py-4 px-6 border-b border-grey-light text-xs">
                            {{ $motor->no_rangka }} <br>
                            <span class="text-gray-500">{{ $motor->no_mesin }}</span>
                        </td>
                        <td class="py-4 px-6 border-b border-grey-light">
                            <div class="flex items-center space-x-2">
                                <!-- Action for Motor -->
                                <a href="{{ route('motors.edit', $motor->motor_id) }}"
                                    class="text-xs bg-blue-500 hover:bg-blue-700 text-white py-1 px-2 rounded">Edit Motor</a>

                                <!-- Action for Customer (using customer_id from motor relation) -->
                                @if($motor->customer)
                                    <a href="{{ route('customers.edit', $motor->customer->customer_id) }}"
                                        class="text-xs bg-green-500 hover:bg-green-700 text-white py-1 px-2 rounded">Edit Owner</a>
                                @endif

                                <form action="{{ route('motors.destroy', $motor->motor_id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs bg-red-500 hover:bg-red-700 text-white py-1 px-2 rounded"
                                        onclick="return confirm('Delete this motor?')">Del</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection