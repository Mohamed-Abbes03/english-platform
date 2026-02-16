<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ramadan Quiz Result 🌙</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    background: radial-gradient(circle at top, #0f172a, #020617);
}

.result-card {
    background: linear-gradient(145deg, #0f172a, #1e293b);
    box-shadow: 0 0 25px rgba(234,179,8,0.2);
}

.glow {
    text-shadow: 0 0 10px #facc15;
}
</style>
</head>

<body class="text-white min-h-screen p-6">

<div class="max-w-3xl mx-auto">

    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-yellow-400 glow">
            🌙 Ramadan Quiz Result
        </h1>

        <h2 class="text-2xl mt-4">
            Score:
            <span class="text-green-400 font-bold text-3xl">
                {{ $score }} XP
            </span>
        </h2>

        @php
            $total = count($results) * 10; // لو كل سؤال = 10 XP
            $percentage = $total ? ($score / $total) * 100 : 0;
        @endphp

        <!-- Progress Bar -->
        <div class="mt-6 bg-slate-700 rounded-full h-4 overflow-hidden">
            <div class="bg-yellow-400 h-4 transition-all duration-700"
                 style="width: {{ $percentage }}%">
            </div>
        </div>

        <p class="mt-3 text-yellow-300 font-semibold">
            {{ round($percentage) }}% Completed
        </p>

        <!-- Motivational Message -->
        @if($percentage == 100)
            <p class="mt-4 text-green-400 font-bold text-xl">
                🎉 Perfect Score! Ramadan Champion!
            </p>
        @elseif($percentage >= 60)
            <p class="mt-4 text-yellow-300 font-bold text-xl">
                🌟 Great Job! Keep Going!
            </p>
        @else
            <p class="mt-4 text-red-400 font-bold text-xl">
                💪 Don't Give Up! Try Again Tomorrow!
            </p>
        @endif
    </div>

    <!-- Detailed Results -->
    @foreach($results as $r)
    <div class="result-card p-6 mb-6 rounded-2xl border border-yellow-500/20">

        <h3 class="font-bold mb-3 text-yellow-300">
            {{ $r['question'] }}
        </h3>

        <p>
            Your Answer:
            <span class="{{ $r['is_correct'] ? 'text-green-400' : 'text-red-400' }} font-semibold">
                {{ $r['user_answer'] ?? 'No Answer' }}
            </span>
        </p>

        @if(!$r['is_correct'])
        <p class="mt-2">
            Correct Answer:
            <span class="text-green-400 font-semibold">
                {{ $r['correct_answer'] }}
            </span>
        </p>
        @endif

        <p class="mt-2">
            Status:
            @if($r['is_correct'])
                <span class="text-green-400 font-bold">✔ Correct</span>
            @else
                <span class="text-red-400 font-bold">✖ Wrong</span>
            @endif
        </p>

    </div>
    @endforeach

    <!-- Back Button -->
    <div class="text-center mt-8">
        <a href="/dashboard"
           class="bg-yellow-500 hover:bg-yellow-400 text-black px-10 py-3 rounded-xl font-bold text-lg transition duration-300 shadow-lg shadow-yellow-500/30">
            🔙 Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>
