@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Create Service Order</h1>

    <div class="w-full max-w-lg">
        <form action="{{ route('service-orders.store') }}" method="POST"
            class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            @csrf

            <div class="mb-4 relative">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="search_plate">
                    Cari Nomor Polisi
                </label>
                <input type="text" id="search_plate"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    placeholder="Ketik No. Polisi..." autocomplete="off">
                <div id="search_results" class="absolute z-10 bg-white shadow-lg border rounded w-full mt-1 hidden"></div>
            </div>

            <div class="mb-4 p-4 bg-gray-100 rounded border border-gray-300" id="selected_motor_info"
                style="display: none;">
                <h3 class="font-bold text-lg mb-2">Selected Motor</h3>
                <p><strong>Plate:</strong> <span id="info_plate"></span></p>
                <p><strong>Type:</strong> <span id="info_type"></span></p>
                <p><strong>Owner:</strong> <span id="info_owner"></span></p>
            </div>

            <!-- Hidden Inputs -->
            <input type="hidden" name="customer_id" id="customer_id">
            <input type="hidden" name="motor_id" id="motor_id">

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="service_advisor_id">
                    Service Advisor
                </label>
                <select
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    id="service_advisor_id" name="service_advisor_id" required>
                    <option value="">Select Advisor</option>
                    @foreach($advisors as $advisor)
                        <option value="{{ $advisor->service_advisor_id }}">{{ $advisor->nama_advisor }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-between">
                <button
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                    type="submit">
                    Create Order
                </button>
                <a href="{{ route('service-orders.index') }}"
                    class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        const searchInput = document.getElementById('search_plate');
        const resultsDiv = document.getElementById('search_results');
        const infoDiv = document.getElementById('selected_motor_info');
        const infoPlate = document.getElementById('info_plate');
        const infoType = document.getElementById('info_type');
        const infoOwner = document.getElementById('info_owner');
        const hiddenMotorId = document.getElementById('motor_id');
        const hiddenCustomerId = document.getElementById('customer_id');

        searchInput.addEventListener('input', function () {
            const query = this.value;
            if (query.length < 2) {
                resultsDiv.classList.add('hidden');
                return;
            }

            fetch(`{{ route('motors.search') }}?q=${query}`)
                .then(response => response.json())
                .then(data => {
                    resultsDiv.innerHTML = '';
                    if (data.length > 0) {
                        resultsDiv.classList.remove('hidden');
                        data.forEach(motor => {
                            const div = document.createElement('div');
                            div.className = 'p-2 hover:bg-blue-100 cursor-pointer border-b';
                            div.innerHTML = `<strong>${motor.no_polisi}</strong> - ${motor.tipe_motor} (${motor.customer.nama})`;
                            div.onclick = () => selectMotor(motor);
                            resultsDiv.appendChild(div);
                        });
                    } else {
                        resultsDiv.classList.add('hidden');
                    }
                });
        });

        function selectMotor(motor) {
            searchInput.value = motor.no_polisi;
            resultsDiv.classList.add('hidden');

            infoDiv.style.display = 'block';
            infoPlate.textContent = motor.no_polisi;
            infoType.textContent = motor.tipe_motor;
            infoOwner.textContent = motor.customer.nama;

            hiddenMotorId.value = motor.motor_id;
            hiddenCustomerId.value = motor.customer_id;
        }

        // Hide results when clicking outside
        document.addEventListener('click', function (e) {
            if (e.target !== searchInput && e.target !== resultsDiv) {
                resultsDiv.classList.add('hidden');
            }
        });
    </script>
@endsection