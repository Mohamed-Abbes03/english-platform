<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center">

<div class="text-center">

    <h1 class="text-4xl font-bold mb-6 text-yellow-400">
        Welcome {{ auth()->user()->name }} 👋
    </h1>

    @if(auth()->user()->role === 'instructor')

        <a href="/instructor"
           class="bg-yellow-500 text-black px-6 py-3 rounded font-bold">
            ➕ Add Questions
        </a>

    @else

        <div class="space-x-4">

            <a href="/quiz"
               class="bg-blue-500 px-6 py-3 rounded font-bold">
                📝 Take Quiz
            </a>

            <a href="/leaderboard"
               class="bg-green-500 px-6 py-3 rounded font-bold">
                🏆 Leaderboard
            </a>

        </div>

    @endif

    <form method="POST" action="/logout" class="mt-6">
        @csrf
        <button class="bg-red-600 px-6 py-2 rounded">
            Logout
        </button>
    </form>

</div>

</body>
</html>
