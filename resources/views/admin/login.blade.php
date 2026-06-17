<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMKS CIM</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#1e3a8a] flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl p-8 w-full max-w-sm">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-[#1e3a8a]">Admin PPDB</h1>
            <p class="text-sm text-gray-500 mt-1">SMKS Cipta Insani Mandiri</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-[#1e3a8a] text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-[#1e3a8a] text-sm">
            </div>
            <button type="submit"
                class="w-full bg-[#1e3a8a] hover:bg-[#3b1d6b] text-white font-bold py-3 rounded-xl transition mt-2">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
