<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Kafe Paaz</title>
   <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="antialiased bg-gradient-to-br from-blue-100 to-orange-100">
    <div class="min-h-screen flex flex-col justify-center items-center px-4">
        <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8 border border-blue-200">
            <div class="text-center mb-6">
                <i class="fas fa-coffee fa-3x text-orange-500 mb-2"></i>
                <h2 class="text-3xl font-bold text-blue-600">Login Admin</h2>
                <p class="text-sm text-gray-500">Kafe Paaz - Masuk untuk mengelola pesanan</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-700 rounded-md text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-orange-600 mb-1 flex items-center">
                        <i class="fas fa-envelope mr-2 text-orange-500"></i> Email
                    </label>
                    <input id="email" class="block w-full px-4 py-2 border border-blue-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition duration-200" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-orange-600 mb-1 flex items-center">
                        <i class="fas fa-lock mr-2 text-orange-500"></i> Kata Sandi
                    </label>
                    <input id="password" class="block w-full px-4 py-2 border border-blue-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition duration-200" type="password" name="password" required autocomplete="current-password">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-6 flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                    <label for="remember_me" class="ml-2 text-sm text-gray-600 flex items-center">
                        <i class="fas fa-memory mr-1 text-blue-500"></i> Ingat saya
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-orange-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-300 flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                </button>
            </form>
        </div>
    </div>
</body>
</html>