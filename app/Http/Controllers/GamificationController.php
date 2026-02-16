<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class GamificationController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | STUDENT QUIZ
    |--------------------------------------------------------------------------
    */

    public function quiz()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        // منع اللعب مرتين
        if ($user->last_quiz_date == $today) {
            return redirect('/leaderboard')
                ->with('error', 'You already played today!');
        }

        // جلب أسئلة نفس اليوم + نفس المستوى
        $questions = Question::where('quiz_date', $today)
            ->where('level', $user->level)
            ->get();

        if ($questions->isEmpty()) {
            return redirect('/leaderboard')
                ->with('error', 'No quiz available for your level today.');
        }

        session([
            'quiz_start_time' => now(),
            'quiz_date' => $today
        ]);

        return view('quiz', compact('questions'));
    }


    public function submitQuiz(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        if (!session()->has('quiz_start_time')) {
            return redirect('/dashboard')
                ->with('error', 'Unauthorized access.');
        }

        $startTime = session('quiz_start_time');
        $minutesPassed = now()->diffInMinutes($startTime);

        if ($minutesPassed > 5) {
            session()->forget(['quiz_start_time', 'quiz_date']);
            return redirect('/leaderboard')
                ->with('error', 'Time expired! Quiz closed.');
        }

        if ($user->last_quiz_date == $today) {
            return redirect('/leaderboard');
        }

        $questions = Question::where('quiz_date', $today)
            ->where('level', $user->level)
            ->get();

        $score = 0;
        $results = [];

        foreach ($questions as $question) {

            $userAnswer = $request->input('q' . $question->id);

            // مقارنة صحيحة
            $isCorrect = (int)$userAnswer === (int)$question->correct_answer;

            if ($isCorrect) {
                $score += 10;
            }

            $results[] = [
                'question' => $question->question,
                'user_answer' => $userAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $isCorrect
            ];
        }

        // تحديث XP
        $user->xp += $score;

        // تحديث المستوى تلقائي
        $user->level = $this->calculateLevel($user->xp);

        // تحديث تاريخ آخر لعب
        $user->last_quiz_date = $today;

        $user->save();

        session()->forget(['quiz_start_time', 'quiz_date']);

        return view('result', compact('results', 'score'));
    }


    /*
    |--------------------------------------------------------------------------
    | LEADERBOARD
    |--------------------------------------------------------------------------
    */

    public function leaderboard()
    {
        $users = User::orderByDesc('xp')->get();
        return view('leaderboard', compact('users'));
    }


    /*
    |--------------------------------------------------------------------------
    | INSTRUCTOR PANEL
    |--------------------------------------------------------------------------
    */

    public function instructorPanel()
    {
        $questions = Question::orderByDesc('quiz_date')->get();
        return view('instructor', compact('questions'));
    }


    public function storeQuestion(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'option_1' => 'required|string',
            'option_2' => 'required|string',
            'option_3' => 'required|string',
            'correct_answer' => 'required|integer|in:1,2,3',
            'quiz_date' => 'required|date',
            'level' => 'required|integer|min:0|max:16'
        ]);

        Question::create([
            'subject' => 'English',
            'level' => $request->level,
            'question' => $request->question,
            'option_1' => $request->option_1,
            'option_2' => $request->option_2,
            'option_3' => $request->option_3,
            'correct_answer' => $request->correct_answer,
            'quiz_date' => $request->quiz_date,
        ]);

        return redirect()->back()->with('success', 'Question added successfully!');
    }


    public function deleteQuestion($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->back()->with('success', 'Question deleted successfully!');
    }


    /*
    |--------------------------------------------------------------------------
    | LEVEL CALCULATION (0 → 16)
    |--------------------------------------------------------------------------
    */

    private function calculateLevel($xp)
    {
        if ($xp < 100) return 0;
        if ($xp < 300) return 1;
        if ($xp < 600) return 2;
        if ($xp < 1000) return 3;
        if ($xp < 1500) return 4;
        if ($xp < 2100) return 5;
        if ($xp < 2800) return 6;
        if ($xp < 3600) return 7;
        if ($xp < 4500) return 8;
        if ($xp < 5500) return 9;
        if ($xp < 6600) return 10;
        if ($xp < 7800) return 11;
        if ($xp < 9100) return 12;
        if ($xp < 10500) return 13;
        if ($xp < 12000) return 14;
        if ($xp < 13600) return 15;

        return 16;
    }
}
