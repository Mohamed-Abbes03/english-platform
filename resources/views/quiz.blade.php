<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ramadan Daily Quiz 🌙</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    background: radial-gradient(circle at top, #0f172a, #020617);
}
.ramadan-card {
    background: linear-gradient(145deg, #0f172a, #1e293b);
    box-shadow: 0 0 25px rgba(234,179,8,0.2);
}
.option-box:hover {
    transform: scale(1.02);
    transition: 0.2s ease-in-out;
}
.glow {
    text-shadow: 0 0 10px #facc15;
}
</style>
</head>

<body class="text-white min-h-screen p-6 select-none">

<div class="max-w-3xl mx-auto">

    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-yellow-400 glow">
            🌙 Ramadan Daily Quiz
        </h1>

        <p class="text-slate-400 mt-2">
            Test your knowledge & earn XP ✨
        </p>

        <!-- Timer -->
        <div id="timer" class="mt-4 text-lg text-yellow-300 font-bold">
            ⏳ Time Left: 05:00
        </div>
    </div>

    <form method="POST" action="/submit-quiz">
    @csrf

    @foreach($questions as $question)
    <div class="ramadan-card p-6 mb-8 rounded-2xl border border-yellow-500/20">

        <h2 class="text-xl font-bold mb-4 text-yellow-300">
            {{ $question->question }}
        </h2>

        @foreach(['option_1','option_2','option_3'] as $index => $option)
        <label class="option-box flex items-center bg-slate-800 p-3 rounded-lg mb-3 cursor-pointer border border-transparent hover:border-yellow-400">
            <input type="radio"
                   name="q{{ $question->id }}"
                   value="{{ $index + 1 }}"
                   class="mr-3 accent-yellow-500"
                   required>
            <span class="text-slate-200">
                {{ $question->$option }}
            </span>
        </label>
        @endforeach

    </div>
    @endforeach

    <div class="text-center">
        <button type="submit"
        class="bg-yellow-500 hover:bg-yellow-400 text-black px-10 py-3 rounded-xl font-bold text-lg transition duration-300 shadow-lg shadow-yellow-500/30">
            🚀 Submit Quiz
        </button>
    </div>

    </form>

</div>

<script>
let time = 300; 
let timerElement = document.getElementById('timer');
let form = document.forms[0];
let isSubmitting = false;
let tabWarnings = 0;
let maxWarnings = 3;

/* =============================
   TIMER
============================= */

let countdown = setInterval(() => {

    let minutes = Math.floor(time / 60);
    let seconds = time % 60;
    seconds = seconds < 10 ? "0" + seconds : seconds;

    timerElement.innerHTML = "⏳ Time Left: " + minutes + ":" + seconds;

    if (time <= 60) {
        timerElement.classList.remove("text-yellow-300");
        timerElement.classList.add("text-red-500");
    }

    if (time <= 0) {
        clearInterval(countdown);
        alert("⏰ Time is up!");
        isSubmitting = true;
        form.submit();
    }

    time--;

}, 1000);

/* =============================
   SAFE SUBMIT
============================= */

form.addEventListener("submit", function () {
    isSubmitting = true;
});

/* =============================
   TAB SWITCH DETECTION (FIXED)
============================= */

setTimeout(() => {

    document.addEventListener("visibilitychange", function () {

        if (document.hidden && !isSubmitting) {

            tabWarnings++;

            if (tabWarnings < maxWarnings) {

                alert("⚠ Warning " + tabWarnings + "/" + maxWarnings +
                      "\nPlease stay on the quiz page.");

            } else {

                alert("🚫 Quiz closed due to multiple tab switches.");
                isSubmitting = true;
                form.submit();
            }
        }

    });

}, 2000); // يمنع احتساب أول ثانيتين

/* =============================
   PREVENT BACK BUTTON
============================= */

history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};

/* =============================
   PREVENT RIGHT CLICK & COPY
============================= */

document.addEventListener("contextmenu", function (e) {
    e.preventDefault();
});

document.addEventListener("copy", function (e) {
    e.preventDefault();
});
</script>

</body>
</html>
