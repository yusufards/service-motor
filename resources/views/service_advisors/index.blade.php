@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Service Advisors</h1>
        <a href="{{ route('service-advisors.create') }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Add Advisor
        </a>
    </div>

    <div class="bg-white shadow-md rounded my-6">
        <table class="text-left w-full border-collapse">
            <thead>
                <tr>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        NIP</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Name</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Phone</th>
                    <th
                        class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($advisors as $advisor)
                    <tr class="hover:bg-grey-lighter">
                        <td class="py-4 px-6 border-b border-grey-light">{{ $advisor->nip }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">{{ $advisor->nama_advisor }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">{{ $advisor->no_telepon }}</td>
                        <td class="py-4 px-6 border-b border-grey-light">
                            <a href="{{ route('service-advisors.edit', $advisor->service_advisor_id) }}"
                                class="text-grey-lighter font-bold py-1 px-3 rounded text-xs bg-green-500 hover:bg-green-dark text-white">Edit</a>

                            <form action="{{ route('service-advisors.destroy', $advisor->service_advisor_id) }}" method="POST"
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