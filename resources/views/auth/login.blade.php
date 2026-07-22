<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TEFA LSP & ABSENSI</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] min-h-screen flex items-center justify-center p-4">

    <!-- Card Login -->
    <div class="w-full max-w-[400px] bg-white rounded-2xl shadow-lg shadow-gray-200/80 p-8 flex flex-col items-center">
        
        <!-- Logo Icon -->
        <div class="w-20 h-20 bg-[#2563eb] rounded-full mb-6 shadow-md shadow-blue-500/20"></div>

        <!-- Title & Subtitle -->
        <h1 class="text-xl font-bold text-gray-900 tracking-tight mb-1">
            TEFA LSP & ABSENSI
        </h1>
        <p class="text-xs text-gray-500 mb-6">
            Silakan masuk ke akun Anda
        </p>

        <!-- Alert Error Login -->
        @if(session('error'))
            <div class="w-full bg-red-50 text-red-600 text-xs p-3 rounded-lg mb-4 border border-red-200 text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.post') }}" method="POST" class="w-full space-y-4">
            @csrf

            <!-- Field Username -->
            <div>
                <input 
                    type="text" 
                    name="username" 
                    id="username" 
                    placeholder="Username" 
                    value="{{ old('username') }}"
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] transition-all duration-200"
                >
                @error('username')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Field Password -->
            <div>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="Password" 
                    required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] transition-all duration-200"
                >
                @error('password')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Forgot Password -->
            <div class="text-right">
                <a href="#" class="text-xs font-semibold text-[#2563eb] hover:underline">
                    Lupa Password?
                </a>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="w-full bg-[#2563eb] hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl text-sm transition-colors duration-200 shadow-md shadow-blue-500/20 active:scale-[0.99]"
            >
                Masuk
            </button>
        </form>

    </div>

</body>
</html>