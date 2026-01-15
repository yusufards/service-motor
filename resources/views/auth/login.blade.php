<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Bengkel App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-gray-100 h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-slate-900 py-6 text-center">
            <i class="fa-solid fa-screwdriver-wrench text-blue-500 text-4xl mb-2"></i>
            <h2 class="text-2xl font-bold text-white tracking-wider">Bengkel<span class="text-blue-500">App</span></h2>
            <p class="text-slate-400 text-sm mt-1">Admin Access Only</p>
        </div>

        <div class="p-8">
            <h3 class="text-xl font-semibold text-gray-700 mb-6 text-center">Please Sign In</h3>

            <form action="{{ route('authenticate') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                        Email Address
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fa-solid fa-envelope text-gray-400"></i>
                        </span>
                        <input
                            class="w-full pl-10 pr-3 py-2 border rounded-lg text-gray-700 focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror"
                            id="email" type="email" name="email" placeholder="admin@bengkel.com"
                            value="{{ old('email') }}" required autofocus>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </span>
                        <input
                            class="w-full pl-10 pr-3 py-2 border rounded-lg text-gray-700 focus:outline-none focus:border-blue-500"
                            id="password" type="password" name="password" placeholder="********" required>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200"
                        type="submit">
                        Sign In
                    </button>
                </div>
            </form>
        </div>
        <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 text-center">
            <p class="text-xs text-gray-500">&copy; {{ date('Y') }} Bengkel App. All rights reserved.</p>
        </div>
    </div>

</body>

</html>