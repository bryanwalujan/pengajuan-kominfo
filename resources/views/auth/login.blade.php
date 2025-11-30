<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kominfo Tomohon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }
        .logo-placeholder {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .card-shadow {
            box-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
        }
    </style>
</head>
<body class="gradient-bg flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl card-shadow w-full max-w-md">
        <!-- Logo -->
<div class="flex justify-center mb-6">
    <div class="w-24 h-24 mb-4">
        <img src="{{ asset('img/logo.png') }}" 
             alt="Logo" 
             class="w-full h-full object-contain">
    </div>
</div>
        
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Pengajuan Belanja Operasional</h1>
            <h2 class="text-lg text-gray-600">Kominfo Kota Tomohon</h2>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-700 mb-2 font-medium">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition duration-200"
                           placeholder="Masukkan email Anda" required>
                </div>
                @error('email') 
                    <div class="flex items-center mt-2">
                        <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2 font-medium">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" name="password"
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition duration-200"
                           placeholder="Masukkan password Anda" required>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-3 rounded-lg font-medium hover:from-blue-700 hover:to-indigo-800 transition duration-300 shadow-md hover:shadow-lg flex items-center justify-center">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Masuk
            </button>
        </form>
        
        <!-- Footer -->
        <div class="mt-6 text-center text-gray-500 text-sm">
            <p>&copy; 2025 Kominfo Kota Tomohon. All rights reserved.</p>
        </div>
    </div>
</body>
</html>