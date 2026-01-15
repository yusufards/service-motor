@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">New Registration (Customer & Motor)</h1>

    <div class="w-full max-w-4xl"> <!-- Wider container for 2 columns -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Whoops!</strong>
                <span class="block sm:inline">There were some problems with your input.</span>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('registrations.store') }}" method="POST"
            class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            @csrf

            <div class="flex flex-wrap -mx-3 mb-6">
                <!-- Column 1: Customer Details -->
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0 border-r border-gray-200">
                    <h2 class="text-xl font-bold mb-4 text-blue-600">1. Customer Details</h2>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="nama">
                            Name
                        </label>
                        <input
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="nama" type="text" name="nama" value="{{ old('nama') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="no_telepon">
                            Phone Number
                        </label>
                        <input
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="alamat">
                            Address
                        </label>
                        <textarea
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                    </div>
                </div>

                <!-- Column 2: Motor Details -->
                <div class="w-full md:w-1/2 px-3">
                    <h2 class="text-xl font-bold mb-4 text-green-600">2. Motor Details</h2>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="no_polisi">
                            License Plate (No. Polisi)
                        </label>
                        <input
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="no_polisi" type="text" name="no_polisi" value="{{ old('no_polisi') }}"
                            placeholder="e.g. D 1234 ABC" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="tipe_motor">
                            Type (Tipe Motor)
                        </label>
                        <input
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="tipe_motor" type="text" name="tipe_motor" value="{{ old('tipe_motor') }}"
                            placeholder="e.g. Honda Vario 150" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="no_rangka">
                            Frame Number (No. Rangka)
                        </label>
                        <input
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="no_rangka" type="text" name="no_rangka" value="{{ old('no_rangka') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="no_mesin">
                            Engine Number (No. Mesin)
                        </label>
                        <input
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            id="no_mesin" type="text" name="no_mesin" value="{{ old('no_mesin') }}" required>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 pt-6">
                <button
                    class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-6 rounded focus:outline-none focus:shadow-outline text-lg"
                    type="submit">
                    Details Register (Register + Motor)
                </button>
                <a href="{{ route('customers.index') }}"
                    class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection