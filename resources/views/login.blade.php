<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login 🌙</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen text-white">

<div class="bg-slate-800 p-10 rounded-2xl shadow-2xl w-96">

    <h2 class="text-3xl font-bold mb-6 text-center text-yellow-400">
        🌙 Ramadan Login
    </h2>

    @if($errors->any())
        <div class="bg-red-500 p-2 mb-4 rounded">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email" required
                   class="w-full p-2 rounded text-black">
        </div>

        <div class="mb-6">
            <label>Password</label>
            <input type="password" name="password" required
                   class="w-full p-2 rounded text-black">
        </div>

        <button type="submit"
                class="w-full bg-yellow-500 text-black py-2 rounded font-bold hover:scale-105 transition">
            Login
        </button>
    </form>

</div>

</body>
</html>
