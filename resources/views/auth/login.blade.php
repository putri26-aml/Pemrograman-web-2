<!DOCTYPE html>
<html>
<head>
    <title>Login Mabook</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-pink-100 via-rose-50 to-pink-200 min-h-screen flex items-center justify-center">

    <div class="bg-white p-10 rounded-3xl shadow-xl w-[420px]">

        <div class="text-center mb-8">

            <div class="text-6xl mb-3">
                📚🌸
            </div>

            <h1 class="text-4xl font-bold text-pink-500">
                Mabook
            </h1>

            <p class="text-gray-500 mt-2">
                Sistem Manajemen Buku
            </p>

        </div>

        @if(session('error'))

            <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-5">

                {{ session('error') }}

            </div>

        @endif

        <form action="/login" method="POST">

            @csrf

            <div class="mb-5">

                <label class="block mb-2 text-gray-700">

                    Email

                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border border-pink-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-pink-300"
                    placeholder="Masukkan email"
                    required>

            </div>

            <div class="mb-6">

                <label class="block mb-2 text-gray-700">

                    Password

                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border border-pink-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-pink-300"
                    placeholder="Masukkan password"
                    required>

            </div>

            <button
                type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-3 rounded-xl transition duration-300">

                💕 Login

            </button>

        </form>

        <p class="text-center text-gray-400 text-sm mt-6">

            © {{ date('Y') }} Mabook

        </p>

    </div>

</body>
</html>