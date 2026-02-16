<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ramadan English Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(to bottom, #0f172a, #020617);
        }

        .gold-text {
            background: linear-gradient(to right, #facc15, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center text-white">

    <div class="text-center">

        <h1 class="text-5xl font-bold mb-6 gold-text">
            🌙 Ramadan English Challenge
        </h1>

        <p class="text-gray-400 mb-12">
            Learn English. Earn XP. Compete with friends.
        </p>

        <div class="flex gap-6 justify-center">

            <!-- Leaderboard Button -->
            <a href="/leaderboard"
               class="bg-yellow-500 hover:bg-yellow-400 text-black px-8 py-4 rounded-xl text-lg font-bold transition duration-300 hover:scale-110 shadow-lg">
                🏆 Leaderboard
            </a>

            <!-- Take Quiz Button -->
            <a href="/quiz"
               class="bg-blue-600 hover:bg-blue-500 px-8 py-4 rounded-xl text-lg font-bold transition duration-300 hover:scale-110 shadow-lg">
                📝 Take Quiz
            </a>

        </div>

    </div>

</body>
</html>
