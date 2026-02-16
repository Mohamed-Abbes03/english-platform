<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Instructor Panel</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-white min-h-screen p-10">

<div class="max-w-4xl mx-auto">

<h1 class="text-3xl font-bold mb-6 text-yellow-400">
Instructor Panel 👨‍🏫
</h1>

@if(session('success'))
<div class="bg-green-600 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<!-- Add Question Form -->
<div class="bg-slate-800 p-6 rounded-lg mb-8">

<h2 class="text-xl font-bold mb-4">Add New Question</h2>

<form method="POST" action="/instructor/add">
@csrf

<!-- Level Selection -->
<select name="level"
class="w-full mb-3 p-2 rounded text-black" required>
    <option value="">Select Level</option>
    @for($i = 0; $i <= 16; $i++)
        <option value="{{ $i }}">Level {{ $i }}</option>
    @endfor
</select>

<!-- Question -->
<input type="text" name="question" placeholder="Question"
class="w-full mb-3 p-2 rounded text-black" required>

<!-- Options -->
<input type="text" name="option_1" placeholder="Option 1"
class="w-full mb-3 p-2 rounded text-black" required>

<input type="text" name="option_2" placeholder="Option 2"
class="w-full mb-3 p-2 rounded text-black" required>

<input type="text" name="option_3" placeholder="Option 3"
class="w-full mb-3 p-2 rounded text-black" required>

<!-- Correct Answer -->
<select name="correct_answer"
class="w-full mb-3 p-2 rounded text-black" required>
    <option value="">Select Correct Answer</option>
    <option value="1">Option 1</option>
    <option value="2">Option 2</option>
    <option value="3">Option 3</option>
</select>

<!-- Date -->
<input type="date" name="quiz_date"
class="w-full mb-3 p-2 rounded text-black" required>

<button type="submit"
class="bg-yellow-500 text-black px-6 py-2 rounded font-bold">
Add Question
</button>

</form>

</div>

<!-- Questions List -->
<h2 class="text-xl font-bold mb-4">All Questions</h2>

@foreach($questions as $q)
<div class="bg-slate-800 p-4 mb-4 rounded-lg">

    <p class="font-bold text-lg mb-2">{{ $q->question }}</p>

    <p class="text-sm text-gray-300">
        Level: {{ $q->level }}
    </p>

    <p class="text-sm text-gray-300">
        Date: {{ $q->quiz_date }}
    </p>

    <form method="POST" action="/instructor/delete/{{ $q->id }}">
        @csrf
        @method('DELETE')
        <button class="bg-red-600 px-4 py-1 rounded mt-3 hover:bg-red-700">
            Delete
        </button>
    </form>

</div>
@endforeach

</div>

</body>
</html>
