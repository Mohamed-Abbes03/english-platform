<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ramadan Leaderboard 🌙</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Cairo', sans-serif;
    background: radial-gradient(circle at top, #0f172a, #020617 70%);
    overflow-x: hidden;
}

/* 🌙 Moon */
.moon {
    position: absolute;
    top: 80px;
    right: 120px;
    width: 140px;
    height: 140px;
    background: #facc15;
    border-radius: 50%;
    box-shadow: 0 0 60px #facc15;
    animation: float 6s ease-in-out infinite;
}
.moon::after {
    content:'';
    position:absolute;
    top:15px;
    left:40px;
    width:140px;
    height:140px;
    background:#0f172a;
    border-radius:50%;
}
@keyframes float {
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-25px);}
}

/* ✨ Stars */
.star {
    position:absolute;
    width:3px;
    height:3px;
    background:white;
    border-radius:50%;
    animation: twinkle 2s infinite alternate;
}
@keyframes twinkle {
    from {opacity:.2;}
    to {opacity:1;}
}

/* ✨ Gold Gradient Text */
.gold-text {
    background: linear-gradient(to right, #facc15, #f59e0b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* 🏆 Card Animation */
.fade-in {
    animation: fadeInUp 0.7s ease forwards;
    opacity: 0;
}
@keyframes fadeInUp {
    from { transform: translateY(30px); opacity:0;}
    to { transform: translateY(0); opacity:1;}
}
</style>
</head>

<body class="min-h-screen text-white p-10 relative">

<div class="moon"></div>

<!-- ✨ Stars -->
@for($i = 0; $i < 60; $i++)
<div class="star" style="top: {{ rand(0,100) }}%; left: {{ rand(0,100) }}%;"></div>
@endfor

<div class="max-w-5xl mx-auto relative z-10">

    <!-- Header -->
    <div class="text-center mb-16">
        <h1 class="text-6xl font-extrabold gold-text drop-shadow-lg">
            🌙 Ramadan Leaderboard
        </h1>
        <p class="text-gray-400 mt-4 text-lg">
            Compete • Earn XP • Become the Champion 🏆
        </p>
    </div>

    @php
        $maxXP = $users->max('xp') ?? 1;
    @endphp

    <!-- Leaderboard Cards -->
    <div class="space-y-6">

        @foreach($users as $index => $user)

        <div class="fade-in p-6 rounded-2xl transition duration-500 hover:scale-105
            @if($index == 0)
                bg-gradient-to-r from-yellow-400 to-amber-500 text-black shadow-2xl shadow-yellow-500/40
            @elseif($index == 1)
                bg-gradient-to-r from-gray-300 to-gray-400 text-black
            @elseif($index == 2)
                bg-gradient-to-r from-orange-400 to-orange-500 text-black
            @else
                bg-slate-800
            @endif
        " style="animation-delay: {{ $index * 0.1 }}s">

            <div class="flex justify-between items-center">

                <div class="flex items-center gap-6">
                    <div class="text-3xl font-black">
                        #{{ $index + 1 }}
                    </div>

                    <div>
                        <div class="text-2xl font-bold">
                            {{ $user->name }}
                            @if($index == 0) 👑 @endif
                        </div>
                        <div class="text-sm opacity-80">
                            Rank: {{ $user->rank ?? 'Player' }}
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <div class="text-2xl font-extrabold">
                        ⭐ {{ $user->xp }} XP
                    </div>
                    <div class="text-sm text-black">
                        🔥 {{ $user->streak ?? 0 }} Days
                    </div>
                </div>

            </div>

            <!-- XP Progress -->
            <div class="mt-4 bg-black/30 rounded-full h-3 overflow-hidden">
                <div class="h-3 bg-yellow-400"
                     style="width: {{ ($user->xp / $maxXP) * 100 }}%">
                </div>
            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- 🎆 Confetti for First Place -->
<script>
window.onload = function () {
    @if(count($users) > 0)
        confetti({
            particleCount: 250,
            spread: 140,
            origin: { y: 0.5 }
        });
    @endif
};
</script>

</body>
</html>
